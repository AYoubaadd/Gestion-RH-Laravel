<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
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

</style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
             
            @include('partials.navbar');

            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main-content">
                
                <div class="employee-container">
                    <div class="employee-form">
                        <h2 class="text-center">Profil de l'Employé : {{$employe->name}} {{$employe->Prenom}}</h2>
                      
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6>Matricul</h6>
                                    <div class="form-control">{{$employe->id}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Nom</h6>
                                    <div class="form-control">{{$employe->name}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Prenom</h6>
                                    <div class="form-control">{{$employe->Prenom}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>CIN</h6>
                                    <div class="form-control">{{$employe->CIN}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Genre</h6>
                                    <div class="form-control">{{$employe->Genre}}</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <h6>Age</h6>
                                    <div class="form-control">{{$age}} ans</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Adresse</h6>
                                    <div class="form-control">{{$employe->Adresse}}</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <h6>Numéro de telephone</h6>
                                    <div class="form-control">{{$employe->N_tele}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Situation Social</h6>
                                    <div class="form-control">{{$employe->Situation_Social}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Ancienneté</h6>
                                    <div class="form-control">{{$anciente}} ans</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Position</h6>
                                    <div class="form-control">{{$employe->position}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Chef</h6>
                                    <div class="form-control">

                                        @if ($manager)
                                        {{$manager->Prenom}}  {{$manager->name}}
                                        @else
                                        Null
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
                                    <div class="form-control">{{$employe->nbr_jours_initiale}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Mode de paiement</h6>
                                    <div class="form-control">{{$contrat->mode_paiement}}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6>Type de contrat</h6>
                                    <div class="form-control">{{$contrat->type_contrat}}</div>
                                </div>
                                
                                @if ($employe->Situation_Social=='Marié(e)')
                                <div class="col-md-6 mb-3">
                                    <h6>Nombre d'enfants</h6>
                                    <div class="form-control">{{$nb_enfant}}</div>
                                </div>
                                 @if ($nb_enfant>=1)
                                     
                                 
                                <h4>Informations sur les enfants</h4>

                               @php
                                   $i=1;
                               @endphp

                                @foreach ($enfants as $enfant)
                                <h6>Enfant: {{$i}}</h6>

                                @php
                                    $i++;
                                @endphp

                                <div class="col-md-6 mb-3">
                                    <h6>Nom complet</h6>
                                    <div class="form-control">{{$enfant->nom}} {{$enfant->prenom}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Genre</h6>
                                    <div class="form-control">{{$enfant->genre}}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>Date de naissance</h6>
                                    <div class="form-control">{{$enfant->date_naissance}}</div>
                                </div>
                                @php
                                    $age = \Carbon\Carbon::parse($enfant->date_naissance)->age;
                                @endphp
                                   
                                
                                 <div class="col-md-6 mb-3">
                                    <h6>Age</h6>
                                    <div class="form-control">{{$age}} ans</div>
                                </div>

                                @endforeach
                                @endif
                                @endif
                                
                                
                               
                                
                      
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>