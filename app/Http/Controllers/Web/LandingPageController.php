<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class LandingPageController extends Controller
{
    public function index()
    {
        return view('pages.public.landing');
    }
}