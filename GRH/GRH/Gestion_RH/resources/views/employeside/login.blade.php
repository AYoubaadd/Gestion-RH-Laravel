<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <title>Employé Connexion</title>
    <style>
        .login-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-form {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
       
        small{
            color: red;
        }
    </style>
</head>
<body>
   <a href="{{route('index')}}"> <div class="btn btn-primary"><i class="bi bi-arrow-left"></i> Retour</div></a>

    <div class="login-container">
        <div class="login-form">
            <h2 class="text-center">Espace de l'Employé <br> Connexion </h2>
            <form action="{{route('Employe.login')}}" method="POST" >
             @csrf
             <div class="mb-3">
                <label for="name" class="form-label">Nom </label>
                <input type="text" class="form-control" id="name" name="name" required>
                @if($errors->has('name'))
                    <div class="alert alert-danger">{{ $errors->first('name') }}</div>
                @endif
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
                @if($errors->has('password'))
                <div class="alert alert-danger">{{ $errors->first('password') }}</div>
            @endif
            </div>

            <button type="submit" class="btn btn-primary w-100">Connexion</button>
            <small>NB: Pour se connecter pour la première fois  (password= CIN)</small>
            </form>
        </div>
    </div>
    
</body>
</html>