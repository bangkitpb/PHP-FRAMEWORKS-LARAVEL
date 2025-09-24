<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoController;

Route::get('/', function () {
    return redirect()->route('todos.index');
});

// resource utama
Route::resource('todos', ToDoController::class);

// route khusus toggle status
Route::patch('/todos/{todo}/toggle-status', [ToDoController::class, 'toggleStatus'])
    ->name('todos.toggleStatus');
