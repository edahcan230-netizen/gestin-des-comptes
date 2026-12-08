<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agence extends Model
{
    protected $primaryKey = 'code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['code', 'designation'];

    protected function casts(): array
    {
        return ['date_cloture' => 'date'];
    }

    public function comptes(): HasMany
    {
        return $this->hasMany(Compte::class, 'agence_code', 'code');
    }

    public function estCloturee(): bool
    {
        return $this->date_cloture !== null;
    }
}
