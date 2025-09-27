<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UrlValidation implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // could also check for https or http using preg_match('/^https?:\/\//', $value) != 1
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            $fail('The :attribute is not a valid url');
        }

        // if(
        //     !preg_match(
        //         "/^((http?:\/\/)?([w]{3}[\.])?)?[a-zA-Z0-9\-_]{2,}[\.][a-zA-Z]{2,4}([\.][a-zA-Z]{2,6})?$/",
        //         $value
        //     )
        // )
        // {
        //     $fail("$attribute ". $value ." is not a valid website!");
        // }
    }
}
