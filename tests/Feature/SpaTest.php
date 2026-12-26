<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SpaTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('pages')]
    public function test_pages_are_served_by_the_vue_app(string $path): void
    {
        $this->get($path)->assertOk()->assertViewIs('app');
    }

    /**
     * @return list<array{string}>
     */
    public static function pages(): array
    {
        return [
            ['/'],
            ['/login'],
            ['/register'],
            ['/reset-password/some-token'],
            ['/some/page'],
            ['/apiary'],
            ['/profile/john.doe'],
        ];
    }

    public function test_the_page_tells_the_vue_app_who_is_logged_in(): void
    {
        $user = User::factory()->create();

        $this->get('/')->assertSee('"user":null', false);
        $this->actingAs($user)->get('/')->assertSee('"username":"'.$user->username.'"', false);
    }

    public function test_user_data_in_the_page_cannot_break_the_html(): void
    {
        $user = User::factory()->create(['username' => '<!--<script>']);

        $this->actingAs($user)->get('/')
            ->assertSee('"username":"\u003C!--\u003Cscript\u003E"', false)
            ->assertDontSee('<!--<script>', false);
    }

    public function test_an_unknown_api_address_returns_a_json_404(): void
    {
        $this->get('/api/missing')->assertNotFound()->assertHeader('Content-Type', 'application/json');
    }

    #[DataProvider('missingFiles')]
    public function test_a_missing_file_returns_a_404_instead_of_the_page(string $path): void
    {
        $this->get($path)->assertNotFound();
    }

    /**
     * @return list<array{string}>
     */
    public static function missingFiles(): array
    {
        return [
            ['/build/assets/missing'],
            ['/images/missing.png'],
            ['/sounds/missing.mp3'],
            ['/sanctum/missing'],
        ];
    }

    public function test_a_guest_cannot_read_the_current_user(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_the_current_user_contains_no_internal_ids_or_secrets(): void
    {
        $user = User::factory()->withGoogle()->unverified()->create();

        $this->actingAs($user)->getJson('/api/user')->assertOk()->assertExactJson(['data' => [
            'uuid' => $user->uuid,
            'username' => $user->username,
            'email' => $user->email,
            'email_verified' => false,
            'timezone' => 'UTC',
        ]]);
    }

    public function test_the_api_accepts_the_login_session(): void
    {
        $user = User::factory()->create(['password' => 'A-long-passw0rd']);
        $origin = ['Origin' => config('app.url')];

        $sessionCookie = $this->postJson('/login', ['email' => $user->email, 'password' => 'A-long-passw0rd'], $origin)
            ->assertOk()
            ->getCookie(config('session.cookie'));

        // Forget the login held in memory, so that only the cookie can restore it.
        $this->app['auth']->forgetGuards();
        $this->app['session']->flush();

        $this->getJson('/api/user', $origin)->assertUnauthorized();
        $this->app['auth']->forgetGuards();

        $this->withCredentials()->withCookie($sessionCookie->getName(), $sessionCookie->getValue());

        $this->getJson('/api/user', $origin)->assertOk()->assertJsonPath('data.uuid', $user->uuid);
    }

    public function test_the_password_reset_email_links_to_the_reset_page(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->postJson('/forgot-password', ['email' => $user->email])->assertOk();

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            return str_contains($notification->toMail($user)->actionUrl, '/reset-password/'.$notification->token);
        });
    }
}
