<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    
    
    <title>Page d'accueil</title>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .main-content {
    flex: 1;
    padding: 20px;
    
    margin-top: -50%;
    margin-left: 25%;
}
span{
    color: blue;
}
        
        
    </style>
</head>
<body>
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="row">
            @include('partials.navbar')
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 main-content">
                <h1>Bienvenue sur l'éspace de l'entreprise :  <span> {{$entreprise->libelle}}</span></h1>
                
            </main>
        </div>
    </div>
            

    

    
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>
