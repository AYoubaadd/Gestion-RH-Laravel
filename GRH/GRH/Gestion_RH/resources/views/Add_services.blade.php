<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Ajouter service</title>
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
            @include('partials.navbar')
            
            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main">
                
                <h1 class="my-4">Ajouter service</h1>
                
                <form method="POST" action="{{route('services.store')}}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Libellé de service</label>
                            <input type="texte" class="form-control" id="name" name="name" required>
                               
                            
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="departement" class="form-label">Département</label>
                            <select class="form-control" name="departement" id="departement"  required>
                                <option value="Ressources Humaines">Ressources Humaines (RH)</option>
                                <option value="Finance et Comptabilité">Finance et Comptabilité</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Ventes">Ventes</option>
                                <option value="Production / Opérations">Production / Opérations </option>
                                <option value="Logistique / Supply Chain">Logistique / Supply Chain</option>
                                <option value=" Client">Client</option>
                                <option value="Recherche et Développement">Recherche et Développement (R&D)</option>
                                <option value="Informatique / IT ">Informatique / IT </option>
                                <option value=" Juridique"> Juridique</option>
                                <option value="Achats ">Achats </option>
                                <option value="Qualité ">Qualité </option>
                                <option value="Communication">Communication</option>
                                <option value="Stratégie / Planification">Stratégie / Planification</option>
                                <option value=" Audit Interne"> Audit Interne</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" required cols="30" rows="10"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                </form>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
