<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/directory', [PageController::class, 'directory'])->name('directory');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');
Route::get('/admissions', [PageController::class, 'admissions'])->name('admissions');
Route::get('/social-media', [PageController::class, 'socialMedia'])->name('social-media');
Route::get('/email-hod', [PageController::class, 'emailHod'])->name('email-hod');
