<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Ajouter Primes</title>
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
                
                <h1 class="my-4">Ajouter Primes</h1>
                
                <form method="POST" action="{{ route('primes.store')}}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="employee_id" class="form-label">Employé</label>
                            <select class="form-control" id="employee_id" name="employee_id" required>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->Prenom }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="type_prime" class="form-label">Type prime</label>
                            <select class="form-control" name="type_prime" id="type_prime"  required>
                                <option value="Prime de rendement">Prime de Rendement</option>
                                <option value="Prime de transport">Prime de Transport</option>
                                <option value="Prime de panier">Prime de Panier</option>
                                <option value="Prime de risque">Prime de Risque</option>
                                <option value="Prime de fin d'année">Prime de fin d'année </option>
                                <option value="Prime de départ à la retraite">Prime de départ à la retraite</option>
                                <option value="Prime de vacances">Prime de vacances</option>
                                <option value="Prime de travail de nuit ou de week-end">Prime de travail de nuit ou de week-end</option>
                                <option value="Prime d'assiduité">Prime d'assiduité </option>
                                <option value="Prime d'installation">Prime d'installation</option>
                                <option value="Prime de fidélité">Prime de fidélité </option>
                                <option value="Prime de rendement collectif">Prime de rendement collectif </option>
                                <option value="Prime de rétention">Prime de rétention</option>
                                <option value="Prime d'astreinte">Prime d'astreinte</option>
                                <option value="Prime de mariage">Prime de mariage</option>
                                <option value="Prime de naissance">Prime de naissance </option>
                                <option value="Prime de projet">Prime de projet</option>
                                <option value="Prime d'encadrement">Prime d'encadrement</option>
                                <option value="Prime de bonne conduite">Prime de bonne conduite</option>
                                <option value="Prime d'expatriation">Prime d'expatriation</option>
                                <option value="Prime de suggestion">Prime de suggestion</option>
                                
                            </select>
                            
                        </div>
                    
                        
                        <div class="col-md-12 mb-3">
                            <label for="montant" class="form-label">Montant</label>
                            <input type="number" min="0" name="montant" id="montant" class="form-control" value="{{ old('montant') }}" required>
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
