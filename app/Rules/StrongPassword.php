<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $regex = preg_match("/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*[*.!@#\/$%^&(){}[\]:;<>,.?~_+=|-]).{8,}$/", $value);
        if ($regex != 1) {
            $fail('The :attribute must be atleast 8 characters, include a number, a lower and a upper case letter and a special character');
        }
    }
}
