<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

// E-Learning SahabatKoding routes
Route::get('/', [CourseController::class, 'index'])->name('course.index');
Route::get('/materi/{slug}', [CourseController::class, 'index'])->name('course.show');
Route::post('/materi/{step}/complete', [CourseController::class, 'complete'])->name('course.complete');
Route::post('/reset', [CourseController::class, 'reset'])->name('course.reset');
