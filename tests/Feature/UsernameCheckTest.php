<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UsernameCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_free_username_has_no_error(): void
    {
        $this->getJson('/api/username-check?username=QuietRook42')
            ->assertOk()
            ->assertExactJson(['data' => ['error' => null]]);
    }

    #[DataProvider('refusedUsernames')]
    public function test_a_username_that_registration_would_refuse_has_the_same_error(string $query, string $error): void
    {
        User::factory()->create(['username' => 'TakenName']);

        $this->getJson("/api/username-check?{$query}")
            ->assertOk()
            ->assertExactJson(['data' => ['error' => $error]]);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function refusedUsernames(): array
    {
        return [
            'missing' => ['', 'The username field is required.'],
            'badly formed' => ['username=quiet%20rook', 'Use only letters, numbers, dots, underscores and dashes.'],
            'not text' => ['username[]=rook', 'Use only letters, numbers, dots, underscores and dashes.'],
            'taken' => ['username=TakenName', 'The username has already been taken.'],
            'taken in other capitals' => ['username=takenname', 'The username has already been taken.'],
        ];
    }
}
