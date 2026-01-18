<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectsController;

Route::get('/', [ProjectsController::class, 'index']);
Route::get('/projects', [ProjectsController::class, 'projects']);
