

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .register-container {
            height: 150vh;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 70%;
        }
        .register-form {
            width: 150%;
            max-width: 500px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        
        
    </style>
</head>
<body>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    
    <div class="container register-container">
        <div class="register-form">
            <h2 class="text-center">Inscription des entreprises</h2>
            <form method="POST" action="{{ route('register') }}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="mb-3">
                    <label for="libelle" class="form-label">Libellé de la société</label>
                    <input type="text" class="form-control" id="libelle" name="libelle" value="{{ old('libelle') }}" required>
                </div>
                <div class="mb-3">
                    <label for="N_tele" class="form-label">Numéro de téléphone</label>
                    <input type="text" class="form-control" id="N_tele" name="N_tele" value="{{ old('N_tele') }}" required>
                </div>
                <div class="mb-3">
                    <label for="Raison_Social" class="form-label">Raison sociale</label>
                    <input type="text" class="form-control" id="Raison_Social" name="Raison_Social" value="{{ old('Raison_Social') }}" required>
                </div>
                <div class="mb-3">
                    <label for="Siege" class="form-label">Siège</label>
                    <input type="text" class="form-control" id="Siege" name="Siege" value="{{ old('Siege') }}" required>
                </div>
                <div class="mb-3">
                    <label for="Fix" class="form-label">Fix</label>
                    <input type="text" class="form-control" id="Fix" name="Fix" value="{{ old('Fix') }}" required>
                </div>
                <div class="mb-3">
                    <label for="Id_Fiscale" class="form-label">ID Fiscale</label>
                    <input type="text" class="form-control" id="Id_Fiscale" name="Id_Fiscale" value="{{ old('Id_Fiscale') }}" required>
                </div>
                <div class="mb-3">
                    <label for="Register_commerce" class="form-label">Register de Commerce</label>
                    <input type="text" class="form-control" id="Register_commerce" name="Register_commerce" value="{{ old('Register_commerce') }}" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mots de passe</label>
                    <input type="password" class="form-control" id="password" name="password"   required>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmer le mots de passe</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"  required>
                </div>
                <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
            </form>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
