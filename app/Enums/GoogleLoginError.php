<?php

namespace App\Enums;

/**
 * Why a Google login failed. The login page shows a message for each one (lib/googleLogin.ts).
 */
enum GoogleLoginError: string
{
    case Cancelled = 'cancelled';
    case Failed = 'failed';
    case EmailNotVerified = 'email-not-verified';
    case OtherGoogleAccount = 'other-google-account';
}
