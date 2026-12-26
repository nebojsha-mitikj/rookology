<?php

namespace App\Http\Controllers;

use App\Actions\Auth\LogInWithGoogle;
use App\Actions\Auth\PendingGoogleRegistration;
use App\Actions\Auth\RegisterWithGoogle;
use App\DTOs\GoogleAccount;
use App\Enums\GoogleLoginError;
use App\Exceptions\GoogleLoginRefused;
use App\Http\Requests\GoogleRegistrationRequest;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GoogleAuthController extends Controller
{
    private const string REDIRECT_KEY = 'google.redirect';

    public function redirect(Request $request): SymfonyRedirectResponse
    {
        $request->session()->put(self::REDIRECT_KEY, $this->safePath($request->query('redirect')));

        /** @var GoogleProvider $google */
        $google = Socialite::driver('google');

        // Only what we need: no name or photo. People with several Google accounts can choose one.
        $google->setScopes(['openid', 'email'])->with(['prompt' => 'select_account']);

        return Socialite::driver('google')->redirect();
    }

    public function callback(
        Request $request,
        LogInWithGoogle $logInWithGoogle,
        PendingGoogleRegistration $pendingRegistration,
    ): RedirectResponse {
        $redirect = $request->session()->pull(self::REDIRECT_KEY);

        try {
            $account = $this->googleAccount($request);
            $user = $logInWithGoogle->handle($account);
        } catch (GoogleLoginRefused $refused) {
            return redirect()->route('login', array_filter([
                'google_error' => $refused->error->value,
                'redirect' => $redirect,
            ]));
        }

        if ($user === null) {
            $pendingRegistration->remember($account);

            return redirect()->route('register.google', array_filter(['redirect' => $redirect]));
        }

        Auth::login($user, remember: true);

        return redirect($redirect ?? '/dashboard');
    }

    public function chooseUsername(PendingGoogleRegistration $pendingRegistration): View|RedirectResponse
    {
        return $pendingRegistration->account() !== null
            ? view('app')
            : redirect()->route('login');
    }

    public function register(
        GoogleRegistrationRequest $request,
        RegisterWithGoogle $registerWithGoogle,
        PendingGoogleRegistration $pendingRegistration,
    ): Response {
        $user = $registerWithGoogle->handle(
            $request->googleAccount(),
            $request->validated('username'),
            $request->input('timezone'),
        );

        $pendingRegistration->forget();
        Auth::login($user, remember: true);

        return response()->noContent(Response::HTTP_CREATED);
    }

    public function cancelRegistration(PendingGoogleRegistration $pendingRegistration): Response
    {
        $pendingRegistration->forget();

        return response()->noContent();
    }

    /**
     * @throws GoogleLoginRefused
     */
    private function googleAccount(Request $request): GoogleAccount
    {
        if ($request->has('error')) {
            throw new GoogleLoginRefused(GoogleLoginError::Cancelled);
        }

        try {
            $user = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            // An old link, a page refresh or an expired session.
            throw new GoogleLoginRefused(GoogleLoginError::Failed);
        } catch (GuzzleException $exception) {
            report($exception);

            throw new GoogleLoginRefused(GoogleLoginError::Failed);
        }

        return new GoogleAccount(
            id: $user->getId(),
            email: Str::lower((string) $user->getEmail()),
            emailVerified: data_get($user, 'user.email_verified') === true,
        );
    }

    /**
     * Follow only paths on this site. Same rule as in lib/loginRedirect.ts.
     */
    private function safePath(mixed $path): ?string
    {
        return is_string($path) && preg_match('#^/(?![/\\\\])#', $path) === 1 ? $path : null;
    }
}
