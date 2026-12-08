<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Compte extends Model
{
    public const TYPE_COURANT = 'courant';

    public const TYPE_EPARGNE = 'epargne';

    protected $table = 'comptes';

    protected $fillable = [
        'numero_compte',
        'agence_code',
        'type',
        'date_creation',
        'actif',
        'date_cloture',
        'solde',
        'autorise_pret',
        'taux',
    ];

    protected function casts(): array
    {
        return [
            'date_creation' => 'date',
            'date_cloture' => 'date',
            'actif' => 'boolean',
            'autorise_pret' => 'boolean',
            'solde' => 'decimal:2',
            'taux' => 'decimal:2',
        ];
    }

    public function agence(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'agence_code', 'code');
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, 'appartenir', 'compte_id', 'client_id')
            ->using(Appartenir::class)
            ->withPivot(['id', 'titulaire_principal'])
            ->withTimestamps();
    }

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class, 'compte_id');
    }

    public function titulairePrincipal(): BelongsToMany
    {
        return $this->clients()->wherePivot('titulaire_principal', true);
    }

    public function cloturer(): void
    {
        $this->forceFill([
            'actif' => false,
            'date_cloture' => now()->toDateString(),
        ])->save();
    }

    protected function enregistrerOperation(float $montant, string $type): Operation
    {
        if ($montant <= 0) {
            throw ValidationException::withMessages([
                'montant' => 'Le montant doit être supérieur à zéro.',
            ]);
        }

        return DB::transaction(function () use ($montant, $type) {
            $compte = self::query()->lockForUpdate()->findOrFail($this->getKey());

            if (! $compte->actif) {
                throw ValidationException::withMessages([
                    'montant' => 'Une opération ne peut pas être effectuée sur un compte clôturé.',
                ]);
            }

            if (! $compte instanceof static) {
                throw ValidationException::withMessages([
                    'montant' => 'Le type de compte ne permet pas cette opération.',
                ]);
            }

            $this->validerOperation($compte, $type);

            $centimes = (int) round((float) $compte->solde * 100) + (int) round($montant * 100);

            if ($centimes > 999999999999999) {
                throw ValidationException::withMessages([
                    'montant' => 'Le solde dépasserait la capacité maximale du compte.',
                ]);
            }

            $nouveauSolde = number_format(
                $centimes / 100,
                2,
                '.',
                ''
            );
            $compte->forceFill(['solde' => $nouveauSolde])->save();

            return $compte->operations()->create([
                'type' => $type,
                'montant' => number_format($montant, 2, '.', ''),
                'solde_apres' => $nouveauSolde,
            ]);
        });
    }

    protected function validerOperation(self $compte, string $type): void
    {
    }

    public function newFromBuilder($attributes = [], $connection = null): static
    {
        $attributes = (array) $attributes;

        if (static::class === self::class) {
            $subclass = match ($attributes['type'] ?? null) {
                self::TYPE_COURANT => CompteCourant::class,
                self::TYPE_EPARGNE => CompteEpargne::class,
                default => self::class,
            };

            if ($subclass !== self::class) {
                return (new $subclass)->newFromBuilder($attributes, $connection);
            }
        }

        return parent::newFromBuilder($attributes, $connection);
    }

    protected function scopeActifs(Builder $query): Builder
    {
        return $query->where('actif', true);
    }
}
