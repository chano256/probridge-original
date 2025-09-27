<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Name implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $regex = preg_match('/^(?!&)[\w\s\`\-_\.]{1,180}$/', $value);
        if ($regex != 1) {
            $fail('The :attribute must between 1 to 180 characters, hyphen, space, underscore and dot without other special characters.');
        }
    }
}
