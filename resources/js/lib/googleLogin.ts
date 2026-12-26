/** The same cases as App\Enums\GoogleLoginError. */
type GoogleLoginError =
    'cancelled' | 'failed' | 'email-not-verified' | 'other-google-account';

const messages: Record<GoogleLoginError, string> = {
    cancelled: 'Google login was cancelled.',
    failed: "Google login didn't work. Please try again.",
    'email-not-verified':
        "Google hasn't verified your email address. Verify it with Google, or use your email and a password here.",
    'other-google-account':
        'This email belongs to an account that uses a different Google login. Choose that Google account, or log in with your password.',
};

export function googleLoginMessage(error: unknown): string {
    return typeof error === 'string' && Object.hasOwn(messages, error)
        ? messages[error as GoogleLoginError]
        : '';
}
