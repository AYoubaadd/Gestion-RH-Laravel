<?php

namespace App\Http\Controllers;

use App\Models\Employee;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class demandesController extends Controller
{
    public function index()
    {   
        $entreprise = Auth::user();

        
        
        $demandes = DB::table('demandes')
            ->join('contrats', 'demandes.employee_id', '=', 'contrats.employee_id')
            ->join('employees', 'employees.id', '=', 'demandes.employee_id')
            ->where('contrats.entreprise_id', $entreprise->id)
            ->select('demandes.*', 'employees.name')
            ->paginate(6);  

            return view('demandes', compact('demandes'));
    }

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'status' => 'required|string|max:255',
        ]);

     
        DB::table('demandes')
            ->where('id', $id)
            ->update(['status' => $request->status]);

      
        return redirect()->route('demandes.index')->with('success', 'Status updated successfully');
    }
}
