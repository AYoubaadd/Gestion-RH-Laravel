<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Primes</title>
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
                <h1 class="my-4 title">Liste des Primes </h1>
                
                <a href="{{route('primes.create')}}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Donner prime
                </a>
                @if ($primes->isEmpty())
                <div class="alert alert-info mt-4"> Aucune primes trouvée</div>
                @else
                <table class="table table-striped ">
                    <thead>
                        <tr>
                            <th>Matricul</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Type de prime</th>
                            <th>Montant</th>
                            <th>Date </th>
                            
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($primes as $prime)
                            <tr>
                                <td>{{ $prime->employee_id }}</td>
                                <td>{{ $prime->name }}</td>
                                <td>{{ $prime->Prenom }}</td>
                                <td><div class="form-control">{{ $prime->type_primes }}</div></td>
                                <td>{{ $prime->montant}}</td>
                                <td>{{ $prime->created_at}}</td>
                                
                                
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @endif
                
                
                {{$primes->links() }}
              
            </main>
            
        </div>
        </div>
</body>
</html>