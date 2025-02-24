<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des missions</title>
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    
    <style>
        .main {
            flex: 1;
            padding: 20px;
            margin-top: -60%;
            margin-left: 25%;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @include('partials.EmployeNavbar')
            
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main">
                    <h1>Mes Primes</h1>
                    
                    @if ($primes->isEmpty())
                    <br>
                    <br>
                    <br>
                    <div class="alert alert-primary"> Aucune Prime trovée</div>
                    
                        
                    @else
                    <br>
                    <br>
                    <br>
                    <table class="table table-striped">
                        <thead>
                            <th>Type de prime</th>
                            <th>Montant</th>
                            <th>Date </th>
                        </thead>
                        <tbody>
                            @foreach ($primes as $prime)
                            <tr>
                            <td>{{$prime->type_primes}}</td>
                            <td>{{$prime->montant}}</td>
                            <td>{{$prime->created_at}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{$primes->links()}}
                    @endif
                
            </main>
        </div>  
    </div>   
</body>
</html>