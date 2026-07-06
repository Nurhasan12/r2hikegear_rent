<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        return view('pages.landing.index');
    }

    public function katalogLengkap()
    {
        return view('pages.landing.katalog-page');
    }

    public function formPesan()
    {
        return view('pages.landing.formpesan-page');
    }
}
