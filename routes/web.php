<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SystemController;

// Login Routes
Route::get('/', [SystemController::class, 'showLogin'])->name('login');
Route::post('/login', [SystemController::class, 'login']);
Route::post('/logout', [SystemController::class, 'logout'])->name('logout');

// Protected Routes (Need Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SystemController::class, 'dashboard']);
    
    // Student Routes
    Route::get('/quiz/{id}', [SystemController::class, 'takeQuiz']);
    Route::post('/quiz/{id}/submit', [SystemController::class, 'submitQuiz']);
    Route::get('/my-grades', [SystemController::class, 'studentGrades']); // NEW: Student History

    // Teacher Routes
    Route::get('/create-quiz', [SystemController::class, 'createQuiz']);
    Route::post('/store-quiz', [SystemController::class, 'storeQuiz']);
    
    // NEW: Manage Quizzes
    Route::get('/quiz/{id}/results', [SystemController::class, 'quizResults']); // View Students who took the quiz
    Route::post('/quiz/{id}/delete', [SystemController::class, 'deleteQuiz']); // Delete Quiz
});