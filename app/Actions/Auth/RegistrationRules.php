<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Rules\Username;
use DateTimeZone;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

/**
 * What registering with a password and registering with Google have in common.
 */
trait RegistrationRules
{
    /**
     * @return array<int, ValidationRule|Unique|string>
     */
    protected function usernameRules(): array
    {
        return ['bail', 'required', new Username, Rule::unique(User::class)];
    }

    /**
     * "rfc" alone accepts addresses without a domain ending, such as "player@example".
     *
     * @return array<int, Unique|string>
     */
    protected function emailRules(): array
    {
        return ['bail', 'required', 'string', 'email:rfc,filter_unicode', 'max:255', Rule::unique(User::class)];
    }

    /**
     * The browser fills in the timezone, so an unknown one must not block registration.
     */
    protected function knownTimezone(mixed $timezone): string
    {
        return in_array($timezone, DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), true) ? $timezone : 'UTC';
    }
}
