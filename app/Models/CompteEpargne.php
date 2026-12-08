<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class CompteEpargne extends Compte
{
    protected static function booted(): void
    {
        static::addGlobalScope('type_epargne', function (Builder $query) {
            $query->where('type', self::TYPE_EPARGNE);
        });

        static::creating(function (self $compte) {
            $compte->type = self::TYPE_EPARGNE;
            $compte->autorise_pret = null;
        });
    }

    public function epargner(float $montant): Operation
    {
        return $this->enregistrerOperation($montant, 'epargne');
    }
}
