<?php


namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CongeeController extends Controller
{
    public function index()
    {   
       
        $employe =  Auth::guard('employees')->user()->id;

        $conges = DB::table('conges')
        ->where('conges.employee_id', $employe)
        ->paginate(6);
      
         return view('employeside.Congee' , compact('conges'));
    }

    public function creat(){

        $employe_id = Auth::guard('employees')->id();
        $nbr_jour = DB::table('conges')
        ->where('employee_id' , $employe_id)
        ->where('statut' , '=' , 'Accepter')
        ->whereRaw('EXTRACT(YEAR FROM created_at) =?' , [now()->year])
        ->select( DB::raw('SUM(nbr_jours) as total_jours' ))
        ->first();

        return view('employeside.AddCongee', compact('nbr_jour'));
    }


    public function store(Request $request){
        $employe_id = Auth::guard('employees')->id();

        $request->validate(
            [
                'created_at' => 'required',
                'date_arrivée' => 'required',
            ]
        );



        DB::table('conges')
        ->insert([
             'employe_id' => $employe_id ,
             'created_at' => $request->created_at,
             'date_arrivée' => $request->date_arrivée,
        ]);
    }
} 