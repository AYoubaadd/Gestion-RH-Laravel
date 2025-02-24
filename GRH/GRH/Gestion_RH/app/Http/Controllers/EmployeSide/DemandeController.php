<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemandeController extends Controller
{
    public function index()
    {   
        $employe = Auth::guard('employees')->user();

        
        
        $demandes = DB::table('demandes')
            ->where('employee_id',$employe->id)
            ->paginate(6);  

            return view('/employeside/Demande', compact('demandes', 'employe'));
    }



    public function Create(){

        return view('/employeside/AjouterDemande');
    }



    public function store(Request $request ){

        $employe = Auth::guard('employees')->user();

        $request->validate(
            [
                'type_demande' =>'string|required',
                'description' => 'string|required',

            ]);
        
        DB::table('demandes')
        ->insert([
                 'employee_id' =>$employe->id,
                 'type_demande' => $request->type_demande,
                 'description' => $request->description,
                 'created_at' => now(),
        ]);

        return redirect()->route('demande.index')->with('success' , 'Demande été ajouter avec succée');
    }
}
