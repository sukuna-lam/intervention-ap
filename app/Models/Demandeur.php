<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demandeur extends Model
{
        use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'service',
    ];

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }
}
