<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Ajouter une Demande</title>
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
           
                <h1 class="my-4">Ajouter  une demande</h1>

                <form action="{{ route('demande.store')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="type_demande" class="form-label"><h6>Type de la demande</h6></label>
                            <select class="form-control" name="type_demande" id="type_demande"  required>
                                <option value="Demande de télétravail">Demande de télétravail</option>
                                <option value="Demande de changement d'horaire">Demande de changement d'horaire</option>
                                <option value="Demande d'augmentation salariale">Demande d'augmentation salariale</option>
                                <option value="Demande de formation">Demande de formation</option>
                                <option value="Demande de matériel">Demande de matériel</option>
                                <option value="Demande de remboursement de frais">Demande de remboursement de frais</option>
                                <option value="Demande de mutation">Demande de mutation</option>
                                <option value="Demande de promotion">Demande de promotion</option>
                                <option value="Demande de consultation RH">Demande de consultation RH</option>
                                <option value="Demande de révision d'évaluation de performance">Demande de révision d'évaluation de performance</option>
                                <option value="Demande de régularisation de pointage">Demande de régularisation de pointage</option>
                                <option value="Demande d'acompte sur salaire">Demande d'acompte sur salaire</option>
                                <option value="Demande de suspension de contrat">Demande de suspension de contrat</option>
                                <option value="Demande d'absence exceptionnelle">Demande d'absence exceptionnelle</option>
                                
                            </select>
                            
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label"><h6>Description</h6></label>
                            <textarea name="description" id="description" cols="30" rows="10" class="form-control"></textarea>
                           
                        </div>
                        <button class="btn btn-primary w-100">Ajouter</button>
                    </div>
                </form>
            </main>    
        </div>   
    </div>      
    
</body>
</html>