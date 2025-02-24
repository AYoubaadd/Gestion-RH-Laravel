<?php

namespace App\Http\Controllers;

use App\Models\Employee;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrimeController extends Controller
{

    public function create()
{
    $entreprise = Auth::user();

    
    $employees = DB::table('employees')
        ->join('contrats', 'employees.id', '=', 'contrats.employee_id')
        ->where('contrats.entreprise_id', $entreprise->id)
        ->select('employees.*')
        ->get(); 

    return view('Add_primes', compact('employees'));
}


    public function index()
    {   
        $entreprise = Auth::user();

        
        
        $primes = DB::table('primes')
        ->join('contrats', 'primes.employee_id', '=', 'contrats.employee_id')
        ->join('employees', 'primes.employee_id', '=', 'employees.id')
        ->where('contrats.entreprise_id', $entreprise->id)
        ->select('primes.*', 'employees.name', 'employees.Prenom')
        ->paginate(6);

            return view('primes', compact('primes'));
    }



    public function store(Request $request)
    {
        
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type_prime' => 'required|string|max:255',
            'montant' => 'required',
        ]);
    
       
        DB::table('primes')->insert([
            'employee_id' => $request->employee_id,
            'type_primes' => $request->type_prime,
            'montant' => $request->montant,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
                
                return redirect()->route('prime.index')->with('success', 'Prime ajoutés avec succès');

        
    }

}