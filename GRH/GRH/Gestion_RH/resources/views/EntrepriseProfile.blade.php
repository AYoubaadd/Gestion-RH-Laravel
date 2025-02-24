<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Entreprise Profile</title>
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <style>
        .main {
            flex: 1;
            padding: 20px;
            
            margin-left: 25%;
        }

        .employee-container {
            height: 100vh;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .employee-form {
            width: 100%;
            max-width: 800px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .password-form {
            width: 100%;
            max-width: 300px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-left: auto;
            margin-top: -384px;
        }
        .title{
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
            
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main-content">
                <h1 class="my-4 title">Profile de l'entreprise</h1>
                
                <div class="employee-container">
                    <div class="employee-form">
                        <div class="col-md-6 mb-3">
                            <h6>Libellé de l'entreprise</h6>
                            <div class="form-control">{{ $entreprise->libelle }}</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <h6>Numéro de téléphone</h6>
                            <div class="form-control">{{ $entreprise->N_tele }}</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6>Raison sociale</h6>
                            <div class="form-control">{{ $entreprise->Raison_Social }}</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6>Siège</h6>
                            <div class="form-control">{{ $entreprise->Siege }}</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6>Fix</h6>
                            <div class="form-control">{{ $entreprise->Fix }}</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <h6>Id Fiscale</h6>
                            <div class="form-control">{{ $entreprise->Id_Fiscale }}</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <h6>Registre de Commerce</h6>
                            <div class="form-control">{{ $entreprise->Register_commerce }}</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <h6>Date de création de compte</h6>
                            <div class="form-control">{{ $entreprise->created_at }}</div>
                        </div>
                       
                    </div>

                    <div class="password-form">
                        <h5>Changer le mot de passe</h5>
                        <form action="{{ route('Update_password', ['id'=>$entreprise->id])}}" method="post" >
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                            </div>
    
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
                            </div>
    
                            <button type="submit" class="btn btn-primary w-50">Modifier</button>
                        </form>
                    </div>
                </div>
                
            </main>
        </div>
    </div>
</body>
</html>
