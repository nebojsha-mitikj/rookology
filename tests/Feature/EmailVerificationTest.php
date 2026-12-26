<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function verificationLink(User $user): string
    {
        return (new VerifyEmail)->toMail($user)->actionUrl;
    }

    /**
     * Nothing listens on this port, so the connection is refused.
     */
    private function breakMailServer(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.port' => 1,
        ]);
    }

    public function test_registering_sends_a_verification_email(): void
    {
        Notification::fake();

        $this->postJson('/register', [
            'username' => 'QuietRook42',
            'email' => 'player@example.com',
            'password' => 'A-long-passw0rd',
        ])->assertCreated();

        Notification::assertSentToTimes(User::sole(), VerifyEmail::class, 1);
    }

    public function test_registering_works_while_the_mail_server_is_down(): void
    {
        Exceptions::fake();
        $this->breakMailServer();

        $this->postJson('/register', [
            'username' => 'QuietRook42',
            'email' => 'player@example.com',
            'password' => 'A-long-passw0rd',
        ])->assertCreated();

        $this->assertAuthenticatedAs(User::sole());
        Exceptions::assertReported(TransportException::class);
    }

    public function test_sending_the_email_again_says_so_when_the_mail_server_is_down(): void
    {
        $this->breakMailServer();

        $this->actingAs(User::factory()->unverified()->create())
            ->postJson('/email/verification-notification')
            ->assertServerError();
    }

    public function test_the_link_verifies_the_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get($this->verificationLink($user))->assertRedirect('/dashboard?verified=1');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_an_expired_link_goes_back_to_the_dashboard(): void
    {
        $user = User::factory()->unverified()->create();
        $link = $this->verificationLink($user);
        $this->travel(61)->minutes();

        $this->actingAs($user)->get($link)->assertRedirect('/dashboard?verified=0');

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_a_link_for_another_account_verifies_nobody(): void
    {
        [$user, $other] = User::factory()->unverified()->count(2)->create();

        $this->actingAs($user)->get($this->verificationLink($other))->assertRedirect('/dashboard?verified=0');

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->assertFalse($other->fresh()->hasVerifiedEmail());
    }

    public function test_a_guest_logs_in_first_and_keeps_the_link(): void
    {
        $user = User::factory()->unverified()->create();
        $link = $this->verificationLink($user);

        $this->get($link)->assertRedirect(route('login', ['redirect' => str_replace(url('/'), '', $link)]));

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_a_user_can_ask_for_another_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->postJson('/email/verification-notification')->assertAccepted();

        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
    }

    public function test_a_verified_user_gets_no_other_email(): void
    {
        Notification::fake();

        $this->actingAs(User::factory()->create())->postJson('/email/verification-notification')->assertNoContent();

        Notification::assertNothingSent();
    }

    public function test_an_unverified_user_can_use_the_app(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->getJson('/api/user')->assertOk()->assertJsonPath('data.email_verified', false);
    }
}
