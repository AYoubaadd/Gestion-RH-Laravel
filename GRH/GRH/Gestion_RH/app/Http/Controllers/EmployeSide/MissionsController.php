<?php



namespace App\Http\Controllers\Models\Employee\Auth;
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MissionController extends Controller
{
    public function index()
    {   
       $employe = Auth::guard('employees')->id();

       $missions = DB::table('missions')
       ->where('missions.employee_id', $employe)
       
       ->paginate(6);

         return view('employeside.Mission', compact('missions'));
    }



    public function update(Request $request, $id){

        $request->validate([
            
            'status'=> 'required|string',
            
           ]);

        $employe = Auth::guard('employees')->id();

        
        if($request->status =='Terminer'){
            DB::table('missions')
            ->where('missions.id',$id)
            ->where('missions.employee_id',$employe)
            ->update(
                [
                    'status'=>$request->status,
                    'date_realisation'=> now()
                ]
                    );
                }
        if($request->status =='Bien Reçu'){
            DB::table('missions')
            ->where('missions.id',$id)
            ->where('missions.employee_id',$employe)
            ->update(
                [
                    'status'=>$request->status,
                            
                ]
                    );
                    }
        

            return redirect()->route('Mission.index')->with('success', 'Mission modifiée avec succès');
    }


}