<?php



namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrimeController extends Controller
{
    public function index()
    {   
       $employe = Auth::guard('employees')->id();

       $primes = DB::table('primes')
       ->where('primes.employee_id', $employe)
       ->paginate(6);

         return view('employeside.Prime', compact('primes'));
    }
}