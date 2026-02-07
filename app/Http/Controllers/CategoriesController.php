<?php

namespace App\Http\Controllers;


use App\Http\Resources\CategoriesCollection;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoriesController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = new CategoriesCollection(Category::paginate());

        return response()->json($categories, 200);
    }

}