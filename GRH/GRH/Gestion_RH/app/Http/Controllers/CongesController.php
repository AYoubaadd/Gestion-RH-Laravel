<?php

namespace App\Http\Controllers;



use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CongesController extends Controller
{
    public function index()
    {   
        $entreprise = Auth::user();

        
        
        $conges = DB::table('conges')
            ->join('contrats', 'conges.employee_id', '=', 'contrats.employee_id')
            ->join('employees', 'employees.id', '=', 'conges.employee_id')
            ->where('contrats.entreprise_id', $entreprise->id)
            ->select('conges.*', 'employees.name','employees.Prenom','employees.position')
            ->paginate(6);  


        $nbr_jour = DB::table('conges')
        ->join('employees', 'employees.id' ,'=' ,'conges.employee_id')
        ->where('statut','=','Accepter')
        ->whereRaw('EXTRACT(YEAR FROM conges.created_at) = ?', [now()->year])
        ->select('employee_id','employees.nbr_jours_initiale', DB::raw('SUM(nbr_jours) as total_jours' ))
        ->groupBy('employee_id', 'employees.nbr_jours_initiale')
        ->get();

       


            return view('conges', compact('conges', 'nbr_jour'));

    }

    public function edite(Request $request, $id)
       {
        
            $request->validate([
            'statut' => 'required|string|max:255',
             ]);

        
        DB::table('conges')
            ->where('id', $id)
            ->update(['statut' => $request->statut]);

       
            return redirect()->route('conges')->with('success', 'Statut updated successfully');
        }
}
