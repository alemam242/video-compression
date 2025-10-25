<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', [App\Http\Controllers\VideoController::class, 'test'])->name('video.test');
Route::get('/test2', [App\Http\Controllers\VideoController::class, 'test2'])->name('video.test2');
