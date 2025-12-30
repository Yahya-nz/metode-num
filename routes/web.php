<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NumericalMethodController;
use App\Http\Controllers\QuizController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kita definisikan semua route (URL) yang ada di aplikasi
|
*/

// Route untuk halaman utama - menampilkan form kalkulator
Route::get('/', [NumericalMethodController::class, 'index'])->name('home');

// Route untuk memproses perhitungan - menerima data dari form
Route::post('/calculate', [NumericalMethodController::class, 'calculate'])->name('calculate');

// Routes untuk Quiz
Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
Route::get('/quiz/{quiz}', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/quiz/{quiz}/start', [QuizController::class, 'start'])->name('quiz.start');
Route::post('/quiz/{quiz}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
Route::get('/quiz-result/{attempt}', [QuizController::class, 'result'])->name('quiz.result');