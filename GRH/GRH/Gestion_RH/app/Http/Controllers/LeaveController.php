<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
    public function index()
    {
        $entreprise = Auth::user()->id;

        $demissions = DB::table('departs')
            ->join('employees', 'departs.employee_id', '=', 'employees.id')
            ->join('contrats', 'contrats.employee_id', '=', 'employees.id')
            ->where('contrats.entreprise_id', $entreprise)
            ->select('departs.*', 'employees.name', 'employees.Prenom')
            ->paginate(6);

        return view('leave', compact('demissions'));
        
    }
    public function update(Request $request,$id, $employee_id){

        $request->validate([
            'montant_règlement_final'=> 'required',
            'status'=> 'required|string',
            
        ]);

        DB::table('departs')
        ->where('id',$id)
        ->update(['situation' => $request->status ,'updated_at'=>now()]);

        if($request->status=='Accepter'){

             DB::table('departs')
             ->where('id',$id)
             ->update(['montant_règlement_final' => $request->montant_règlement_final ]);



             DB::table('employees')
             ->where('id', $employee_id)
             ->update([
              'soft_delete' => 1
            ]);

        }

        return redirect()->route('Leave')->with('success', 'Status updated successfully');
    }



    public function ex_employees()
    {
        $entreprise = Auth::user()->id;

        $demissions = DB::table('departs')
            ->join('employees', 'departs.employee_id', '=', 'employees.id')
            ->join('contrats', 'contrats.employee_id', '=', 'employees.id')
            ->where('contrats.entreprise_id', $entreprise)
            ->where('departs.situation','=','Accepter')
            ->select('departs.*', 'employees.name', 'employees.Prenom', 'employees.position', 'employees.Date_embauche','employees.CIN','employees.Genre','employees.N_tele')
            ->paginate(6);

        return view('Ex_employees', compact('demissions'));
    }
    
}
