<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\VoteController;

Route::get('/feed', [QuestionController::class, 'index'])->middleware(['auth', 'verified'])->name('feed');
Route::get('/questions/create', [QuestionController::class, 'create'])->middleware(['auth', 'verified'])->name('questions.create');
Route::post('/questions', [QuestionController::class, 'store'])->middleware(['auth', 'verified', 'moderate'])->name('questions.store');
Route::get('/questions/{question}', [QuestionController::class, 'show'])->middleware(['auth', 'verified'])->name('questions.show');
Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->middleware(['auth', 'verified'])->name('questions.edit');
Route::put('/questions/{question}', [QuestionController::class, 'update'])->middleware(['auth', 'verified', 'moderate'])->name('questions.update');
Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->middleware(['auth', 'verified'])->name('questions.destroy');

Route::post('/questions/{question}/answers', [AnswerController::class, 'store'])->middleware(['auth', 'verified', 'moderate'])->name('answers.store');
Route::get('/answers/{answer}/edit', [AnswerController::class, 'edit'])->middleware(['auth', 'verified'])->name('answers.edit');
Route::put('/answers/{answer}', [AnswerController::class, 'update'])->middleware(['auth', 'verified', 'moderate'])->name('answers.update');
Route::delete('/answers/{answer}', [AnswerController::class, 'destroy'])->middleware(['auth', 'verified'])->name('answers.destroy');
Route::patch('/answers/{answer}/best', [AnswerController::class, 'markBest'])->middleware(['auth', 'verified'])->name('answers.best');

Route::post('/questions/{question}/vote', [VoteController::class, 'voteQuestion'])->middleware(['auth', 'verified'])->name('questions.vote');
Route::post('/answers/{answer}/vote', [VoteController::class, 'voteAnswer'])->middleware(['auth', 'verified'])->name('answers.vote');

use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;

Route::get('/users/{user}', [UserController::class, 'show'])->middleware(['auth', 'verified'])->name('users.show');

Route::post('/report', [ReportController::class, 'store'])->middleware(['auth', 'verified'])->name('reports.store');

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::patch('/reports/{report}/dismiss', [AdminController::class, 'dismissReport'])->name('reports.dismiss');
    Route::delete('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('reports.resolve');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
