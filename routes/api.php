<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;



Route::get('/test', function () {
    return "API working";
});
Route::middleware('auth:sanctum')->group(function () {     // authenticate token before accessing route

    Route::apiResource('tasks', TaskController::class);
    Route::patch('/tasks/{id}/toggle', [TaskController::class, 'toggle']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);