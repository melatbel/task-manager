<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReorderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');

Route::patch('tasks/reorder', TaskReorderController::class)->name('tasks.reorder');
Route::resource('tasks', TaskController::class)->except(['create', 'show']);

Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
