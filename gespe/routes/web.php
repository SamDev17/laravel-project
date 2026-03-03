<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TaskController;

Route::middleware(['auth'])->group(function() {
    Route::resource('projects', ProjectController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('tasks', TaskController::class);
});