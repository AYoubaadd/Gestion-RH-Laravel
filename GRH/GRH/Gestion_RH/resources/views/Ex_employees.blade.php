<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Liste des Employés démissionnaires</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
               

.pagination .page-item .page-link {
    padding: 0.24rem 0.4rem; /* Adjust padding for smaller icons */
    font-size: 0.870rem; /* Adjust font size for smaller text */
}

}
.links{
    margin-left: 90%;
}

    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            

            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main">
                
                <h1 class="my-4">Liste des Employés démissionnaires</h1>
                @if ($demissions -> isEmpty())
                <div class="alert alert-info">Aucun employé démissionnaire trouvé.</div>
                @else
                <table class="table table-striped ">
                    <thead>
                        <tr>
                            <th>Matricul</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>CIN</th>
                            <th>Genre </th>
                            <th>N telephone </th>
                            <th>Poste</th>
                            <th>Date d'embauche</th>
                            <th>Date de la demande</th>
                            <th>Date de réponse</th>
                            <th>Reason</th>
                            <th>Montant de R F</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($demissions as $demission)
                            
                        <tr>
                            <td>{{$demission->id }}</td>
                            <td>{{ $demission->name }}</td>
                            <td>{{ $demission->Prenom }}</td>
                            <td>{{ $demission->CIN }}</td>
                            <td>{{ $demission->Genre }}</td>
                            <td>{{ $demission->N_tele}}</td>
                            <td>{{ $demission->position }}</td>
                            <td>{{ $demission->Date_embauche }}</td>
                            <td>{{ $demission->created_at }}</td>
                            <td>{{ $demission->updated_at }}</td>
                            <td>{{ $demission->reason}}</td>
                            <td>{{ $demission->montant_règlement_final}}</td>
                            
                                
                            
                        </tr>
                           
                            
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>