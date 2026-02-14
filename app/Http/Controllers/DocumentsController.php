<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Http\Resources\DocumentCollection;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Models\User;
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
                $query = Document::query();

        if ($user->role === 'admin') {
            // Admin sees all
        } elseif ($user->role === 'manager') {
            $query->where(function ($q) use ($user) {
                $q->where('access_level', 'public')
                  ->orWhere(function ($sub) use ($user) {
                      $sub->where('access_level', 'department')
                          ->where('department_id', $user->department_id);
                  })
                  ->orWhere(function ($sub) use ($user) {
                      $sub->where('access_level', 'private')
                          ->where('uploaded_by', $user->id);
                  });
            });
        } else { // employee
            $query->where('access_level', 'public');
        }

        $documents = $query->with('category', 'department', 'uploader')->get();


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

        $documents = new DocumentCollection($query->get());

        return response()->json($documents, 200);
    }

    
    // Display the specified document. 
    public function show($id)
    {
        $document = Document::with(['category', 'department', 'uploader'])->findOrFail($id);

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

        if($request->exists('file') && $validated['file']){

        $file = $request->file('file');
        $file_name = $file->getClientOriginalName();
        $file_size = $file->getSize();
        $file_type = $file->getMimeType();
        $storage_disk = 'local';
        $new_file_name = Str::uuid().".".$file->getClientOriginalExtension();
        $file_path = $file->storeAs('documents/'. Auth::id(),$new_file_name,'local');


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
        $document = Document::findOrFail($id);

        $this->authorize('update', $document);

        $document->update($request->validated());

        return response()->json($document, 200);

    }

    // Delete a document.
    public function destroy($id)
    {
       $document = Document::findOrFail($id);

       $this->authorize('destroy', $document);

        // Delete file from storage
        if (!is_null($document->file_path)) {
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }
    }

        $document->delete();

        return response()->json([
            'message' => 'Document deleted successfully'

            ]);
    }

    
    // Download a document.
    public function download($id)
    {   
        $document = Document::findOrFail($id);

        $this->authorize('view', $document);

        if (! $document->file_path || ! Storage::disk('local')->exists($document->file_path)) {
        return response()->json(['message' => 'File not found'], 404);
    }

        // Increment download count
        $document->increment('download_count');

        return response()->download(
           Storage::disk('local')->path($document->file_path),
        $document->file_name
    );

    }

}