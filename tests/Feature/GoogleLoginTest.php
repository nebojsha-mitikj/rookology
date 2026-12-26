<?php

namespace Tests\Feature;

use App\Models\User;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.google.client_id' => 'test-id', 'services.google.client_secret' => 'test-secret']);
    }

    /**
     * Pretend that Google sent this person back to us.
     *
     * @param  array<string, mixed>  $changes
     */
    private function googleReturns(array $changes = []): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-1',
            'email' => 'player@example.com',
            'email_verified' => true,
            ...$changes,
        ]));
    }

    public function test_the_google_button_is_only_offered_when_keys_are_set(): void
    {
        $this->get('/login')->assertSee('"google_login":true', false);

        config(['services.google.client_secret' => null]);

        $this->get('/login')->assertSee('"google_login":false', false);
    }

    public function test_a_visitor_is_sent_to_google_which_is_asked_for_nothing_but_the_email(): void
    {
        $location = $this->get('/auth/google')->assertRedirectContains('https://accounts.google.com/')
            ->headers->get('Location');

        parse_str(parse_url($location, PHP_URL_QUERY), $query);

        $this->assertSame('openid email', $query['scope']);
        $this->assertSame(url('/auth/google/callback'), $query['redirect_uri']);
        $this->assertNotEmpty($query['state']);
    }

    public function test_a_connected_user_is_logged_in_and_stays_logged_in(): void
    {
        $user = User::factory()->withGoogle()->create(['google_id' => 'google-1', 'email' => 'old@example.com']);
        $this->googleReturns();

        $response = $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        // Later the session is gone, and only the "remember" cookie is left.
        $cookieName = auth()->guard('web')->getRecallerName();
        $cookie = $response->getCookie($cookieName);
        $this->app['session']->flush();
        $this->app['auth']->forgetGuards();

        $this->withCookie($cookieName, $cookie->getValue())->get('/')->assertSee('"username":"'.$user->username.'"', false);
    }

    public function test_google_is_connected_to_a_verified_account_with_the_same_email(): void
    {
        $user = User::factory()->create(['email' => 'player@example.com', 'password' => 'A-long-passw0rd']);
        $this->googleReturns(['email' => 'Player@Example.com']);

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-1', $user->fresh()->google_id);
        $this->assertTrue(Hash::check('A-long-passw0rd', $user->fresh()->password));
    }

    public function test_connecting_an_unverified_account_locks_out_whoever_registered_it(): void
    {
        $this->postJson('/register', [
            'username' => 'QuietRook42',
            'email' => 'player@example.com',
            'password' => 'A-long-passw0rd',
            'remember' => true,
        ])->assertCreated();
        $user = User::sole();
        $rememberToken = $user->remember_token;
        $oldSession = $this->app['session']->all();

        $this->app['session']->flush();
        $this->app['auth']->forgetGuards();
        $this->googleReturns();

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertSame('google-1', $user->google_id);
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertNotSame($rememberToken, $user->remember_token);
        $this->assertFalse(Hash::check('A-long-passw0rd', $user->password));

        $this->app['session']->flush();
        $this->app['auth']->forgetGuards();

        $this->withSession($oldSession)->get('/')->assertRedirectContains('/login');
        $this->assertGuest();
    }

    public function test_an_email_that_is_connected_to_another_google_account_is_refused(): void
    {
        $user = User::factory()->withGoogle()->create(['email' => 'player@example.com', 'google_id' => 'google-2']);
        $this->googleReturns();

        $this->get('/auth/google/callback')->assertRedirect('/login?google_error=other-google-account');

        $this->assertGuest();
        $this->assertSame('google-2', $user->fresh()->google_id);
    }

    public function test_google_is_not_connected_to_an_email_that_only_looks_the_same(): void
    {
        $user = User::factory()->create(['email' => 'jose@example.com']);
        $this->googleReturns(['email' => 'josé@example.com']);

        $this->get('/auth/google/callback')->assertRedirect('/register/google');
        $this->assertGuest();
        $this->assertNull($user->fresh()->google_id);

        $this->postJson('/auth/google/register', ['username' => 'QuietRook42'])
            ->assertJsonValidationErrors(['email' => 'The email has already been taken.']);
    }

    /**
     * @param  array<string, bool|null>  $changes
     */
    #[DataProvider('unverifiedGoogleEmails')]
    public function test_an_email_that_google_has_not_verified_is_refused(array $changes): void
    {
        $user = User::factory()->create(['email' => 'player@example.com']);
        $this->googleReturns($changes);

        $this->get('/auth/google/callback')->assertRedirect('/login?google_error=email-not-verified');

        $this->assertGuest();
        $this->assertNull($user->fresh()->google_id);
    }

    /**
     * @return array<string, array{array<string, bool|null>}>
     */
    public static function unverifiedGoogleEmails(): array
    {
        return [
            'not verified' => [['email_verified' => false]],
            'not stated' => [['email_verified' => null]],
        ];
    }

    public function test_a_cancelled_google_login_goes_back_to_the_login_page(): void
    {
        $this->get('/auth/google/callback?error=access_denied')->assertRedirect('/login?google_error=cancelled');
    }

    public function test_an_old_or_repeated_google_answer_goes_back_to_the_login_page(): void
    {
        Socialite::fake('google', fn () => throw new InvalidStateException);

        $this->get('/auth/google/callback')->assertRedirect('/login?google_error=failed');
    }

    public function test_a_failed_connection_to_google_is_reported_and_goes_back_to_the_login_page(): void
    {
        Exceptions::fake();
        Socialite::fake('google', fn () => throw new ConnectException('Offline', new Request('POST', 'token')));

        $this->get('/auth/google/callback')->assertRedirect('/login?google_error=failed');

        Exceptions::assertReported(ConnectException::class);
    }

    public function test_a_new_person_chooses_a_username_before_the_account_is_created(): void
    {
        Notification::fake();
        $this->googleReturns();

        $this->get('/auth/google/callback')->assertRedirect('/register/google');
        $this->assertGuest();
        $this->assertDatabaseEmpty('users');
        $this->get('/register/google')->assertOk()->assertViewIs('app');

        $this->postJson('/auth/google/register', [
            'username' => 'QuietRook42',
            'timezone' => 'Europe/Skopje',
            // Must be ignored: the Google account comes from the session.
            'email' => 'someone-else@example.com',
            'google_id' => 'google-9',
        ])->assertCreated();

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('QuietRook42', $user->username);
        $this->assertSame('player@example.com', $user->email);
        $this->assertSame('google-1', $user->google_id);
        $this->assertSame('Europe/Skopje', $user->timezone);
        $this->assertTrue($user->hasVerifiedEmail());
        Notification::assertNotSentTo($user, VerifyEmail::class);
    }

    public function test_the_username_step_refuses_a_taken_username_and_can_be_tried_again(): void
    {
        User::factory()->create(['username' => 'TakenName']);
        $this->googleReturns();
        $this->get('/auth/google/callback');

        $this->postJson('/auth/google/register', ['username' => 'takenname'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['username' => 'The username has already been taken.']);

        $this->postJson('/auth/google/register', ['username' => 'FreeName'])->assertCreated();
    }

    public function test_the_username_step_refuses_an_email_that_was_registered_in_the_meantime(): void
    {
        $this->googleReturns();
        $this->get('/auth/google/callback');
        User::factory()->create(['email' => 'player@example.com']);

        $this->postJson('/auth/google/register', ['username' => 'QuietRook42'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'The email has already been taken.']);

        $this->assertGuest();
    }

    public function test_the_username_step_cannot_be_opened_without_coming_from_google(): void
    {
        $this->get('/register/google')->assertRedirect('/login');
        $this->postJson('/auth/google/register', ['username' => 'QuietRook42'])->assertForbidden();

        $this->assertDatabaseEmpty('users');
    }

    public function test_the_username_step_ends_when_someone_goes_back_to_log_in(): void
    {
        $this->googleReturns();
        $this->get('/auth/google/callback');

        $this->deleteJson('/auth/google/register')->assertNoContent();

        $this->get('/register/google')->assertRedirect('/login');
        $this->postJson('/auth/google/register', ['username' => 'QuietRook42'])->assertForbidden();
        $this->assertDatabaseEmpty('users');
    }

    public function test_the_username_step_expires_after_ten_minutes(): void
    {
        $this->freezeTime();
        $this->googleReturns();
        $this->get('/auth/google/callback');

        $this->travel(9)->minutes();
        $this->get('/register/google')->assertOk();

        $this->travel(1)->minutes();
        $this->get('/register/google')->assertRedirect('/login');
        $this->postJson('/auth/google/register', ['username' => 'QuietRook42'])
            ->assertForbidden()
            ->assertJsonPath('message', 'Your Google login has expired. Go back to log in and try again.');
        $this->assertDatabaseEmpty('users');
    }

    public function test_the_wanted_page_is_kept_through_a_google_login(): void
    {
        User::factory()->withGoogle()->create(['google_id' => 'google-1']);

        $this->get('/auth/google?redirect='.urlencode('/dashboard?tab=1'));
        $this->googleReturns();

        $this->get('/auth/google/callback')->assertRedirect('/dashboard?tab=1');
    }

    public function test_the_wanted_page_is_kept_when_a_google_login_needs_another_step(): void
    {
        $this->get('/auth/google?redirect=/courses');
        $this->googleReturns();
        $this->get('/auth/google/callback')->assertRedirect('/register/google?redirect=%2Fcourses');

        $this->get('/auth/google?redirect=/courses');
        $this->get('/auth/google/callback?error=access_denied')
            ->assertRedirect('/login?google_error=cancelled&redirect=%2Fcourses');
    }

    #[DataProvider('unsafeRedirects')]
    public function test_a_google_login_never_leads_to_another_site(string $redirect): void
    {
        User::factory()->withGoogle()->create(['google_id' => 'google-1']);

        $this->get('/auth/google?redirect='.urlencode($redirect));
        $this->googleReturns();

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');
    }

    /**
     * @return list<array{string}>
     */
    public static function unsafeRedirects(): array
    {
        return [
            ['https://example.com'],
            ['//example.com'],
            ['/\example.com'],
            ['javascript:alert(1)'],
        ];
    }

    public function test_a_logged_in_user_skips_the_google_login(): void
    {
        $this->actingAs(User::factory()->create())->get('/auth/google')->assertRedirect('/dashboard');
    }
}
