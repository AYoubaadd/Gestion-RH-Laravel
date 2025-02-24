<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Historique des Demandes</title>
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


                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                 @endif


                <h1 class="my-4">Historique des demandes</h1>
                

                @if ($employe->soft_delete == 0)

                    <a href="{{route('demande.Create')}}" class="btn btn-primary">
                        <i class="bi bi-plus"></i>Ajouter une demande
                    </a>
                @endif
                

                @if($demandes->isEmpty())

                    <div class="alert alert-info mt-4">Aucune demandes pour l'instant</div>

                @else
                
                    <table class="table table-striped">
                        <thead>
                            <th>Type de demande</th>
                            <th>Déscription</th>
                            <th>Statut</th>
                            <th>Date de la demande</th>
                            <th>Date de réponse</th>
                        </thead>
                        <tbody>
                            @foreach ($demandes as $demande)
                            <tr>
                                <td>{{$demande->type_demande}}</td>
                                <td>{{$demande->description}}</td>
                                <td><div class="form-control">{{$demande->status}}</div></td>
                                <td>{{$demande->created_at}}</td>
                                <td>{{$demande->updated_at}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        
                    </table>    
                    
                @endif 
                {{ $demandes->links() }}
            </main>
        </div>
    </div>
</body>
</html>