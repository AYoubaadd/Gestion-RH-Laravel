
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Les demandes de congés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
                .main{
    flex: 1;
    padding: 20px;
    
    margin-top: -60%;
    margin-left: 25%;


}
.title{
    color: blue;
}

    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @include('partials.navbar')
            
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main">
                @if (session('success'))
                    <div class="alert alert-success">
                       {{ session('success') }}
                    </div>
                @endif
                
                <h1 class="my-4 title">Liste des demandes de congés</h1>
                
                @if($conges->isEmpty())
                   <div class="alert alert-info"> Aucune demande de congés trouvée </div>
                @else

                <table class="table table-striped ">
                    <thead>
                        <tr>
                            <th>Matricul</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Post</th>
                            <th>Date de départ</th>
                            <th>Date d'arrivée</th>
                            <th>Nbr de jours</th>
                            <th>N J R</th>
                            <th>Statut</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($conges as $conge)
                        @php
                        
                        $dateArrivee = \Carbon\Carbon::parse($conge->date_arrivée);
                        $dateCreated = \Carbon\Carbon::parse($conge->created_at);
                        @endphp
                            @if ($conge->statut=='pending')
                            
                            <tr>
                                <td>{{ $conge->employee_id }}</td>
                                <td>{{ $conge->name }}</td>
                                <td>{{ $conge->Prenom}}</td>
                                <td>{{ $conge->position}}</td>
                                <td>{{ $conge->created_at }}</td>
                                <td>{{ $conge->date_arrivée }}</td>
                                <td>{{ $dateArrivee->diffInDays($dateCreated) }}  jours</td>

                                @foreach ($nbr_jour as $nj)
                                

                                    @if ($nj->employee_id==$conge->employee_id)


                                        <td>{{$nj->nbr_jours_initiale-$nj->total_jours}} jours</td>

                                    @endif

                                @endforeach
                                
                                

                                <form action="{{route('conges.edite', $conge->id)}}" method="post">
                                    @csrf
                                    @method('PUT')
                                        <td>
                                            <select name="statut" id="statut" class="form-control">
                                             <option value="Accepter">Accepter</option>
                                             <option value="Refuser">Refuser</option>
                                            </select>
                                        </td>  
                                         <td><button type="submit" class="btn btn-primary ">Modifier</button></td>
                                </form>
                            </tr>
                            @endif
                        @endforeach 



                        @foreach ($conges as $conge)
                        @php
                        
                        $dateArrivee = \Carbon\Carbon::parse($conge->date_arrivée);
                        $dateCreated = \Carbon\Carbon::parse($conge->created_at);
                        @endphp

                        @if ($conge->statut!='pending')
                            
                            <tr>
                                <td>{{ $conge->employee_id }}</td>
                                <td>{{ $conge->name }}</td>
                                <td>{{ $conge->Prenom}}</td>
                                <td>{{ $conge->position}}</td>
                                <td>{{ $conge->created_at }}</td>
                                <td>{{ $conge->date_arrivée }}</td>
                                <td>{{ $dateArrivee->diffInDays($dateCreated) }} jours</td>
                                @foreach ($nbr_jour as $nj)

                                    @if ($nj->employee_id==$conge->employee_id)

                                        <td>{{$nj->nbr_jours_initiale-$nj->total_jours}} jours</td>

                                    @endif

                                @endforeach
                                <td>{{ $conge->statut }}</td>
                            </tr>
                            @endif
                        @endforeach 
                    </tbody>
                </table>
                
                
                
                

                @endif
                {{ $conges->links() }}
                
            
            </main>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>