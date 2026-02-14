<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Storage;

class DocumentCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function ($document) {
                return [
                    'id' => $document->id,
                    'title' => $document->title,
                    'description' => $document->description,
                    'file' => $document->file_path ? Storage::temporaryUrl($document->file_path, now()->addMinutes(10)) : null,
                    'category' => $document->category ? [
                        'id' => $document->category->id,
                        'title' => $document->category->title,
                        'description' => $document->category->description,
                    ] : null,
                    'department' => $document->department ? [
                        'id' => $document->department->id,
                        'name' => $document->department->name,
                    ] : null,
                    'uploader' => $document->uploader ? [
                        'id' => $document->uploader->id,
                        'name' => $document->uploader->name,
                    ] : null,
                    'access_level' => $document->access_level,
                    'category_id' => $document->category_id,
                    'department_id' => $document->department_id,
                    'created_at' => $document->created_at,
                    'updated_at' => $document->updated_at,
                ];
            }),
        ];
    }
}