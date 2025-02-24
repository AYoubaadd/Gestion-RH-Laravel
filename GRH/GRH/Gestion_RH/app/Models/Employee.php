<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Employee extends Authenticatable
{
    use Notifiable;

     /**
     * Les attributs qui peuvent être affectés en masse.
     *
     * @var array
     */

    protected $fillable = [
        'Matricul', 'name', 'Prenom', 'Genre', 'Date_naissance', 'Date_embauche', 'Adresse', 'N_tele', 'Situation_Social', 'CIN', 'position', 'id_chef', 'id_service', 'password', 'remember_token'
    ];

    /**
     * Les attributs qui doivent être cachés pour les tableaux d'array et JSON.
     *
     * @var array
     */
    protected $hidden = ['password', 'remember_token'];

    
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'id_chef');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }
    public function contrats()
    {
        return $this->hasMany(Contrat::class, 'employee_id');
    }
}
