<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

test('pages are served by the Vue app', function (string $path) {
    $this->get($path)->assertOk()->assertViewIs('app');
})->with(['/', '/login', '/register', '/reset-password/some-token', '/some/page', '/apiary', '/profile/john.doe']);

test('an unknown API address returns a JSON 404', function () {
    $this->get('/api/missing')->assertNotFound()->assertHeader('Content-Type', 'application/json');
});

test('a missing file returns a 404 instead of the page', function (string $path) {
    $this->get($path)->assertNotFound();
})->with(['/build/assets/missing', '/images/missing.png', '/sounds/missing.mp3', '/sanctum/missing']);

test('a guest cannot read the current user', function () {
    $this->getJson('/api/user')->assertUnauthorized();
});

test('the API accepts the login session', function () {
    $user = User::factory()->create(['password' => 'a-long-password']);
    $origin = ['Origin' => config('app.url')];

    $sessionCookie = $this->postJson('/login', ['email' => $user->email, 'password' => 'a-long-password'], $origin)
        ->assertOk()
        ->getCookie(config('session.cookie'));

    // Forget the login held in memory, so that only the cookie can restore it.
    $this->app['auth']->forgetGuards();
    $this->app['session']->flush();

    $this->getJson('/api/user', $origin)->assertUnauthorized();
    $this->app['auth']->forgetGuards();

    $this->withCredentials()->withCookie($sessionCookie->getName(), $sessionCookie->getValue());

    $this->getJson('/api/user', $origin)->assertOk()->assertJsonPath('id', $user->id);
});

test('the password reset email links to the reset page', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->postJson('/forgot-password', ['email' => $user->email])->assertOk();

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        return str_contains($notification->toMail($user)->actionUrl, '/reset-password/'.$notification->token);
    });
});
