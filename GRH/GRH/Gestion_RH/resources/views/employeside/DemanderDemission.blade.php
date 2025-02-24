<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Demander Démission</title>
    <style>
        .main {
            flex: 1;
            padding: 20px;
            margin-top: -60%;
            margin-left: 25%;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @include('partials.EmployeNavbar')
            
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main">
           
                <h1 class="my-4">Demander Démission</h1>

                <form action="" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="reason" class="form-label"><h6>Reason</h6></label>
                           <textarea name="reason" id="reason" cols="30" rows="10" class="form-control" required></textarea>
                           
                        </div>
                        
                           
                        </div>
                        <button class="btn btn-primary w-100">Ajouter</button>
                    </div>
                </form>
            </main>    
        </div>   
    </div>      
    
</body>
</html>