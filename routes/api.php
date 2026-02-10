<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::apiResource('students', StudentController::class, 'index'); 



Route::get('students', [StudentController::class, 'index'] );
Route::post('students', [StudentController::class, 'store'] );
Route::get('students/{post}', [StudentController::class, 'show'] );
Route::put('students/{post}', [StudentController::class, 'update'] );
Route::delete('students/{post}', [StudentController::class, 'destroy'] );




