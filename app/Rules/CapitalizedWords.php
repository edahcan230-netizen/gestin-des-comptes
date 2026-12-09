<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CapitalizedWords implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || preg_match('/^\p{Lu}[\p{L}\p{M}\'’\-]*(?: +\p{Lu}[\p{L}\p{M}\'’\-]*)*$/u', $value) !== 1) {
            $fail('Chaque mot doit commencer par une majuscule. Les lettres, apostrophes et traits d’union sont acceptés.');
        }
    }
}
