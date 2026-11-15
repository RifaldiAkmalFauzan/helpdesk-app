<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/survey/{token}', [\App\Http\Controllers\PublicSurveyController::class, 'show'])->name('public.survey.show');
Route::post('/survey/{token}', [\App\Http\Controllers\PublicSurveyController::class, 'submit'])->name('public.survey.submit');
