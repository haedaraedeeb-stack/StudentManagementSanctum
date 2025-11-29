<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\StudentCardController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//apiResource =><=
Route::apiResource('students' , StudentController::class);
Route::apiResource('student_cards' , StudentCardController::class);

//auth api
Route::post("/register" , [AuthController::class , 'register']);
Route::post("/login" , [AuthController::class , 'login']);
Route::post("/logout" , [AuthController::class , 'logout'])->middleware('auth:sanctum');
//routes
// Route::get('/students' , [StudentController::class , 'index']);
// Route::post('/students' , [StudentController::class , 'store']);
// Route::get('/students/{id}' , [StudentController::class , 'show']);
// Route::put('/students/{id}' , [StudentController::class , 'update']);
// Route::delete('/students/{id}' , [StudentController::class , 'delete']);

// Route::get('/student_cards' , [StudentCardController::class , 'index']);
// Route::post('/student_cards' , [StudentCardController::class , 'store']);
// Route::get('/student_cards/{id}' , [StudentCardController::class , 'show']);
// Route::put('/student_cards/{id}' , [StudentCardController::class , 'update']);
// Route::delete('/student_cards/{id}' , [StudentCardController::class , 'delete']);
