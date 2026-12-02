<?php

use Illuminate\Support\Facades\Route;

// Route::middleware(['auth', 'verified'])
Route::middleware(['guest'])
    ->prefix('lecturer')
    ->name('lecturer.')
    ->group(function () {

        Route::get('/dashboard', fn() => view('pages.lecturer.dashboard.index'))->name('dashboard');
        Route::get('/courses', fn() => view('pages.lecturer.courses.index'))->name('courses');
        Route::get('/attendance', fn() => view('pages.lecturer.attendance.index'))->name('attendance');
        Route::get('/profile', fn() => view('pages.lecturer.profile.index'))->name('profile');
    });
