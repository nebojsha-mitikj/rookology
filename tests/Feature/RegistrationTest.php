<?php

use App\Models\User;

test('a visitor can register', function () {
    $this->postJson('/register', [
        'name' => 'Test Player',
        'email' => 'player@example.com',
        'password' => 'a-long-password',
        'password_confirmation' => 'a-long-password',
    ])->assertCreated();

    $this->assertAuthenticatedAs(User::where('email', 'player@example.com')->sole());
});

test('an email address can only be registered once', function () {
    $user = User::factory()->create();

    $this->postJson('/register', [
        'name' => 'Test Player',
        'email' => $user->email,
        'password' => 'a-long-password',
        'password_confirmation' => 'a-long-password',
    ])->assertUnprocessable()->assertJsonValidationErrorFor('email');

    $this->assertGuest();
    $this->assertDatabaseCount('users', 1);
});
