<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnfantsController extends Controller
{
    public function create($employeeId)
    {
        $employee = DB::table('employees')
        ->where('id',$employeeId)
        ->select('employees.*')
        ->first();


        return view('Enfants', compact('employee'));
    }

    public function store(Request $request , $employeeId)
    {
        $request->validate([

            'nom'=>'required|string|max:255',
            'prenom'=>'required|string|max:255',
            'date_naissance'=>'required|date',
            'genre'=>'required|string'
        ]);


        DB::table('enfants')->insert([
          'employee_id'=> $employeeId,
          'nom'=> $request->nom,
          'prenom'=> $request->prenom,
          'date_naissance'=> $request->date_naissance,
          'genre'=> $request->genre,
          'created_at' => now(),
          'updated_at' => now(),
        ]
        );

        return redirect()->route('employees.index')->with('success','Enfant ajouté avec succès');
    }
}
