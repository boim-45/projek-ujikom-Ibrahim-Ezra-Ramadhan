<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function index()
    {
        return view('kepsek.profile');
    }
}