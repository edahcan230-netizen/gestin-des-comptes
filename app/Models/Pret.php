<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pret extends Model
{
    protected $table = 'prets';

    protected $fillable = ['montant_initial', 'reste_a_rembourser'];

    protected function casts(): array
    {
        return [
            'montant_initial' => 'decimal:2',
            'reste_a_rembourser' => 'decimal:2',
        ];
    }

    public function compte(): BelongsTo
    {
        return $this->belongsTo(Compte::class, 'compte_id');
    }

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class, 'pret_id');
    }
}
