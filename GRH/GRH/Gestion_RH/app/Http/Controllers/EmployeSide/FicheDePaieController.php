<?php
namespace App\Http\Controllers\EmployeSide;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;

class FicheDePaieController extends Controller
{
    public function downloadPayslip()
    {
        $employe = Auth::guard('employees')->id();

      $entreprise = DB::table('entreprises')
      ->join('contrats','entreprises.id' , '=' , 'contrats.entreprise_id')
      ->where('contrats.employee_id' ,  $employe)
      ->first();

      $service = DB::table('services')
      ->where('services.id',Auth::guard('employees')->user()->id_service)
      ->first();

      $nbr_heure = DB::table('pointage')
      ->where('employee_id',$employe)
      ->whereRaw('EXTRACT( MONTH FROM date) =?',[now()->month])
      ->select(DB::raw('sum(time_out - time_in) as sum_heure'))
      ->first();

      $sal_base = (float)$nbr_heure->sum_heure *(float)Auth::guard('employees')->user()->sal_base_horaire;


      $primes = DB::table('primes')
      ->where('employee_id', $employe)
      ->whereRaw('EXTRACT( MONTH FROM created_at) =?',[now()->month])
      ->select('primes.*')
      ->get();

      $sum_prime =0;
      foreach($primes as $p)
        $sum_prime = $sum_prime + (float)$p->montant ;
     

    $employe_id = Auth::guard('employees')->id();

// Get the date of hiring
$dateEmbauche = DB::table('employees')->where('id', $employe_id)->value('Date_embauche');

$monthsYears = DB::select("
    WITH RECURSIVE months AS (
        SELECT DATE_TRUNC('month', ?::DATE) AS month_year
        UNION ALL
        SELECT month_year + INTERVAL '1 month'
        FROM months
        WHERE month_year < DATE_TRUNC('month', NOW())
    )
    SELECT to_char(month_year, 'Month YYYY') AS month_year
    FROM months
    ORDER BY month_year", [$dateEmbauche]);
      
     
    
    $anciente = \Carbon\Carbon::parse(Auth::guard('employees')->user()->Date_embauche)->age;
   
    $taux_anciente = DB::table('ancienete')
    ->where('de' ,'<=',  $anciente)
    ->where( 'a', '>' ,$anciente )
    ->select('taux')
    ->first();

    $prime_ancienete = ($taux_anciente->taux/100 ) * $sal_base;


    $brut_reel = $sum_prime + $sal_base + $prime_ancienete;

    $cot_cnss=$brut_reel*0.0448;
    if($cot_cnss > 6000)
       $cot_cnss = 6000;

    $cot_amo = $brut_reel*0.0226;

    $cot_cimr = $brut_reel*0.06;

    $frais_pro =  $brut_reel*0.2;
    if($frais_pro > 2500)
       $frais_pro = 2500;

    $net_imposable = $brut_reel - $cot_cnss - $cot_amo - $cot_cimr - $frais_pro;

    $barem_IR = DB::table('revenu')
    ->where('de' ,'<=', (int)$net_imposable)
    ->where('a' ,'>' ,(int)$net_imposable)
    ->select('revenu.*')
    ->first();
    
    $IR = ($net_imposable * $barem_IR->taux_applicables /100 ) -$barem_IR->forfait_a_deduire;


    if(Auth::guard('employees')->user()->situation_Social != 'Célibataire' ){

        $nb_enfant = DB::table('enfants')
        ->where('enfants.employee_id' , Auth::guard('employees')->user()->id )
        ->count();

        $nb_famille = $nb_enfant + 2;

        if($nb_famille>6)
            $nb_famille = 6;
        
        $charge_familial = 30*$nb_famille;
    }
    else{
        $charge_familial = 30;}

    
    $sal_net = $net_imposable - $IR +$charge_familial;
        
        // Passer les données à la vue
        $pdf = PDF::loadView('employeside.FichePdf',  compact('entreprise', 'service' , 'nbr_heure' ,'sal_base' , 'prime_ancienete' ,'taux_anciente', 'primes', 'sum_prime' 
        ,'monthsYears', 'brut_reel', 'cot_cnss', 'cot_amo','cot_cimr','frais_pro' , 'net_imposable','IR', 'charge_familial', 'sal_net' ));

        // Retourner le PDF généré en téléchargement
        return $pdf->download('FichePdf.pdf');
    }
}
