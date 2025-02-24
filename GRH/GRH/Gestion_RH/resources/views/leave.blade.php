<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Dèmissions</title>
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <style>
        .main{
flex: 1;
padding: 20px;

margin-top: -60%;
margin-left: 25%;
.pagination {
font-size: 0.870rem; /* Adjust the size as needed */
}

.pagination .page-item .page-link {
padding: 0.24rem 0.4rem; /* Adjust padding for smaller icons */
font-size: 0.870rem; /* Adjust font size for smaller text */
}

}
.links{
margin-left: 90%;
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
                <h1 class="my-4 title">Les demandes de démission</h1>
                
                @if ($demissions->isEmpty())
                <div class="alert alert-info">Aucune demande trouvé.</div>
                @else
                <table class="table table-striped ">
                    <thead>
                        <tr>
                            <th>Matricul</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Date de la demande</th>
                            <th>Date de réponse</th>
                            <th>Reason</th>
                            <th>Montant de R F</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                            
                        @foreach ($demissions as $demission)
                            @if ($demission->situation=='pending')
                                
                            
                          
                            <tr>
                                <td>{{$demission->employee_id }}</td>
                                <td>{{ $demission->name }}</td>
                                <td>{{ $demission->Prenom }}</td>
                                <td>{{ $demission->created_at }}</td>
                                <td>{{ $demission->updated_at }}</td>
                                <td>{{ $demission->reason}}</td>
                                
                                
                                    <form action="{{route('Leave.update', ['id' => $demission->id ,'employee_id' => $demission->employee_id])}}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <td><input type="number" name="montant_règlement_final" min="0" class="form-control"></td>
                                        <td>
                                            <select name="status" id="status" class="form-control">
                                                <option value="Accepter" >Accepter</option>
                                                <option value="Refuser">Refuser</option>
                                            </select>
                                        </td>

                                    <td><button type="submit" class="btn btn-primary ">Modifier</button></td>
                                    </form>
                                
                            </tr>
                            
                            @endif
                            @endforeach


                            @foreach ($demissions as $demission)
                            @if ($demission->situation!='pending')
                                
                            
                          
                            <tr>
                                <td>{{$demission->employee_id }}</td>
                                <td>{{ $demission->name }}</td>
                                <td>{{ $demission->Prenom }}</td>
                                <td>{{ $demission->created_at }}</td>
                                <td>{{ $demission->updated_at }}</td>
                                <td>{{ $demission->reason}}</td>
                                <td>{{ $demission->montant_règlement_final}}</td>
                                <td><div class="form-control">{{ $demission->situation}}</div></td>
                                    
                                
                            </tr>
                            
                            @endif
                            @endforeach
                                
                            
                            
                            
                            
                        
                    </tbody>
                </table>
                @endif
                
                
                    <div class="links">
                        {{ $demissions->links() }}
                    </div>
                    
                
                
                
                
            
            </main>
        </div>
    </div>

</body>
</html>