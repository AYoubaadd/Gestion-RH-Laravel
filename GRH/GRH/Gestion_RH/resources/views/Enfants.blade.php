

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Ajouter un enfant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
                .main{
    flex: 1;
    padding: 20px;
    
    margin-top: -60%;
    margin-left: 25%;
    .pagination {
    font-size: 0.870rem; 
}

.pagination .page-item .page-link {
    padding: 0.24rem 0.4rem;
    font-size: 0.870rem; 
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
            @include('partials.navbar')
            
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main">
                
                <h1 class="my-4">Ajouter un enfant de : {{ $employee->name}} {{ $employee->Prenom}}</h1>
                <form action="{{route('Enfant.store' , ['id' => $employee->id])}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nom" class="form-label"><h6>Nom de l'enfant</h6></label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="{{ $employee->name}}" required>
                    </div>
                    <div class="mb-3">
                        <label for="prenom" class="form-label"><h6>Prénom de l'enfant</h6></label>
                        <input type="text" class="form-control" id="prenom" name="prenom" required>
                    </div>
                    <div class="mb-3">
                        <label for="genre" class="form-label"><h6>Genre de l'enfant</h6></label>
                        <select name="genre" id="genre" class="form-control" required>
                            <option value="homme" >Homme</option>
                            <option value="femme" >Femme</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date_naissance" class="form-label"><h6> Date de naissance</h6></label>
                        <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Ajouter</button>

                </form>
                
                   
                    
                
                
                
                
            
            </main>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>