<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
        use HasFactory;

    protected $casts = [
        'type_probleme' => 'array',
    ];

    protected $fillable = [
        'numero_fiche',
        'date',
        'type_probleme',
        'description_probleme',
        'actions_realisees',
        'probleme_resolu',
        'commentaire',
        'autres_intervenants',
        'user_id',
        'demandeur_id',
    ];

    protected static function booted()
    {
    static::creating(function ($intervention) {
        $lastFiche = self::max('numero_fiche');
        $intervention->numero_fiche = $lastFiche ? $lastFiche + 1 : 1;
    });
    }

    public function intervenant()
    {
        return $this->belongsTo(User::class);
    }

    public function demandeur()
    {
        return $this->belongsTo(Demandeur::class);
    }

//     public function getNomCompletAttribute()
//     {
//          return $this->prenom . ' ' . $this->nom;
//     }
 }
