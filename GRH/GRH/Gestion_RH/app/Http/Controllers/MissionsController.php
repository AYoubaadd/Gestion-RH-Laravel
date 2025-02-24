<?php

namespace App\Http\Controllers;

use App\Models\Employee;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class missionsController extends Controller
{

    public function create()
{
    $entreprise = Auth::user();

    
    $employees = DB::table('employees')
        ->join('contrats', 'employees.id', '=', 'contrats.employee_id')
        ->where('contrats.entreprise_id', $entreprise->id)
        
        ->select('employees.*')
        ->get(); 

    return view('Add_missions', compact('employees'));
}


    public function index()
    {   
        $entreprise = Auth::user();

        
        
        $missions = DB::table('missions')
            ->join('contrats', 'missions.employee_id', '=', 'contrats.employee_id')
            ->join('employees', 'employees.id', '=', 'missions.employee_id')
            ->where('contrats.entreprise_id', $entreprise->id)
            ->select('missions.*', 'employees.name', 'employees.Prenom')
            ->paginate(6);  

            return view('missions', compact('missions'));
    }



    public function store(Request $request)
    {
        
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'description' => 'required|string|max:255',
        ]);
    
       
        DB::table('missions')->insert([
            'employee_id' => $request->employee_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
                // Rediriger avec un message de succès
                return redirect()->route('missions.index')->with('success', 'Mission ajoutés avec succès');

        
    }

}