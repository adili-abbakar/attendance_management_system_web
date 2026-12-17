<?php

use Illuminate\Support\Facades\Route;

// Version 1 API endpoints.
Route::prefix('v1')->group(function () {
    // Version 1 API endpoints will go here.
    Route::get('/test/success', function () {
        return response()->json([
            'status' => 'success',
            'message' => 'UniAttend API v1 is working',
            'data' => null,
            'errors' => null,
        ]);
    });
});
