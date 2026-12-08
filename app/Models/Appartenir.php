<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Appartenir extends Pivot
{
    protected $table = 'appartenir';

    public $incrementing = true;

    protected $casts = ['titulaire_principal' => 'boolean'];
}
