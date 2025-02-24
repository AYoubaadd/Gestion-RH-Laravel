<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">   
    <title>Demander Congé</title>
    <style>
        .main-content {
    flex: 1;
    padding: 20px;
    
    margin-top: -30%;
    margin-left: 25%;
}

        
        
    </style>
</head>
<body>
    <div class="container-fluid">
      
       
       
        <div class="row">
             @include('partials.EmployeNavbar')
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 main-content">
                  <h2>Demander Congé</h2><br><br>
                  
                    <p>Nombre de jours de congé initaile : {{Auth::guard('employees')->user()->nbr_jours_initiale }}</hp><br>
                    @if($nbr_jour && $nbr_jour->total_jours)
                       <p>Nombre de jours de congé : {{ $nbr_jour->total_jours }}</p>
                    @else
                       <p>Nombre de jours de congé : NUUL.</p>
                    @endif
                    <p>Nombre de jours de congé restants : {{Auth::guard('employees')->user()->nbr_jours_initiale - $nbr_jour->total_jours }}</p>
                    <br>

                    @if (Auth::guard('employees')->user()->nbr_jours_initiale - $nbr_jour->total_jours != 0)
                        <form action="" method="POST">
                            <div class="col-md-12 mb-3">
                                <label for="created_at" class="form-label"><h6>Date de déppart</h6></label>
                                <input type="date" class="form-control" id="created_at" name="created_at" required>
                           
                            </div>
    
                            <div class="col-md-12 mb-3">
                                <label for="date_arrivée" class="form-label"><h6>Date d'arriver</h6></label>
                                <input type="date" class="form-control" id="date_arrivée" name="date_arrivée" required>
                           
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                        </form>
                    @else
                        <div class="alert alert-danger">vous ne pouvais pas prendre le congée</div>
                    @endif

            </main>
        </div>
    </div>

</body>
</html>