<?php

use App\Http\Controllers\PipelineController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'jobbridge');
Route::prefix('pipeline')->group(function () {
    Route::get('/', [PipelineController::class, 'index']);
    Route::post('/', [PipelineController::class, 'store']);
    Route::put('/{id}', [PipelineController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [PipelineController::class, 'destroy'])->whereNumber('id');
});
