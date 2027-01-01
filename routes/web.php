<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RuangBumiController;

Route::get('/', [RuangBumiController::class, 'home'])->name('home');
Route::get('/pilah-sampah', [RuangBumiController::class, 'guide'])->name('guide');
Route::get('/kebiasaan-hijau', [RuangBumiController::class, 'habits'])->name('habits');
Route::get('/kuis', [RuangBumiController::class, 'quiz'])->name('quiz');
