<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">   
    <title>Fiche de paie</title>
    <style>
        .footer {
        
      
       
    }
        .main-content {
    flex: 1;
    padding: 20px;
    
  
    margin-left: 25%;
 
}
.entrep{
    color: rgb(0, 76, 255);
}

        
        
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @include('partials.EmployeNavbar')
         
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main-content">
                <div class="d-flex justify-content-end align-items-end col-md-12 mb-2 w-50"><i class="bi bi-search m-2"></i><select name="" id="" class="form-control w-50">
                   @foreach ($monthsYears as $monthYear)
                       <option value="{{$monthYear->month_year}}">{{$monthYear->month_year}}</option>
                   @endforeach
                    

                </select>
                </div>
                <h2 class="text-center">BULLETIN DE SALAIRE</h2><br>
                 
                <div class="row mb-3">
                    
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Raison Sociale: {{$entreprise->Raison_Social}}</td>
                                    <td>N° CNSS:</td>
                                </tr>
                                <tr>
                                    <td>Adresse: {{$entreprise->Siege}}</td>
                                    <td></td>
                                </tr>
                            </table>
                        </div>
                    </div>
    
                    
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <th >Période</th>
                                <th>Édité le :</th>
                                <tr>
                                    <td>{{ now()->format('F Y') }}</td>
                                    <td>{{ now()->format('d/m/Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
    
                <div class="row mb-3">
                    
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Nom:</td>
                                    <td>{{ Auth::guard('employees')->user()->name }}</td>
                                </tr>
                                <tr>
                                    <td>Prénom:</td>
                                    <td>{{ Auth::guard('employees')->user()->Prenom }}</td>
                                </tr>
                                <tr>
                                    <td>Matricule:</td>
                                    <td>{{ Auth::guard('employees')->user()->id }}</td>
                                </tr>
                                <tr>
                                    <td>Emploi:</td>
                                    <td>{{ Auth::guard('employees')->user()->position }}</td>
                                </tr>
                                <tr>
                                    <td>Service:</td>
                                    <td>{{ $service->name }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
    
                    
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Date Embauche:</td>
                                    <td>{{ Auth::guard('employees')->user()->Date_embauche }}</td>
                                </tr>
                                <tr>
                                    <td>Date Ancienneté:</td>
                                    <td>{{ Auth::guard('employees')->user()->Date_embauche }}</td>
                                </tr>
                                <tr>
                                    <td>Date de Naissance:</td>
                                    <td>{{ Auth::guard('employees')->user()->Date_naissance }}</td>
                                </tr>
                                <tr>
                                    <td>N° CIN:</td>
                                    <td>{{ Auth::guard('employees')->user()->CIN }}</td>
                                </tr>
                                <tr>
                                    <td>N° CNSS:</td>
                                    <td>{{ Auth::guard('employees')->user()->cnss_number ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-bordered ">
                                <tr>
                                   <td>Mode de paiement : </td>
                                   <td>{{$entreprise->mode_paiement}}</td>
                                </tr>
                           </table>
                        </div>
                    </div>


                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th class="text-center">LIBELLE</th>
                                <th class="text-center">NBRE/BASE</th>
                                <th class="text-center">TAUX</th>
                                <th class="text-center">GAIN</th>
                                <th class="text-center">RETENUE</th>
                            </tr>
                            <tr>
                                <td>Sal. Base Horaire</td>
                                <td class="text-end">{{ (float)$nbr_heure->sum_heure }}</td>
                                <td class="text-end">{{ (float)Auth::guard('employees')->user()->sal_base_horaire }}</td>
                                <td class="text-end">{{$sal_base}}</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Prime d'Ancienneté</td>
                                <td></td>
                                <td class="text-end">{{$taux_anciente->taux}}</td>
                                <td class="text-end">{{ $prime_ancienete }}</td>
                                <td></td>
                            </tr>
                                    
                                @foreach ($primes as $prime)
                                <tr>
                                    
                                    <td>Prime {{$prime->type_primes}}</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end"> {{(float)$prime->montant }}</td>
                                    <td></td>
                                </tr>
                                   
                                @endforeach
                            
                               
                            <tr>
                                <td>Brut Réel</td>
                                <td class="text-end">{{$brut_reel}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Brut Imposable</td>
                                <td class="text-end">{{$brut_reel}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Cotisation CNSS</td>
                                <td></td>
                                <td class="text-end">4.48</td>
                                <td></td>
                                <td class="text-end">{{$cot_cnss}}</td>
                            </tr>

                            <tr>
                                <td>Cotisation AMO</td>
                                <td></td>
                                <td class="text-end">2.26</td>
                                <td></td>
                                <td class="text-end">{{ $cot_amo}}</td>
                            </tr>

                            <tr>
                                <td>Cotisation CIMR</td>
                                <td></td>
                                <td class="text-end">6</td>
                                <td></td>
                                <td class="text-end">{{$cot_cimr}}</td>
                            </tr>

                            <tr>
                                <td>Frais Professionnels</td>
                                <td></td>
                                <td class="text-end">20</td>
                                <td></td>
                                <td class="text-end">{{ $frais_pro}}</td>
                            </tr>

                            <tr>
                                <td>Net Imposable</td>
                                <td class="text-end">{{$net_imposable}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>IR</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-end">{{$IR}}</td>
                            </tr>

                            <tr>
                                <td>Charge Familial</td>
                                <td></td>
                                <td></td>
                                <td class="text-end">{{$charge_familial}}</td>
                                <td></td>
                            </tr>

                            <tr>
                                <td>Gain Net</td>
                                <td class="text-end">{{$sal_net}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            
                        </table>
                        <a href="{{ route('download.fiche_paie') }}" class="btn btn-primary">Télécharger</a>
                    </div>
                </div>
            </main>
        </div>
    </div>
    

</body>
</html>