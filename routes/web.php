<?php
use App\Http\Controllers\RecruitmentController;
use Illuminate\Support\Facades\Route;
Route::view('/', 'jobbridge');
Route::prefix('recruitment')->group(function () {
    Route::get('/catalog',[RecruitmentController::class,'catalog']);
    Route::get('/jobs',[RecruitmentController::class,'discover']);
    Route::post('/companies',[RecruitmentController::class,'company']);
    Route::post('/candidates',[RecruitmentController::class,'candidate']);
    Route::post('/cvs',[RecruitmentController::class,'cv']);
    Route::post('/jobs',[RecruitmentController::class,'job']);
    Route::patch('/jobs/{id}',[RecruitmentController::class,'jobStatus'])->whereNumber('id');
    Route::post('/applications',[RecruitmentController::class,'apply']);
    Route::patch('/applications/{id}',[RecruitmentController::class,'stage'])->whereNumber('id');
    Route::post('/interviews',[RecruitmentController::class,'interview']);
    Route::patch('/interviews/{id}',[RecruitmentController::class,'feedback'])->whereNumber('id');
});
