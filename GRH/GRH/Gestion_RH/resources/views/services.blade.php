<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Services</title>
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
                <h1 class="my-4 title">Services et départements </h1>
                
                <a href="{{route('services.create')}}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Ajouter service
                </a>
                @if ($services->isEmpty())
                <div class="alert alert-info">Aucune service trouvé.</div>
                    
                @else
                <table class="table table-striped ">
                    <thead>
                        <tr>
                            <th>Libellé de service</th>
                            <th>Département</th>
                            <th>Description</th>
                            <th>Date de Création</th>
                            
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td>{{ $service->name}}</td>
                                <td><div class="form-control">{{ $service->departement}}</div></td>
                                <td>{{ $service->description }}</td>
                                <td>{{ $service->created_at }}</td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
                
                
                
                {{$services->links() }}
              
            </main>
            
        </div>
        </div>
</body>
</html>