<?php

namespace App\Actions\Auth;

use App\DTOs\GoogleAccount;
use Illuminate\Contracts\Session\Session;

/**
 * Keeps a new person's Google account in the session while they choose a username.
 */
class PendingGoogleRegistration
{
    private const string SESSION_KEY = 'google.registration';

    /**
     * Short, because the next person on a shared computer could finish the registration.
     */
    private const int MINUTES_TO_FINISH = 10;

    public function __construct(private readonly Session $session) {}

    public function remember(GoogleAccount $account): void
    {
        $this->session->put(self::SESSION_KEY, [
            'account' => (array) $account,
            'expires_at' => now()->addMinutes(self::MINUTES_TO_FINISH)->getTimestamp(),
        ]);
    }

    /**
     * Null when nobody is choosing a username, or when it took too long.
     */
    public function account(): ?GoogleAccount
    {
        $pending = $this->session->get(self::SESSION_KEY);

        if ($pending === null || $pending['expires_at'] <= now()->getTimestamp()) {
            return null;
        }

        return new GoogleAccount(...$pending['account']);
    }

    public function forget(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }
}
