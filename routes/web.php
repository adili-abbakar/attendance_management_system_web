<?php

use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('pages.dashbaord.index');
});


require __DIR__ . '/auth.php';
