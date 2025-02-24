<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Profile de l'employé</title>
    <style>
        .main{
            flex: 1;
            padding: 20px;

            margin-left: 25%;
            }
       .employee-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }
        .employee-form {
            width: 100%;
            max-width: 800px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            
        }
        span{
            color: rgb(0, 72, 255);
        }

</style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
             
            @include('partials.EmployeNavbar');

            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main-content">
                
                <div class="employee-container">
                    <div class="employee-form">
                        <h2 class="text-center">Profil de l'Employé <span> {{Auth::guard('employees')->user()->name}} {{Auth::guard('employees')->user()->Prenom}} </span></h2>
                      
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6>Matricul</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->id}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Nom Complet</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->name}} {{Auth::guard('employees')->user()->Prenom}}</div>
                                </div>
                               
                                <div class="col-md-6 mb-3">
                                    <h6>CIN</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->CIN}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Genre</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->Genre}}</div>
                                </div>
                                @php
                                    $age = \Carbon\Carbon::parse(Auth::guard('employees')->user()->date_naissance)->age;
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <h6>Age</h6>
                                    <div class="form-control">{{$age}} ans</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Adresse</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->Adresse}}</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <h6>Numéro de telephone</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->N_tele}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Situation Social</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->Situation_Social}}</div>
                                </div>
                                @php
                                    $anciente = \Carbon\Carbon::parse(Auth::guard('employees')->user()->date_embauche)->age;
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <h6>Ancienneté</h6>
                                    <div class="form-control">{{$anciente}} ans</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Position</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->position}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Chef</h6>
                                    <div class="form-control">
                                     @if ($manager)
                                         {{$manager->name}}  {{$manager->Prenom}}  ({{$manager->position}})
                                     @else
                                         Aucun
                                     @endif
                                        
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Service</h6>
                                    <div class="form-control">{{$service->name}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Département</h6>
                                    <div class="form-control">{{$service->departement}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Nombre de jours de congés</h6>
                                    <div class="form-control">{{Auth::guard('employees')->user()->nbr_jours_initiale}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Type de contrat</h6>
                                    <div class="form-control">{{$contrat->type_contrat}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Mode de paiement</h6>
                                    <div class="form-control">{{$contrat->mode_paiement}}</div>
                                </div>

                               
                               
                                
                                @if (Auth::guard('employees')->user()->Situation_Social=='Marié(e)')

                                    <div class="col-md-6 mb-3">
                                        <h6>Nombre d'enfants</h6>
                                        <div class="form-control">{{$nb_enfant}}</div>
                                    </div>

                                    @if ($nb_enfant>=1)
                                        <div class="col-md-6 mb-3">
                                        <br>
                                        <a href="{{route('Enfants.index')}}"  class="btn btn-primary w-100" >Voir les informations des enfants</a>
                                    </div>
                                    @endif

                                @endif
                                
                                
                                
                      
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>