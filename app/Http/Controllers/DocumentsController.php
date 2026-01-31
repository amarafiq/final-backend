<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentsController extends Controller
{
     //List all documents
    public function index()
    {
        $documents = Document::all();
        return response()->json($documents, 200);
    }
    //Get single document
    public function show($id)
    {
        $documents = Document::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $documents
        ],200);
    }
    //Create new documents
    public function store(Request $request)
    {
        abort_if(!Auth::user()->can('documents-create'), 403, "You're not an admin");

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);
        $documents = Document::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'user_id' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'data' => $documents

        ],201);
    }
    //Update document
    public function update(Request $request,$id)
    {
        abort_if(!Auth::user()->can('documents-update'), 403, "You're not an admin");

        $validated = $request->validate([
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0'
        ]);
        $documents = Document::findOrFail($id);

        $documents->update([
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'user_id' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $documents
        ],200);

    }
    //Delete document
    public function destroy($id)
    {   
        abort_if(!Auth::user()->can('documents-delete'), 403, "You're not an admin");
        
        $documents = Document::findOrFail($id);
        $documents -> delete();
        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully',
            'data' => $documents
        ],200);
    }
}
