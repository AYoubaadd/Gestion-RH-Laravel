<!-- resources/views/employees/edit.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Modifier Employé</title>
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
        .main{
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
                <div class="employee-container">
                    <div class="employee-form">
                        <h2 class="text-center">Modifier les informations de l'Employé</h2>
                        <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="PUT">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $employee->name) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="Prenom" name="Prenom" value="{{ old('Prenom', $employee->Prenom) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Genre" class="form-label">Genre</label><br>
                                    Homme : <input type="radio" name="Genre" value="Homme" {{ old('Genre', $employee->Genre) == 'Homme' ? 'checked' : '' }}>
                                    Femme : <input type="radio" name="Genre" value="Femme" {{ old('Genre', $employee->Genre) == 'Femme' ? 'checked' : '' }}>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="Date_naissance" class="form-label">Date de Naissance</label>
                                    <input type="date" class="form-control" id="Date_naissance" name="Date_naissance" value="{{ old('Date_naissance', $employee->Date_naissance) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Date_embauche" class="form-label">Date d'Embauche</label>
                                    <input type="date" class="form-control" id="Date_embauche" name="Date_embauche" value="{{ old('Date_embauche', $employee->Date_embauche) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Adresse" class="form-label">Adresse</label>
                                    <input type="text" class="form-control" id="Adresse" name="Adresse" value="{{ old('Adresse', $employee->Adresse) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="N_tele" class="form-label">Numéro de Téléphone</label>
                                    <input type="text" class="form-control" id="N_tele" name="N_tele" value="{{ old('N_tele', $employee->N_tele) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Situation_Social" class="form-label">Situation Sociale</label><br>
                                    Marié(e) : <input type="radio" name="Situation_Social" value="Marié(e)" {{ old('Situation_Social', $employee->Situation_Social) == 'Marié(e)' ? 'checked' : '' }}>
                                    Célibataire : <input type="radio" name="Situation_Social" value="Célibataire" {{ old('Situation_Social', $employee->Situation_Social) == 'Célibataire' ? 'checked' : '' }}>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="CIN" class="form-label">CIN</label>
                                    <input type="text" class="form-control" id="CIN" name="CIN" value="{{ old('CIN', $employee->CIN) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="position" class="form-label">Poste</label>
                                    <input type="text" class="form-control" id="position" name="position" value="{{ old('position', $employee->position) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="id_service" class="form-label">Chef</label>
                                <select class="form-control" id="id_chef" name="id_chef">
                                    <option value="null">Aucun(e)</option>
                                    @foreach($managers as $manager)
                                        <option value="{{ $manager->id }}" {{ old('id_chef', $employee->id_chef) == $manager->id ? 'selected' : '' }}>
                                            {{ $manager->name }} {{ $manager->Prenom }} ({{ $manager->position }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_service" class="form-label">Service</label>
                                <select class="form-control" id="id_service" name="id_service" required>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('id_service', $employee->id_service) == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nbr_jours_initiale" class="form-label">Nombre de jours de congés</label>
                                <input type="number" class="form-control" id="nbr_jours_initiale" name="nbr_jours_initiale" value="{{ old('nbr_jours_initiale', $employee->nbr_jours_initiale) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="type_contrat" class="form-label" >Type de contrat</label>
                                <select name="type_contrat" id="type_contrat" class="form-control" >
                                    <option    value="CDI" {{ old('type_contrat', $contrat->type_contrat) == 'CDI' ? 'selected' : '' }}>CDI</option>
                                    <option    value="CDD" {{ old('type_contrat', $contrat->type_contrat) == 'CDD' ? 'selected' : '' }}>CDD</option>
                                </select>
        
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="mode_paiement" class="form-label" >Mode de paiement</label>
                                <select name="mode_paiement" id="mode_paiement" class="form-control" >
                                    <option    value="Banque" {{ old('mode_paiement', $contrat->mode_paiement) == 'Banque' ? 'selected' : '' }}>Banque</option>
                                    <option    value="Espéce" {{ old('mode_paiement', $contrat->mode_paiement) == 'Espéce' ? 'selected' : '' }}>Espéce</option>
                                </select>
        
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
