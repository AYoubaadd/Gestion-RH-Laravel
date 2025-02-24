<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $entreprise = Auth::user();

        return view('Home', compact('entreprise'));
    }
}

