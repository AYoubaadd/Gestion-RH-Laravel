

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Liste des Employés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
i{
    font-size: 15px;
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
                <h1 class="my-4 title">Liste des Employés</h1>
                @if ($employees-> isEmpty())
                <div class="alert alert-info">Aucun employé trouvé.</div>
                @else
                <a href="{{route('Ex_employees')}}" class="btn btn-primary" >
                    <i class="bi bi-clock"></i> Voir les employés démissionnaires
                   </a>
                   <table class="table table-striped ">
                       <thead>
                           <tr>
                               <th>Matricul</th>
                               <th>Nom</th>
                               <th>Prénom</th>
                               <th>CIN</th>
                               <th>Numéro tele</th>
                               <th>Situation Social</th>
                               <th>Poste</th>
                               <th>Actions</th>
                           </tr>
                       </thead>
                       <tbody>
                           @foreach ($employees as $employee)
                               
                               <tr>
                                   <td>
                                        <a href="{{route('employees.profile',$employee->id)}}">
                                            {{ $employee->id }}
                                        </a>
                                   </td>
                                   <td>{{ $employee->name }}</td>
                                   <td>{{ $employee->Prenom }}</td>
                                   <td>{{ $employee->CIN }}</td>
                                   
                                   <td>{{ $employee->N_tele }}</td>
                                   <td>{{ $employee->Situation_Social}}</td>
                                   <td>{{ $employee->position }}</td>
                                   <td>
                                       <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil"></i> Modifier
                                       </a>
                                   
                                       @if ($employee->Situation_Social=="Marié(e)")
                                       <a href="{{ route('Enfant', $employee->id) }}" class="btn btn-submit btn-sm">
                                            <div class="form-control"><i class="bi bi-plus "></i>Ajouter enfant</div>
                                       </a>
                                       @endif
                                       
                                   </td>
                               </tr>
                               
                               
                           @endforeach
                       </tbody>
                   </table>
                @endif
                
                
                    <div class="links">
                        {{ $employees->links() }}
                    </div>
                    
                
                
                
                
            
            </main>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
