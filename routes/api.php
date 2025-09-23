<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;


Route::post('files/upload', [FileController::class, 'upload']);
Route::get('files', [FileController::class, 'index']);
