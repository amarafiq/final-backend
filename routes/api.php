<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\DocumentsController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // http://localhost:8000/api/v1/login
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    // Departments routes
    Route::get('departments', [DepartmentsController::class, 'index']);

    // Categories routes
    Route::get('categories', [CategoriesController::class, 'index']);
      

    Route::group(['middleware' => 'auth:sanctum'], function () {

        Route::get('user', [AuthController::class, 'user']);
        Route::post('logout', [AuthController::class, 'logout']);

        // Documents routes
        Route::get('documents', [DocumentsController::class, 'index']);
        Route::get('documents/{id}', [DocumentsController::class, 'show']);
        Route::post('documents', [DocumentsController::class, 'create']);
        Route::put('documents/{id}', [DocumentsController::class, 'update']);
        Route::delete('documents/{id}', [DocumentsController::class, 'destroy']);
        Route::get('documents/{id}/download', [DocumentsController::class, 'download']);
      
    });


});