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
                @if (session('success'))
                    <div class="alert alert-success">
                          {{session('success')}}
                    </div>
                @endif
                    <h1>Mes missions</h1>
                    @if ($missions->isEmpty())
                    <div class="alert alert-primary"> Aucune mission</div>
                    
                        
                    @else
                    <br>
                    <br>
                    <br>
                    <table class="table table-striped">
                        <thead>
                            <th>Déscription</th>
                            <th>Statut</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Date de réalisation</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            @foreach ($missions as $mission)
                            <tr>
                            <td>{{$mission->description}}</td>
                            <form action="{{route('Mission.update',['id'=>$mission->id])}}" method="POST">
                                @csrf
                                @method('put')
                            <td>
                                @if ($mission->status != 'Terminer')
                                <select name="status" id="status" class="form-control">
                                    <option value="Bien Reçu">Bien Reçu</option>
                                    <option value="Terminer">Terminer</option>
                                </select>
                                @else
                                    {{$mission->status}}
                                @endif  
                            </td>
                        
                            <td>{{$mission->date_debut}}</td>
                            <td>{{$mission->date_fin}}</td>
                            <td>{{$mission->date_realisation}}</td>
                            @if ($mission->status != 'Terminer')
                            <td><button type="submit" class="btn btn-primary">Modifier</button></td>
                            @endif
                            
                        </form>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{$missions->links()}}
                    @endif
                
            </main>
        </div>  
    </div>   
</body>
</html>