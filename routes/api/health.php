<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('health', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'success',
            'message' => 'UniAttend API is operational.',
            'data' => [
                'application' => 'healthy',
                'database' => 'connected',
            ],
            'errors' => null,
        ], 200);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'UniAttend API is experiencing a service interruption.',
            'data' => [
                'application' => 'healthy',
                'database' => 'unavailable',
            ],
            'errors' => null,
        ], 503);
    }
});
