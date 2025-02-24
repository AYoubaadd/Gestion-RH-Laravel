<?php

namespace App\Http\Controllers;



use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {   
         return view('index');
    }

    
    public function AfficherHome()
    {    $entreprise = DB::table('entreprises')
     ->join('contrats', 'entreprises.id', '=', 'contrats.entreprise_id')
     ->where('contrats.employee_id', '=', Auth::guard('employees')->id())
     ->select('entreprises.libelle')
     ->first();
         return view('employeside/Home',compact('entreprise'));
    }
}