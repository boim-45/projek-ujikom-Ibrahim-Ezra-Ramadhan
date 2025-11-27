<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function index()
    {
        return view('kesiswaan.profile');
    }
}