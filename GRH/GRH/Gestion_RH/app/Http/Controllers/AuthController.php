<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth');
    }

    public function login(Request $request)
{
    $request->validate([
        'libelle' => 'required|string',
        'password' => 'required|string',
    ]);

    
    $credentials = [
        'libelle' => $request->libelle,
        'password' => $request->password
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/home')->with('success', 'Connexion réussie!');
    }

    return back()->withErrors([
        'libelle' => 'Les informations d\'identification fournies ne correspondent pas à nos enregistrements.',
    ])->withInput();
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
