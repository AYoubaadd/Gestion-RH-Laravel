<?php

namespace App\Http\Controllers;



use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicesController extends Controller
{

    public function create()
{
    

    
    

    return view('Add_services');
}


    public function index()
    {   
        $entreprise = Auth::user();

        
        
        $services = DB::table('services')
        ->join('entreprises', 'services.entreprise_id', '=', 'entreprises.id')
        ->where('services.entreprise_id', $entreprise->id)
        ->groupBy('departement', 'services.id')
        ->select('services.*')
        ->paginate(6);

            return view('services', compact('services'));
    }



    public function store(Request $request)
    {  
         $entreprise = Auth::user();
        
        $request->validate([
            
            'name' => 'required|string|max:255',

            'departement' => 'required',
            'description' => 'required',
        ]);
    
       
        DB::table('services')->insert([
            'name' => $request->name,
            'departement' => $request->departement,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
            'entreprise_id' => $entreprise->id,
        ]);
        
                // Rediriger avec un message de succès
                return redirect()->route('services.index')->with('success', 'Service ajoutés avec succès');

        
    }

}