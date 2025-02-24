<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use App\Models\Service;
use App\Models\Contrat;


use Carbon\Carbon;
class EmployeeController extends Controller
{
    public function create()
    {
        $entreprise = Auth::user();

       
        $managers = DB::table('employees')
        ->join('contrats','employees.id','=','contrats.employee_id')
        ->where('contrats.entreprise_id',$entreprise->id)
        ->where('employees.soft_delete','=',0)
        ->select('employees.*')
        ->get();

        
        
                
        $departments = DB::table('services')
        ->where('services.entreprise_id', $entreprise->id)
        ->select('services.*')
        ->get();


        
        return view('employees.add-employee', compact('managers', 'departments'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'Matricul' => 'required|string|max:255|unique:employees',
            'name' => 'required|string|max:255',
            'Prenom' => 'required|string|max:255',
            'Genre' => 'required|string|max:10',
            'Date_naissance' => 'required|date',
            'Date_embauche' => 'required|date',
            'Adresse' => 'required|string|max:255',
            'N_tele' => 'required|string|max:20',
            'Situation_Social' => 'required|string|max:20',
            'CIN' => 'required|string|max:20|unique:employees',
            'position' => 'required|string|max:255',
            'id_chef' => 'nullable|exists:employees,id',
            'id_service' => 'required|exists:services,id',
            'nbr_jours_initiale' => 'required',
            'type_contrat' => 'required|string|max:255',
            'mode_paiement' => 'required|string|max:255',
            'Sal_base_horaire' => 'required',
        ]);
    
        DB::transaction(function () use ($request) {
            
            $employee = $request->all();

            $employee['password'] = bcrypt($request->CIN);
    
            
            $employee = Employee::create($employee);

            Contrat::create([
                'entreprise_id' => auth()->user()->id,
                'employee_id' => $employee->id,
                'type_contrat' => $request->type_contrat,
                'mode_paiement' => $request->mode_paiement,
            ]);

           
        });
            
        


        return redirect()->route('employees.index')->with('success', 'Employé ajouté avec succès');
            
    }
    


    public function index()
    {   
       
        $entreprise = Auth::user();

      
        $employees = DB::table('employees')
        ->join('contrats','employees.id','=','contrats.employee_id')
        ->where('contrats.entreprise_id',$entreprise->id)
        ->where('employees.soft_delete','=',0)
        ->select('employees.*')
        ->paginate(6);

        return view('employees.index', compact('employees'));
    }



    public function edit($id)
    {
        $entreprise = Auth::user();

        $employee = DB::table('employees')
        ->where('id',$id)
        ->first();

        $managers = DB::table('employees')
        ->join('contrats','employees.id','=','contrats.employee_id')
        ->where('contrats.entreprise_id',$entreprise->id)
        ->where('employees.soft_delete','=',0)
        ->select('employees.*')
        ->get();


        $departments =  DB::table('services')
        ->where('services.entreprise_id', $entreprise->id)
        ->select('services.*')
        ->get();

        $contrat = DB::table('contrats')
        ->where('entreprise_id',$entreprise->id)
        ->where('employee_id',$id)
        ->first();
    
        return view('employees.edit', compact('employee', 'managers', 'departments', 'contrat'));
    }



    public function update(Request $request, $id)
    {
        $entreprise = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'Prenom' => 'required|string|max:255',
            'Genre' => 'required|string',
            'Date_naissance' => 'required|date',
            'Date_embauche' => 'required|date',
            'Adresse' => 'required|string|max:255',
            'N_tele' => 'required|digits:10',
            'Situation_Social' => 'required|string',
            'CIN' => 'required|string',
            'id_chef' => 'required|int',
            'id_service' => 'required|int',
            'position' => 'required|string|max:255',
            'nbr_jours_initiale' =>'required',
            'type_contrat' =>'required',
            'mode_paiement' =>'required',
        ]);

        DB::table('employees')
        ->where('id', $id)
        ->update([
            'name' => $request->name,
            'Prenom' => $request->Prenom,
            'Genre' => $request->Genre,
            'Date_naissance' => $request->Date_naissance,
            'Date_embauche' => $request->Date_embauche,
            'Adresse' => $request->Adresse,
            'N_tele' => $request->N_tele,
            'Situation_Social' => $request->Situation_Social,
            'CIN' => $request->CIN,
            'id_chef' => $request->id_chef,
            'id_service' => $request->id_service,
            'position' => $request->position,
            'nbr_jours_initiale' => $request->nbr_jours_initiale,
            'updated_at' => now(),
        ]);

        DB::table('contrats')
        ->where('entreprise_id',$entreprise->id)
        ->where('employee_id',$id)
        ->update([
            'type_contrat' =>  $request->type_contrat,
            'mode_paiement' =>  $request->mode_paiement,
            'updated_at' => now(),
        ]);

        return redirect()->route('employees.index')->with('success', 'Employé mis à jour avec succès.');
    }


    
    public function affiche($id){

        $employe = DB::table('employees')
        ->where('id',$id)
        ->first();

        $service = DB::table('services')
        ->where('id',$employe->id_service)
        ->first();

        $manager = DB::table('employees')
        ->where('id',$employe->id_chef)
        ->first();

        $nb_enfant = DB::table('enfants')
        ->where('employee_id',$employe->id)
        ->count();

        

        $age = Carbon::parse($employe->Date_naissance)->age;
        $anciente = Carbon::parse($employe->Date_embauche)->age;
        
        $enfants = DB::table('enfants')
        ->where( 'enfants.employee_id',$id)
        ->get();

        $contrat = DB::table('contrats')
        ->where('id',$id)
        ->first();
        
        return view('employees.AfficheProfile', compact('employe','service', 'manager', 'nb_enfant', 'age', 'anciente', 'enfants' ,'contrat'));
    }
    
}
