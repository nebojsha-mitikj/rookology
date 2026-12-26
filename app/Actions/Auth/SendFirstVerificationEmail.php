<?php

namespace App\Actions\Auth;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;

/**
 * Replaces Laravel's listener (see AppServiceProvider). The account already exists when this email is
 * sent, so a broken mail server is only reported: the person is logged in and can send the email again.
 *
 * Not in app/Listeners, because Laravel would register it a second time and send two emails.
 */
class SendFirstVerificationEmail extends SendEmailVerificationNotification
{
    public function handle(Registered $event): void
    {
        rescue(fn () => parent::handle($event));
    }
}
