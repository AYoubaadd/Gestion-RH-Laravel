<?php


namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Changer_mots_passeController extends Controller
{
    public function index()
    {   
      

      
         return view('employeside.Changer_mots_passe');
    }


    public function update(Request $request) {

        $request->validate([
            'password'=>'required|string|min:8|confirmed',
        ]);
        
        $hashedPassword = bcrypt($request->password);

        DB::table('employees')
        ->where('id', Auth::guard('employees')->user()->id)
        ->update(['password'=> $hashedPassword]);

        return redirect()->back()->with('success', 'Password updated successfully.');
    }


} 