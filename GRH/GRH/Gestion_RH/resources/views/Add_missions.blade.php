<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="logo-files\favicon-32x32.png" type="image/png">
    <title>Ajouter Missions</title>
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
                
                <h1 class="my-4">Ajouter Missions</h1>
                
                <form method="POST" action="{{route('missions.store')}}">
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
                            <label for="date_debut" class="form-label">Date Début</label>
                            <input type="date" class="form-control" id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="date_fin" class="form-label">Date Fin</label>
                            <input type="date" class="form-control" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description de la mission</label>
                            <textarea class="form-control" id="description" name="description" required cols="30" rows="10">{{ old('description') }}</textarea>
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
