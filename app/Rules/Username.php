<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * The format of a username. Whether it is taken is checked separately, by a "unique" rule.
 */
class Username implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $message = match (true) {
            ! is_string($value), preg_match('/^[a-z0-9._-]+$/iD', $value) !== 1 => 'Use only letters, numbers, dots, underscores and dashes.',
            strlen($value) < 3 || strlen($value) > 20 => 'Use between 3 and 20 characters.',
            preg_match('/^[._-]|[._-]$/D', $value) === 1 => 'Start and end with a letter or number.',
            str_contains($value, '..') => 'Use only one dot in a row.',
            preg_match('/[a-z]/i', $value) !== 1 => 'Include at least one letter.',
            default => null,
        };

        if ($message !== null) {
            $fail($message);
        }
    }
}
