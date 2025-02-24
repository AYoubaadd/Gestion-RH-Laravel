<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EnfantController;
use App\Http\Controllers\EmployeSide\EmployeLoginController;
use App\Http\Controllers\EmployeSide\DemandeController;
use App\Http\Controllers\EmployeSide\MissionController;



Route::get('/register', 'RegisterController@showRegistrationForm')->name('register');
Route::post('/register', 'RegisterController@register')->name('register.submit');




Route::get('/login', 'AuthController@showLoginForm')->name('login');
Route::post('/login', 'AuthController@login')->name('auth');




Route::get('/home', 'homeController@index')->name('home')->middleware('auth');





Route::get('/services', 'ServicesController@index')->name('services.index')->middleware('auth');
Route::get('/services/create', 'ServicesController@create')->name('services.create')->middleware('auth');
Route::post('/services/store', 'ServicesController@store')->name('services.store')->middleware('auth');




Route::get('/employees', 'EmployeeController@index')->name('employees.index')->middleware('auth');
Route::get('/employees/create', 'EmployeeController@create')->name('employees.create')->middleware('auth');
Route::post('/employees/create', 'EmployeeController@store')->name('employees.store')->middleware('auth');
Route::get('/employees/{id}/edit', 'EmployeeController@edit')->name('employees.edit')->middleware('auth');
Route::put('/employees/{id}', 'EmployeeController@update')->name('employees.update')->middleware('auth');
Route::get('/employees/{id}','EmployeeController@affiche')->name('employees.profile')->middleware('auth');




Route::get('/employees/{id}/enfant/create',  'EnfantsController@create')->name('Enfant')->middleware('auth');
Route::post('/employees/{id}/enfant/create',  'EnfantsController@store')->name('Enfant.store')->middleware('auth');





Route::get('/demandes', 'demandesController@index')->name('demandes.index')->middleware('auth');
Route::put('/demandes/{id}', 'demandesController@update')->name('demandes.update')->middleware('auth');




Route::get('/missions', 'MissionsController@index')->name('missions.index')->middleware('auth');
Route::get('/missions/create', 'MissionsController@create')->name('missions.create')->middleware('auth');
Route::post('/missions/store', 'MissionsController@store')->name('missions.store')->middleware('auth');





Route::get('/prime', 'PrimeController@index')->name('prime.index')->middleware('auth');
Route::get('/prime/create', 'PrimeController@create')->name('primes.create')->middleware('auth');
Route::post('/prime/store', 'PrimeController@store')->name('primes.store')->middleware('auth');






Route::get('/leave', 'LeaveController@index')->name('Leave')->middleware('auth');
Route::put('/leave/{id}/{employee_id}', 'LeaveController@update')->name('Leave.update')->middleware('auth');
Route::get('/ex_employees', 'LeaveController@ex_employees')->name('Ex_employees')->middleware('auth');





Route::get('/conges','CongesController@index')->name('conges')->middleware('auth');
Route::put('/conges/{id}', 'CongesController@edite')->name('conges.edite')->middleware('auth');




Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');




Route::get('/EntrepriseProfile', 'EntrepriseProfileController@index')->name('EntrepriseProfile')->middleware('auth');
//route pour la modification de password
Route::put('/EntrepriseProfile/{id}', 'EntrepriseProfileController@update')->name('Update_password')->middleware('auth');




Route::post('/logout', 'AuthController@logout')->name('logout')->middleware('auth');







///////////////////////////////////////////////////
///////////////////////////////////////////////////

Route::get('/', 'IndexController@index')->name('index');



Route::get('/employeside/login', [App\Http\Controllers\EmployeSide\EmployeLoginController::class, 'employeshowLoginForm'])->name('Employe.employeshowLoginForm');
Route::post('/employeside/login', [App\Http\Controllers\EmployeSide\EmployeLoginController::class, 'login'])->name('Employe.login');




Route::get('/employeside/Home' ,'IndexController@AfficherHome' )->name('Home')->middleware('auth:employees');




Route::get('/employeside/demande' ,[App\Http\Controllers\EmployeSide\DemandeController::class, 'index'])->name('demande.index')->middleware('auth:employees');
Route::get('/employeside/demande/Create' ,[App\Http\Controllers\EmployeSide\DemandeController::class, 'Create'])->name('demande.Create')->middleware('auth:employees');
Route::post('/employeside/demande/store' ,[App\Http\Controllers\EmployeSide\DemandeController::class, 'store'])->name('demande.store')->middleware('auth:employees');





Route::get('/employeside/Mission' ,[App\Http\Controllers\EmployeSide\MissionController::class, 'index'])->name('Mission.index')->middleware('auth:employees');
Route::put('/employeside/Mission/{id}' ,[App\Http\Controllers\EmployeSide\MissionController::class, 'update'])->name('Mission.update')->middleware('auth:employees');





Route::get('/employeside/Prime' ,[App\Http\Controllers\EmployeSide\PrimeController::class, 'index'])->name('Prime.index')->middleware('auth:employees');





Route::get('/employeside/Leave', [App\Http\Controllers\EmployeSide\LeaveController::class, 'index'])->name('Leave.index')->middleware('auth:employees');
Route::get('/employeside/DemanderDemission', [App\Http\Controllers\EmployeSide\LeaveController::class, 'Create'])->name('Leave.DemanderDemission')->middleware('auth:employees');
Route::post('/employeside/DemanderDemission', [App\Http\Controllers\EmployeSide\LeaveController::class, 'store'])->name('Leave.store')->middleware('auth:employees');




Route::get('/employeside/Profile' , [App\Http\Controllers\EmployeSide\ProfileController::class, 'index'])->name('Profile.index')->middleware('auth:employees');





Route::get('/employeside/Enfants' , [App\Http\Controllers\EmployeSide\EnfantsController::class, 'index'])->name('Enfants.index')->middleware('auth:employees');





Route::get('/employeside/Fiche' , [App\Http\Controllers\EmployeSide\FicheController::class, 'index'])->name('Fiche.index')->middleware('auth:employees');





Route::get('/employeside/Changer_mots_passe' , [App\Http\Controllers\EmployeSide\Changer_mots_passeController::class, 'index'])->name('Changer_mots_passe.index')->middleware('auth:employees');
Route::put('/employeside/Changer_mots_passe' , [App\Http\Controllers\EmployeSide\Changer_mots_passeController::class, 'update'])->name('Changer_mots_passe.update')->middleware('auth:employees');





Route::get('/employeside/congee' , [App\Http\Controllers\EmployeSide\CongeeController::class, 'index'])->name('congee.index')->middleware('auth:employees');
Route::get('/employeside/addcongee' , [App\Http\Controllers\EmployeSide\CongeeController::class, 'creat'])->name('congee.creat')->middleware('auth:employees');
Route::post('/employeside/addcongee' , [App\Http\Controllers\EmployeSide\CongeeController::class, 'store'])->name('congee.store')->middleware('auth:employees');





Route::get('/employeside/télécharger_fichedepaie', [App\Http\Controllers\EmployeSide\FicheDePaieController::class, 'downloadPayslip'])->name('download.fiche_paie')->middleware('auth:employees');





Route::post('/employeside/logout', [App\Http\Controllers\EmployeSide\EmployeLoginController::class, 'logout'])->name('Employe.logout')->middleware('auth:employees');
