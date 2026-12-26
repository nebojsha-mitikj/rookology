<?php

namespace App\DTOs;

/**
 * What we use from a Google login.
 */
final readonly class GoogleAccount
{
    public function __construct(
        public string $id,
        public string $email,
        public bool $emailVerified,
    ) {}
}
