<?php

namespace App\Http\Controllers;

use App\Http\Resources\DepartmentCollection;
use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartmentsController extends Controller
{
    public function index(): JsonResponse
    {
        $departments = new DepartmentCollection(Department::paginate());

        return response()->json($departments, 200);
    }

}

