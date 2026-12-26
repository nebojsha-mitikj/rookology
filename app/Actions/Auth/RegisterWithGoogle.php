<?php

namespace App\Actions\Auth;

use App\DTOs\GoogleAccount;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;

class RegisterWithGoogle
{
    use RegistrationRules;

    public function handle(GoogleAccount $account, string $username, mixed $timezone): User
    {
        $user = new User([
            'username' => $username,
            'email' => $account->email,
            // Nobody knows this password. Without one, Laravel can't keep the user logged in.
            'password' => Str::password(),
            'timezone' => $this->knownTimezone($timezone),
        ]);

        $user->google_id = $account->id;
        $user->email_verified_at = $user->freshTimestamp();
        $user->save();

        event(new Registered($user));

        return $user;
    }
}
