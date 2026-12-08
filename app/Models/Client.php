<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Client extends Model
{
    protected $fillable = [
        'numero',
        'nom',
        'prenom',
        'lieu_naissance',
        'date_naissance',
        'date_inscrit',
        'actif',
        'date_desactivation',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'date_inscrit' => 'date',
            'date_desactivation' => 'date',
            'actif' => 'boolean',
        ];
    }

    public function comptes(): BelongsToMany
    {
        return $this->belongsToMany(Compte::class, 'appartenir', 'client_id', 'compte_id')
            ->using(Appartenir::class)
            ->withPivot(['id', 'titulaire_principal'])
            ->withTimestamps();
    }

    public function desactiver(): void
    {
        $this->forceFill([
            'actif' => false,
            'date_desactivation' => now()->toDateString(),
        ])->save();
    }
}
