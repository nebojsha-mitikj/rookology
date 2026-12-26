<?php

namespace App\Providers;

use App\Actions\Auth\SendFirstVerificationEmail;
use App\Models\User;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    private const array MAIL_VIEWS = ['html' => 'mail.action', 'text' => 'mail.action-text'];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SendEmailVerificationNotification::class, SendFirstVerificationEmail::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The register and reset forms repeat these rules: resources/js/lib/validation.ts.
        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers());

        VerifyEmail::toMailUsing(fn (User $user, string $url) => (new MailMessage)
            ->view(self::MAIL_VIEWS)
            ->subject('Verify your email')
            ->greeting("Welcome, {$user->username}")
            ->line('Confirm that this is your email address, so that you can always get back into your account.')
            ->action('Verify email', $url)
            ->line("If you didn't create a Rookology account, you can ignore this email."));

        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->view(self::MAIL_VIEWS)
            ->subject('Reset your password')
            ->greeting("Hi {$user->username}")
            ->line('Choose a new password with the button below. The link works for 60 minutes.')
            ->action('Choose a new password', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line("If you didn't ask for this, you can ignore this email. Your password stays the same."));
    }
}
