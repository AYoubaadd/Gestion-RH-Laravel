<?php


namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnfantsController extends Controller
{
    public function index()
    {   
       
       

      $enfants = DB::table('enfants')
      ->where('enfants.employee_id' , Auth::guard('employees')->user()->id )
      ->get();

      
         return view('employeside.Enfants' , compact('enfants'));
    }

} 