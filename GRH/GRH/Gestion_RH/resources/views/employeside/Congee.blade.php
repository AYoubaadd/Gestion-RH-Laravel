<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">   
    <title>Congée</title>
    <style>
        .main-content {
    flex: 1;
    padding: 20px;
    
    margin-top: -30%;
    margin-left: 25%;
}

        
        
    </style>
</head>
<body>
    <div class="container-fluid">
        
        <div class="row">
             @include('partials.EmployeNavbar')
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 main-content">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{session('success')}}
                    </div>
                @endif

                  <h2>Historique de mes congées</h2>
                  <br>
                  @if (Auth::guard('employees')->user()->soft_delete == 0)

                    <a href="{{route('congee.creat')}}" class="btn btn-primary">
                       <i class="bi bi-plus"></i>Demander une congée
                    </a><br><br><br>

                  @endif
                  

                @if ($conges->isEmpty())
                     <div class="alert alert-primary">
                        Aucune congée trouvé.
                     </div>
                @else
                    <table class="table table-striped">
                        <thead>
                            <th>Date de la demande</th>
                            <th>Date de debut de congée</th>
                            <th>Date d'arriver</th>
                            <th>Nombre de jours</th>
                            <th>Statut</th>
                        </thead>
                        <tbody>
                            @foreach($conges as $conge)
                            <tr>
                                <td>{{$conge->created_at}}</td>
                                <td>{{$conge->created_at}}</td>
                                <td>{{$conge->date_arrivée}}</td>
                                <td>{{$conge->nbr_jours}}</td>
                                <td><div class="form-control">{{$conge->statut}}</div></td>

                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                    {{$conges->links()}}
                @endif

            </main>
        </div>
    </div>

</body>
</html>