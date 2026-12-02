<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LockScreenController extends Controller
{
    public function lockScreen() {
        return view('pages.auth.lock-screen');
    }
}
