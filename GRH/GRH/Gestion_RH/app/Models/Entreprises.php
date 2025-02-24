<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Entreprises extends Authenticatable
{
    use Notifiable;

    /**
     * Les attributs qui peuvent être affectés en masse.
     *
     * @var array
     */
    protected $fillable = [
        'libelle',
        'N_tele',
        'Raison_Social',
        'Siege',
        'Fix',
        'Id_Fiscale',
        'Register_commerce',
        'password',
    ];

    /**
     * Les attributs qui doivent être cachés pour les tableaux d'array et JSON.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs qui devraient être traités comme des dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    public function contrats()
    {
        return $this->hasMany(Contrat::class, 'entreprise_id');
    }
}
