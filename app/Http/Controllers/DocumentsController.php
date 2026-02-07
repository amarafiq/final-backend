<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Http\Resources\DocumentCollection;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentsController extends Controller
{
  use AuthorizesRequests;
  
  public function index(Request $request)
    {
        $this->authorize('viewAny', Document::class);

        $user = Auth::user();
        $query = Document::accessibleBy($user)->with('category', 'department', 'user');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $documents = new DocumentCollection($query->paginate());

        return response()->json($documents, 200);
    }

    
    // Display the specified document. 
    public function show($id)
    {
        $document = Document::findOrFail();
        $this->authorize('view', $document);

        $document = new DocumentResource($document);

        return response()->json($document, 200);
    }

    // Upload a new document.
    public function create(DocumentRequest $request)
    {
        $this->authorize('create', Document::class);

        $validated = $request->validated();

        $document = $request->user()->documents()->create($validated);
        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()], 422);
        }

        if($request->exists('file') && $validated['file']){

        $file = $request->file('file');
        $file_name = $file->getClientOriginalName();
        $file_size = $file->getSize();
        $file_type = $file->getMimeType();
        $storage_disk = 'r2';
        $new_file_name = Str::uuid().".".$file->getClientOriginalExtension();
        $file_path = $file->storeAs('documents/'.Auth::id(),$new_file_name,'r2');


        $document->update([
          
            'file_name' => $file_name,
            'file_path' => $file_path,
            'file_type' => $file_type,
            'file_size' => $file_size,
            'storage_disk' => $storage_disk
        ]);

        }
        $document = new DocumentResource($document);

        return response()->json($document, 201);
    }

    // Update document metadata.
    public function update(DocumentRequest $request, $id)
    {
        $this->authorize('update', Document::class);
    
        $document = Document::findOrFail($id);

        $document->update($request->validated());

        $document = new DocumentResource($document);

        return response()->json($document, 200);

    }

    // Delete a document.
    public function destroy($id)
    {
        $this->authorize('delete', Document::class);

        $document = Document::findOrFail($id);

        // Delete file from storage
        if (Storage::disk('r2')->exists($document->file_path)) {
            Storage::disk('r2')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'message' => 'Document deleted successfully'

            ]);
    }

    
    // Download a document.
    public function download($id)
    {   
        $this->authorize('view', Document::class);
        $document = Document::findOrFail($id);

        if (! $document) {
            return response()->json([
                'message' => 'Document not found',
            ], 404);
        }

        // Increment download count
        $document->increment('download_count');

        return response()->download(
            storage_path('documents/r2' . $document->file_path),
            $document->file_name
        );

    }

}