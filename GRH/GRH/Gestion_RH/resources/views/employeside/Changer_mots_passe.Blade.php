<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">   
    <title>Changer le mots de passe</title>
    <style>
        .main-content {
            flex: 1;
            padding: 20px;
    
            margin-top: -30%;
            margin-left: 25%;
        }
        .employee-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }
        .employee-form {
            width: 100%;
            max-width: 800px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            
        }

    </style>
</head>
<body>
    <div class="container-fluid">
        
        <div class="row">
             @include('partials.EmployeNavbar')
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 main-content">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{session('success')}}
                    </div>
                @endif

                <div class="employee-container">
                    <div class="employee-form">
                    <h4>Changer le mots de passe</h4>
                    <form action="{{route('Changer_mots_passe.update')}}" method="post" >
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="password" class="form-label">Nouvelle mots de passe</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le nouveau mots de passe</label>
                            <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Modifier</button>
                    </form>
                </div>
            </div>
        </div>
            </main>
        </div>
    </div>

</body>
</html>