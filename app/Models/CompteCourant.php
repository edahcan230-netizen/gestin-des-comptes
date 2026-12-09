<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class CompteCourant extends Compte
{
    protected static function booted(): void
    {
        static::addGlobalScope('type_courant', function (Builder $query) {
            $query->where('type', self::TYPE_COURANT);
        });

        static::creating(function (self $compte) {
            $compte->type = self::TYPE_COURANT;
            $compte->taux = null;
        });
    }

    public function preter(float $montant): Operation
    {
        return $this->enregistrerOperation($montant, 'pret');
    }

    public function rembourser(int $pretId, float $montant): Operation
    {
        return $this->enregistrerOperation($montant, 'remboursement', $pretId);
    }

    protected function validerOperation(Compte $compte, string $type): void
    {
        if ($type === 'pret' && ! $compte->autorise_pret) {
            throw ValidationException::withMessages([
                'montant' => 'Les prêts ne sont pas autorisés sur ce compte courant.',
            ]);
        }
    }
}
