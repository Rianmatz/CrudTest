<?php

use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TasksController::class, 'index']);

Route::get('/tasks', [TasksController::class, 'create']);
Route::post('/tasks', [TasksController::class, 'store']);

Route::delete('/tasks/{task}', [TasksController::class, 'destroy']);
Route::patch('/tasks/{task}/complete', [TasksController::class, 'complete']);
Route::put('/tasks/{task}', [TasksController::class, 'update']);
Route::patch('/tasks/{task}/progress', [TasksController::class, 'progress']);

Route::get('/mine', [TasksController::class, 'mine'])->middleware('auth');
Route::get('/create', [TasksController::class, 'create'])->middleware('auth');
Route::get('/tasks/{task}/edit', [TasksController::class, 'edit'])->middleware('auth');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::redirect('/dashboard','/');
});
