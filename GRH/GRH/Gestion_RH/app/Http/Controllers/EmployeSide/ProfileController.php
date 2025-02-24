<?php


namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {   
       $employe = Auth::guard('employees')->user()->id_service;
       
       $manager_id = Auth::guard('employees')->user()->id_chef;

       $service = DB::table('services')
       ->where('id',  $employe)
       ->first();

      $manager = DB::table('employees')
      ->where('id', $manager_id )
      ->first();

      $contrat = DB::table('contrats')
      ->where('employee_id', Auth::guard('employees')->user()->id )
      ->first();

      $nb_enfant = DB::table('enfants')
      ->where('enfants.employee_id' , Auth::guard('employees')->user()->id )
      ->count();

         return view('employeside.Profile' , compact('service' , 'manager' , 'contrat' , 'nb_enfant'));
    }

} 