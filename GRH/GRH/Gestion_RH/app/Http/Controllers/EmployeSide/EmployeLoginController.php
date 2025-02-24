<?php
namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeLoginController extends Controller
{
    public function employeshowLoginForm()
    {
        return view('employeside.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('name', 'password');

        if (Auth::guard('employees')->attempt($credentials)) {

             $entreprise = DB::table('entreprises')
             ->join('contrats', 'entreprises.id', '=', 'contrats.entreprise_id')
             ->where('contrats.employee_id', '=', Auth::guard('employees')->id())
             ->select('entreprises.libelle')
             ->first();

             

             return view('/employeside/Home', compact('entreprise') );  }

        return redirect()->back()->withErrors(['error' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::guard('employees')->logout();
        return redirect('/employeside/login');
    }
}
