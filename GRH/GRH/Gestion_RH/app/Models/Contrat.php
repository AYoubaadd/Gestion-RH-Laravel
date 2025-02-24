<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrat extends Model
{
    protected $fillable = [
        'entreprise_id',
        'employee_id',
        'type_contrat',
        'mode_paiement',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Entreprises::class, 'entreprise_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

