<?php

namespace App\Http\Requests;

use App\Actions\Auth\PendingGoogleRegistration;
use App\Actions\Auth\RegistrationRules;
use App\DTOs\GoogleAccount;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Unique;

/**
 * The username step after a first Google login. The Google account comes from the session, never from
 * the browser, so it can't be changed.
 */
class GoogleRegistrationRequest extends FormRequest
{
    use RegistrationRules;

    /**
     * @throws AuthorizationException
     */
    public function authorize(): bool
    {
        $this->googleAccount();

        return true;
    }

    /**
     * @return array<string, array<int, ValidationRule|Unique|string>>
     */
    public function rules(): array
    {
        return [
            'username' => $this->usernameRules(),
            // Someone may have registered it since Google sent the person back.
            'email' => $this->emailRules(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function validationData(): array
    {
        return [...$this->all(), 'email' => $this->googleAccount()->email];
    }

    /**
     * @throws AuthorizationException
     */
    public function googleAccount(): GoogleAccount
    {
        return app(PendingGoogleRegistration::class)->account()
            ?? throw new AuthorizationException('Your Google login has expired. Go back to log in and try again.');
    }
}
