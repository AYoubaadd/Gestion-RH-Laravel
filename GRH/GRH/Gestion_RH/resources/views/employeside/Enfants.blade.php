<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Informations des enfants</title>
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
            color: rgb(0, 47, 255);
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
                        <h2 class="text-center">Les Enfants de l'Employé <span>{{Auth::guard('employees')->user()->name}} {{Auth::guard('employees')->user()->Prenom}}</span></h2>
                      <br>
                            <div class="row">
                                @php
                                $i=1;
                            @endphp

                             @foreach ($enfants as $enfant)
                             <br>
                             <h6>  <span><li>Enfant : {{$i}}</li></span></h6>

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
                            </div>
                    </div>
                </div>
            </main>
        </div>
    </div>