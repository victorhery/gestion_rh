<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'matricule',
        'departement',
        'poste',
        'telephone',
        'adresse',
        'date_naissance',
        'date_embauche',
    ];

    /**
     * Lien inverse : Un employé appartient à un Utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
