<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_log_in_with_their_email_whatever_its_capitals(): void
    {
        $user = User::factory()->create(['email' => 'player@example.com', 'password' => 'A-long-passw0rd']);

        $this->postJson('/login', ['email' => 'Player@Example.com', 'password' => 'A-long-passw0rd'])->assertOk();

        $this->assertAuthenticatedAs($user);
    }

    #[DataProvider('emails')]
    public function test_wrong_login_details_are_refused_with_the_same_message(string $email): void
    {
        User::factory()->create(['email' => 'player@example.com', 'password' => 'A-long-passw0rd']);

        $this->postJson('/login', ['email' => $email, 'password' => 'wrong-password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'Wrong email or password.']);

        $this->assertGuest();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function emails(): array
    {
        return [
            'known email' => ['player@example.com'],
            'unknown email' => ['nobody@example.com'],
        ];
    }

    #[DataProvider('guessedPasswords')]
    public function test_a_google_user_cannot_log_in_with_a_guessed_password(string $password): void
    {
        $user = User::factory()->withGoogle()->create();

        $this->postJson('/login', ['email' => $user->email, 'password' => $password])->assertUnprocessable();

        $this->assertGuest();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function guessedPasswords(): array
    {
        return [
            'empty' => [''],
            'any text' => ['password'],
        ];
    }

    public function test_login_is_blocked_for_a_while_after_five_wrong_passwords(): void
    {
        $user = User::factory()->create(['password' => 'A-long-passw0rd']);

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/login', ['email' => $user->email, 'password' => 'wrong-password'])->assertUnprocessable();
        }

        $this->postJson('/login', ['email' => $user->email, 'password' => 'A-long-passw0rd'])->assertTooManyRequests();
        $this->assertGuest();

        $this->travel(61)->seconds();

        $this->postJson('/login', ['email' => $user->email, 'password' => 'A-long-passw0rd'])->assertOk();
    }

    public function test_a_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/logout')->assertNoContent();

        $this->assertGuest();
    }
}
