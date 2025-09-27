<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Phone implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $regex = preg_match("/^(250|211|254|255|256|0)[0-9 ]{7,14}$/", $value);
        if ($regex != 1) {
            $fail('The :attribute must start with 250, 211, 254, 255 or 256 and have 7 to 14 digits.');
        }
    }
}
