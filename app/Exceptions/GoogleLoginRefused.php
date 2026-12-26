<?php

namespace App\Exceptions;

use App\Enums\GoogleLoginError;
use Exception;

class GoogleLoginRefused extends Exception
{
    public function __construct(public readonly GoogleLoginError $error)
    {
        parent::__construct("Google login refused: {$error->value}.");
    }
}
