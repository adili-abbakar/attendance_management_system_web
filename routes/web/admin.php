<?php

use Illuminate\Support\Facades\Route;

// Route::middleware(['auth', 'verified'])
Route::middleware(['guest'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', fn() => view('pages.admin.dashboard.index'))->name('dashboard');

        Route::get('/academic-sessions', fn() => view('pages.admin.academic-sessions.index'))->name('academic-sessions');

        Route::get('/faculties', fn() => view('pages.admin.faculties.index'))->name('faculties');
        Route::get('/departments', fn() => view('pages.admin.departments.index'))->name('departments');
        Route::get('/levels', fn() => view('pages.admin.levels.index'))->name('levels');

        Route::get('/students', fn() => view('pages.admin.students.index'))->name('students');
        Route::get('/students/{id}', fn() => view('pages.admin.students.show'))->name('students.show');

        Route::get('/lecturers', fn() => view('pages.admin.lecturers.index'))->name('lecturers');
        Route::get('/lecturers/{id}', fn() => view('pages.admin.lecturers.show'))->name('lecturers.show');

        Route::get('/courses', fn() => view('pages.admin.courses.index'))->name('courses');
        Route::get('/courses/{id}', fn() => view('pages.admin.courses.show'))->name('courses.show');

        Route::get('/course-enrolments', fn() => view('pages.admin.course-enrolments.index'))->name('course-enrolments');

        Route::get('/attendance', fn() => view('pages.admin.attendance.index'))->name('attendance');
        Route::get('/attendance/sessions/{id}', fn() => view('pages.admin.attendance.show'))->name('attendance.show');

        Route::get('/reports', fn() => view('pages.admin.reports.index'))->name('reports');
        Route::get('/data-management', fn() => view('pages.admin.data-management.index'))->name('data-management');
        Route::get('/roles', fn() => view('pages.admin.roles.index'))->name('roles');
        Route::get('/activity-logs', fn() => view('pages.admin.activity-logs.index'))->name('activity-logs');
        Route::get('/settings', fn() => view('pages.admin.settings.index'))->name('settings');
        Route::get('/profile', fn() => view('pages.admin.profile.index'))->name('profile');

        Route::prefix('security/two-factor')->name('security.two-factor.')->group(function () {
            Route::get('/', fn() => view('pages.admin.security.index'))->name('index');
            Route::get('/setup', fn() => view('pages.admin.security.setup'))->name('setup');
            Route::get('/recovery-codes', fn() => view('pages.admin.security.recovery-codes'))->name('recovery-codes');
        });
    });
