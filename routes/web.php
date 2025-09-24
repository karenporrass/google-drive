<?php

use App\Http\Controllers\FileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::post('files/upload', [FileController::class, 'upload']);
Route::get('files', [FileController::class, 'index']);
