<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TwoFactorAuthController extends Controller
{
    public function twoFactorAuth() {
        return view('pages.auth.two-factor-authentication');
    }
}
