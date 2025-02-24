<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <title>Missions</title>
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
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
        <h1 class="my-4 title">Les missions </h1>
        
        <a href="{{route('missions.create')}}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Ajouter une mission
        </a>
        @if ($missions->isEmpty())
            <div class="alert alert-info mt-4"> Aucune mission trouvée</div>
        @else
        <table class="table table-striped ">
            <thead>
                <tr>
                    <th>Matricul</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>description</th>
                    <th>Date Debut</th>
                    <th>Date Fin</th>
                    <th>statut</th>
                    <th>Date de réalisation</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach ($missions as $mission)
                    <tr>
                        <td>{{ $mission->employee_id }}</td>
                        <td>{{ $mission->name}}</td>
                        <td>{{ $mission->Prenom}}</td>
                        <td>{{ $mission->description }}</td>
                        <td>{{ $mission->date_debut}}</td>
                        <td>{{ $mission->date_fin}}</td>
                        <td><div class="form-control">{{ $mission->status }}</div></td>
                        <td>{{ $mission->date_realisation}}</td>
                        
                        
                        
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        @endif
        
        
        {{$missions->links() }}
      
        
        
    
    </main>
    
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>