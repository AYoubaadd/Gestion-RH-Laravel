<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Notre service</title>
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
        .left{
            margin-right: 50%;
        }
        
        .rghit{
            margin-left: 50%;
            margin-top: -50%

        }
    </style>
</head>
<body>
    <h2 class="text-center">NOTRE SERVICE</h2>
    <div class="login-container left">
        <div class="login-form">
            <h2 class="text-center">Espace de l'Employé  </h2><br>
            <h3 class="text-center" >
                <a href="/employeside/login"  >Cliquer ici</a>
            </h3>
        </div>
    </div>

    <div class="login-container rghit">
        <div class="login-form">
            <h2 class="text-center">Espace de l'Entreprise  </h2><br>
            <h3 class="text-center">
                <a href="{{ route('login')}}" class="text-center"> Cliquer ici</a>
            </h3>
        </div>
    </div>
</body>
</html>