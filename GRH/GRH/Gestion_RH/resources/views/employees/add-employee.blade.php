<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Ajouter Employé</title>
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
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
        .title{
    color: blue;
}
    </style>
</head>
<body>  

    <div class="container-fluid">
        <div class="row">
            @include('partials.navbar')

            <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-6 main-content">
                
                <div class="employee-container">
                    <div class="employee-form">
                        <h2 class="text-center title">Ajouter un Employé </h2>
                        <form method="POST" action="{{ route('employees.store') }}">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label"><li>Nom</li></label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Prenom" class="form-label"><li>Prénom</li></label>
                                    <input type="text" class="form-control" id="Prenom" name="Prenom" value="{{ old('Prenom') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Genre" class="form-label"><li>Genre</li></label><br>
                                    Homme : <input type="radio" name="Genre" value="Homme"><br>
                                    Femme  : <input type="radio" name="Genre" value="Femme">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Matricul" class="form-label"><li>Matricule</li></label>
                                    <input type="number" class="form-control" id="Matricul" min=0 name="Matricul" value="{{ old('Matricul') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Date_naissance" class="form-label"><li>Date de Naissance</li></label>
                                    <input type="date" class="form-control" id="Date_naissance" name="Date_naissance" value="{{ old('Date_naissance') }}" required>
                                </div>           
                                 <div class="col-md-6 mb-3">
                                    <label for="Date_embauche" class="form-label"><li>Date d'Embauche</li></label>
                                
                                    <input type="date" class="form-control" id="Date_embauche" name="Date_embauche" value="{{ old('Date_embauche') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Adresse" class="form-label"><li>Adresse</li></label>
                                    <input type="text" class="form-control" id="Adresse" name="Adresse" value="{{ old('Adresse') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="N_tele" class="form-label"><li>Numéro de Téléphone</li></label>
                                    <input type="text" class="form-control" id="N_tele" name="N_tele" value="{{ old('N_tele') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Situation_Social" class="form-label"><li>Situation Sociale</li></label><br>
                                    Marié(e) : <input type="radio" name="Situation_Social" id="Situation_Social" value="Marié(e)"><br>
                                    Célibataire : <input type="radio" name="Situation_Social" id="Situation_Social" value="Célibataire">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="CIN" class="form-label"><li>CIN</li></label>
                                    <input type="text" class="form-control" id="CIN" name="CIN" value="{{ old('CIN') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="position" class="form-label"><li>Poste</li></label>
                                    <input type="text" class="form-control" id="position" name="position" value="{{ old('position') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="id_chef" class="form-label"><li>Chef</li></label>
                                    <select class="form-control" id="id_chef" name="id_chef" >
                                             <option value="null">Aucun(e)</option>
                                        @foreach($managers as $manager)
                                            <option value="{{ $manager->id}}" aria-placeholder="null">{{ $manager->name}} {{ $manager->Prenom}}   ({{ $manager->position}})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="id_service" class="form-label"><li>Service</li></label>
                                    
                                    <select class="form-control" id="id_service" name="id_service" required>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}">
                                       {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="type_contrat" class="form-label"><li>Type de Contrat</li></label>
                                    <select class="form-control" name="type_contrat" id="type_contrat">
                                        <option value="CDD">CDD</option>
                                        <option value="CDI">CDI</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label  for="mode_paiement" class="form-label"><li>Mode de Paiement</li></label>
                                    <select class="form-control" name="mode_paiement" id="mode_paiement">
                                        <option value="Banque">Banque</option>
                                        <option value="Espéce">Espéce</option>

                                    </select>           
                                 </div>

                                 <div class="col-md-6 mb-3">
                                    <label for="Sal_base_horaire" class="form-label"><li>Salaire Base Horarire</li></label>
                                    <input type="number" class="form-control" min="5" id="Sal_base_horaire" name="Sal_base_horaire" value="{{ old('Sal_base_horaire') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nbr_jours_initiale" class="form-label"><li>Nombre de jours de congés</li></label>
                                    <input type="number" class="form-control" min="19" id="nbr_jours_initiale" name="nbr_jours_initiale" value="{{ old('nbr_jours_initiale') }}" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
