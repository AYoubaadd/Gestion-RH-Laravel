<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>démission</title>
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
                    <h1>Démission</h1>
                    @if (Auth::guard('employees')->user()->soft_delete == 0)
                        <br>
                        <a class="btn btn-primary" href="{{route('Leave.DemanderDemission' )}}">
                            <i class="bi bi-plus"></i> Demander la démission
                        </a>
                    @endif
                    
                    @if ($leave->isEmpty())
                        <br><br><br>
                        <div class="alert alert-primary"> Aucune demande de Démission trouvée</div>
                    @else
                    <br>
                    <br>
                    <br>
                    <table class="table table-striped">
                        <thead>
                            <th>Reason</th>
                            <th>Statut</th>
                            <th>Montant de réglement </th>
                            <th>Date </th>
                            <th>Date de la réponse</th>
                        </thead>
                        <tbody>
                            @foreach ($leave as $l)
                            <tr>

                            <td>{{$l->reason}}</td>
                            <td><div class="form-control">{{$l->situation}}</div></td>
                            <td>{{$l->montant_règlement_final}}</td>
                            <td>{{$l->created_at}}</td>
                            <td>{{$l->updated_at}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{$leave->links()}}
                    
                    @endif
            </main>
        </div>
    </div>
    
</body>
</html>