<?php



namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
    public function index()
    {   
       $employe= Auth::guard('employees');
       


       $leave = DB::table('departs')
       ->where('departs.employee_id', $employe->id())
       ->paginate(6);

         return view('employeside.Leave', compact('leave'));
    }

    public function Create()
    {   
       

         return view('employeside.DemanderDemission');
    }

    public function store(Request $request )
    {   
       $employe = Auth::guard('employees')->id();

       $request->validate([
        'reason' => 'string|required',
       ]);

       DB::table('departs')
       ->insert([
                'reason' => $request->reason,
                'employee_id' => $employe,
                'montant_règlement_final' => 0,
                'created_at' => now(),
         ]);

         return redirect()->route('Leave.index')->with('success', 'Demande de démission ajoutée avec succée');
    }
}