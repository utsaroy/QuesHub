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
Route::post('/questions', [QuestionController::class, 'store'])->middleware(['auth', 'verified'])->name('questions.store');
Route::get('/questions/{question}', [QuestionController::class, 'show'])->middleware(['auth', 'verified'])->name('questions.show');
Route::post('/questions/{question}/answers', [AnswerController::class, 'store'])->middleware(['auth', 'verified'])->name('answers.store');

Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->middleware(['auth', 'verified'])->name('questions.destroy');
Route::delete('/answers/{answer}', [AnswerController::class, 'destroy'])->middleware(['auth', 'verified'])->name('answers.destroy');
Route::patch('/answers/{answer}/best', [AnswerController::class, 'markBest'])->middleware(['auth', 'verified'])->name('answers.best');

Route::post('/questions/{question}/vote', [VoteController::class, 'voteQuestion'])->middleware(['auth', 'verified'])->name('questions.vote');
Route::post('/answers/{answer}/vote', [VoteController::class, 'voteAnswer'])->middleware(['auth', 'verified'])->name('answers.vote');

use App\Http\Controllers\UserController;

Route::get('/users/{user}', [UserController::class, 'show'])->middleware(['auth', 'verified'])->name('users.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
