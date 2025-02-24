
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Les Demandes</title>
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
                <h1 class="my-4 title">Liste des demandes</h1>
                
                @if($demandes->count())
                <table class="table table-striped ">
                    <thead>
                        <tr>
                            <th>Matricul</th>
                            <th>Nom</th>
                            <th>Type Demande</th>
                            <th>description</th>
                            <th>Date </th>
                            <th>statut</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($demandes as $demande)
                        @if ($demande->status=='pending')
                            
                            <tr>
                                <td>{{ $demande->employee_id }}</td>
                                <td>{{ $demande->name }}</td>
                                <td>{{ $demande->type_demande}}</td>
                                <td>{{ $demande->description }}</td>
                                <td>{{ $demande->created_at }}</td>
                                <form action="{{route('demandes.update',$demande->id)}}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <td>
                                        <select name="status" id="status" class="form-control">
                                            <option value="Accepter">Accepter</option>
                                            <option value="Refuser">Refuser</option>
                                        </select>
                                    </td>
                                    <td><button type="submit" class="btn btn-primary ">Modifier</button></td>
                                </form>
                            </tr>
                            @endif
                        @endforeach 

                        @foreach ($demandes as $demande)
                        @if ($demande->status!='pending')
                            
                            <tr>
                                <td>{{ $demande->employee_id }}</td>
                                <td>{{ $demande->name }}</td>
                                <td>{{ $demande->type_demande}}</td>
                                <td>{{ $demande->description }}</td>
                                <td>{{ $demande->created_at }}</td>
                                <td><div class="form-control">{{ $demande->status }}</div></td>
                            </tr>
                            @endif
                        @endforeach 
                    </tbody>
                </table>
                
                
                {{ $demandes->links() }}
                @else 
                <div class="alert alert-info">Aucune demande trouvée.</div>

                @endif
                
                
            
            </main>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>