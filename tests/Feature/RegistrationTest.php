<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function registrationData(array $changes = []): array
    {
        return [
            'username' => 'QuietRook42',
            'email' => 'player@example.com',
            'password' => 'A-long-passw0rd',
            'timezone' => 'Europe/Skopje',
            ...$changes,
        ];
    }

    public function test_a_visitor_can_register_and_is_logged_in(): void
    {
        $this->postJson('/register', $this->registrationData(['email' => 'Player@Example.com']))->assertCreated();

        $user = User::sole();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('QuietRook42', $user->username);
        $this->assertSame('player@example.com', $user->email);
        $this->assertSame('Europe/Skopje', $user->timezone);
        $this->assertTrue(Str::isUuid($user->uuid));
        $this->assertNotSame('A-long-passw0rd', $user->password);
    }

    public function test_registration_ignores_fields_a_visitor_must_not_set(): void
    {
        $this->postJson('/register', $this->registrationData([
            'google_id' => '123',
            'email_verified_at' => '2026-01-01',
        ]))->assertCreated();

        $user = User::sole();
        $this->assertNull($user->google_id);
        $this->assertNull($user->email_verified_at);
    }

    /**
     * @param  array<string, string>  $changes
     */
    #[DataProvider('invalidRegistrationData')]
    public function test_invalid_registration_data_is_refused(array $changes, string $field, string $message): void
    {
        User::factory()->create(['username' => 'TakenName', 'email' => 'taken@example.com']);

        $this->postJson('/register', $this->registrationData($changes))
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$field => $message]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidRegistrationData(): array
    {
        return [
            'no username' => [['username' => ''], 'username', 'The username field is required.'],
            'badly formed username' => [['username' => 'quiet rook'], 'username', 'Use only letters, numbers, dots, underscores and dashes.'],
            'taken username' => [['username' => 'TakenName'], 'username', 'The username has already been taken.'],
            'taken username in other capitals' => [['username' => 'takenname'], 'username', 'The username has already been taken.'],
            'no email' => [['email' => ''], 'email', 'The email field is required.'],
            'badly formed email' => [['email' => 'player'], 'email', 'The email field must be a valid email address.'],
            'email without a domain ending' => [['email' => 'player@example'], 'email', 'The email field must be a valid email address.'],
            'taken email' => [['email' => 'taken@example.com'], 'email', 'The email has already been taken.'],
            'taken email in other capitals' => [['email' => 'Taken@Example.com'], 'email', 'The email has already been taken.'],
            'no password' => [['password' => ''], 'password', 'The password field is required.'],
            'short password' => [['password' => 'seven77'], 'password', 'The password field must be at least 8 characters.'],
            'password without an uppercase letter' => [['password' => 'passw0rd'], 'password', 'The password field must contain at least one uppercase and one lowercase letter.'],
            'password without a lowercase letter' => [['password' => 'PASSW0RD'], 'password', 'The password field must contain at least one uppercase and one lowercase letter.'],
            'password without a number' => [['password' => 'Password'], 'password', 'The password field must contain at least one number.'],
        ];
    }

    #[DataProvider('unknownTimezones')]
    public function test_an_unknown_timezone_becomes_utc(mixed $timezone): void
    {
        $this->postJson('/register', $this->registrationData(['timezone' => $timezone]))->assertCreated();

        $this->assertSame('UTC', User::sole()->timezone);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function unknownTimezones(): array
    {
        return [
            'missing' => [null],
            'unknown' => ['Mars/Olympus'],
            'not text' => [['Europe/Skopje']],
        ];
    }
}
