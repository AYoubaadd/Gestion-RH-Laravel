<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">   
    <title>Home</title>
    <style>
        .main-content {
    flex: 1;
    padding: 20px;
    
    margin-top: -30%;
    margin-left: 25%;
}
span{
    color: rgb(0, 76, 255);
}
        
        
    </style>
</head>
<body>
    <div class="container-fluid">
        @if (session('success'))

        <div class="alert alert-success">
            {{session('success')}}
        </div>
            
        @endif
       
       
        <div class="row">
             @include('partials.EmployeNavbar')
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 main-content">
                  <h1>Welcome,<span> {{ Auth::guard('employees')->user()->name   }} {{ Auth::guard('employees')->user()->Prenom  }} </span><br>
                   Employé dans l'entreprise : <span>  {{$entreprise->libelle}}</span>
                  </h1>
            </main>
        </div>
    </div>

</body>
</html>