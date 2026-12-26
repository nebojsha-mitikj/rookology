<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_choose_a_new_password_with_the_link_from_the_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['password' => 'the-old-password']);

        $this->postJson('/forgot-password', ['email' => $user->email])->assertOk();

        $token = Notification::sent($user, ResetPassword::class)->sole()->token;
        $this->postJson('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'The-new-passw0rd',
        ])->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('The-new-passw0rd', $user->password));
        $this->assertTrue($user->hasVerifiedEmail());
    }

    public function test_the_email_shows_the_username_and_links_to_the_reset_page(): void
    {
        $user = User::factory()->create(['email' => 'player+chess@example.com']);

        $mail = (new ResetPassword('some-token'))->toMail($user);

        $this->assertStringContainsString($user->username, $mail->greeting);
        $this->assertSame(url('/reset-password/some-token?email=player%2Bchess%40example.com'), $mail->actionUrl);
    }

    public function test_the_plain_text_email_has_a_working_link(): void
    {
        $user = User::factory()->create(['email' => 'player+chess@example.com']);
        $mail = (new ResetPassword('some-token'))->toMail($user);

        $this->assertStringContainsString($mail->actionUrl, view($mail->view['text'], $mail->data())->render());
        $this->assertStringContainsString($user->username, view($mail->view['text'], $mail->data())->render());
    }

    public function test_an_unknown_email_is_refused(): void
    {
        Notification::fake();

        $this->postJson('/forgot-password', ['email' => 'nobody@example.com'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => "We can't find a user with that email address."]);

        Notification::assertNothingSent();
    }

    /**
     * @param  'wrong'|'expired'|'used'  $problem
     */
    #[DataProvider('refusedLinks')]
    public function test_a_link_that_is_wrong_expired_or_used_is_refused(string $problem): void
    {
        $user = User::factory()->create(['password' => 'the-old-password']);
        $token = Password::createToken($user);

        match ($problem) {
            'wrong' => $token = 'wrong-token',
            'expired' => $this->travel(61)->minutes(),
            'used' => Password::deleteToken($user),
        };

        $this->postJson('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'The-new-passw0rd',
        ])->assertUnprocessable()->assertJsonValidationErrors([
            'email' => 'This link has expired or was already used. Get a new one below.',
        ]);

        $this->assertTrue(Hash::check('the-old-password', $user->fresh()->password));
    }

    /**
     * @return list<array{'wrong'|'expired'|'used'}>
     */
    public static function refusedLinks(): array
    {
        return [
            ['wrong'],
            ['expired'],
            ['used'],
        ];
    }

    public function test_a_short_new_password_is_refused_and_the_link_keeps_working(): void
    {
        $user = User::factory()->create();
        $data = ['email' => $user->email, 'token' => Password::createToken($user)];

        $this->postJson('/reset-password', [...$data, 'password' => 'seven77'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['password' => 'The password field must be at least 8 characters.']);

        $this->postJson('/reset-password', [...$data, 'password' => 'The-new-passw0rd'])->assertOk();
    }

    public function test_a_reset_ends_sessions_that_used_the_old_password(): void
    {
        $user = User::factory()->create(['password' => 'the-old-password']);
        $this->postJson('/login', ['email' => $user->email, 'password' => 'the-old-password'])->assertOk();
        $oldSession = $this->app['session']->all();

        $this->app['session']->flush();
        $this->app['auth']->forgetGuards();
        $this->postJson('/reset-password', [
            'email' => $user->email,
            'token' => Password::createToken($user),
            'password' => 'The-new-passw0rd',
        ])->assertOk();

        $this->app['auth']->forgetGuards();
        $this->withSession($oldSession)->getJson('/api/user', ['Origin' => config('app.url')])->assertUnauthorized();
        $this->app['auth']->forgetGuards();
        $this->withSession($oldSession)->get('/')->assertRedirectContains('/login');
    }
}
