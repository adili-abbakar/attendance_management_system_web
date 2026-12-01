<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {

        require __DIR__ . '/v1/auth.php';
        require __DIR__ . '/v1/academic.php';
        require __DIR__ . '/v1/attendance.php';
        require __DIR__ . '/v1/synchronization.php';
    });
