<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DepartmentCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function ($department) {
                return [
                    'id' => $department->id,
                    'name' => $department->name,
                    'created_at' => $department->created_at,
                    'updated_at' => $department->updated_at,
                ];
            }),
        ];
    }
}
