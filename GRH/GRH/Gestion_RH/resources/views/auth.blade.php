<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Page de Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        a{
            margin-left: 23%;
        }
    </style>
</head>
<body>
    <a href="{{route('index')}}"> <div class="btn btn-primary"><i class="bi bi-arrow-left"></i>Retour</div></a>
    <div class="container login-container">
    
        <div class="login-form">
            <h2 class="text-center">Connexion</h2>
            
            <form method="POST" action="{{ route('auth') }}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="mb-3">
                    <label for="libelle" class="form-label">Libellé de la société</label>
                    <input type="text" class="form-control" id="libelle" name="libelle" required>
                    @if($errors->has('libelle'))
                        <div class="alert alert-danger">{{ $errors->first('libelle') }}</div>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    @if($errors->has('password'))
                        <div class="alert alert-danger">{{ $errors->first('password') }}</div>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary w-100">Connexion</button>
            </form>
            <a href="{{ route('register') }}">Vous n'avez pas de compte</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

