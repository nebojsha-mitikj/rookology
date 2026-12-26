<?php

namespace App\Actions\Auth;

use App\DTOs\GoogleAccount;
use App\Enums\GoogleLoginError;
use App\Exceptions\GoogleLoginRefused;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LogInWithGoogle
{
    /**
     * Find the user for a Google account, connecting it to an account with the same email.
     *
     * @return User|null Null when the person is new and still has to choose a username.
     *
     * @throws GoogleLoginRefused
     */
    public function handle(GoogleAccount $account): ?User
    {
        return DB::transaction(function () use ($account): ?User {
            $connected = User::query()->where('google_id', $account->id)->first();

            if ($connected !== null) {
                return $connected;
            }

            if (! $account->emailVerified) {
                throw new GoogleLoginRefused(GoogleLoginError::EmailNotVerified);
            }

            $user = User::query()->where('email', $account->email)->lockForUpdate()->first();

            // MySQL also finds "jose@" when asked for "josé@", which can be somebody else's address.
            if ($user === null || Str::lower($user->email) !== $account->email) {
                return null;
            }

            if ($user->google_id !== null) {
                throw new GoogleLoginRefused(GoogleLoginError::OtherGoogleAccount);
            }

            return $this->connect($user, $account);
        });
    }

    /**
     * Until an email is verified, anyone could have registered it. The owner has now proved who they are,
     * so whoever chose the old password loses it, and every session that used it ends.
     */
    private function connect(User $user, GoogleAccount $account): User
    {
        $user->google_id = $account->id;

        if (! $user->hasVerifiedEmail()) {
            $user->password = Str::password();
            $user->setRememberToken(Str::random(60));
            $user->email_verified_at = $user->freshTimestamp();
        }

        $user->save();

        return $user;
    }
}
