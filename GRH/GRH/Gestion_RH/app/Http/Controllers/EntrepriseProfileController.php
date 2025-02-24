<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class EntrepriseProfileController extends Controller
{
    public function index()
    {
        $entreprise = Auth::user();



        return view('EntrepriseProfile', compact('entreprise'));
    }
    public function update(Request $request,$id) {

        

        $request->validate([
            'password'=>'required|string|min:8|confirmed',
        ]);
        

        $hashedPassword = bcrypt($request->password);

        DB::table('entreprises')
        ->where('id',$id)
        ->update(['password'=>  $hashedPassword]);

        return redirect()->back()->with('success', 'Password updated successfully.');
    }
}
