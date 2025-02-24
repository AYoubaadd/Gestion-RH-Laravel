<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Entreprises; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB;
class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'libelle' => 'required|string|max:255|unique:entreprises',
            'N_tele' => 'required|string|max:10',
            'Raison_Social' => 'required|string|unique:entreprises',
            'Siege' => 'required|string',
            'Fix' => 'required|string',
            'Id_Fiscale' => 'required|string|unique:entreprises',
            'Register_commerce' => 'required|string|unique:entreprises',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Gestion des erreurs de validation
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Création d'une nouvelle entreprise
        $entreprise = Entreprises::create([
            'libelle' => $request->libelle,
            'N_tele' => $request->N_tele,
            'Raison_Social' => $request->Raison_Social,
            'Siege' => $request->Siege,
            'Fix' => $request->Fix,
            'Id_Fiscale' => $request->Id_Fiscale,
            'Register_commerce' => $request->Register_commerce,
            'password' => Hash::make($request->password),
        ]);

        // Connexion automatique après l'inscription
        Auth::login($entreprise);

        return redirect('//home')->with('success', 'Inscription réussie!');
    }

   
}
