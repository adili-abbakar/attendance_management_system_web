<?php

use Illuminate\Support\Facades\Route;

// Route::middleware(['auth', 'verified'])
Route::middleware(['guest'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {

        Route::get('/dashboard', fn () => view('pages.super-admin.dashboard.index'))->name('dashboard');

        Route::get('/institutions', fn () => view('pages.super-admin.institutions.index'))->name('institutions');
        Route::get('/institutions/{id}', fn () => view('pages.super-admin.institutions.show'))->name('institutions.show');

        Route::get('/administrators', fn () => view('pages.super-admin.administrators.index'))->name('administrators');

        Route::get('/activity-logs', fn () => view('pages.super-admin.activity-logs.index'))->name('activity-logs');
        Route::get('/settings', fn () => view('pages.super-admin.settings.index'))->name('settings');
    });