<?php

namespace App\Http\Controllers;

use App\Actions\Auth\RegistrationRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Tells the register form, while someone types, what registration would say about their username.
 */
class UsernameCheckController extends Controller
{
    use RegistrationRules;

    public function __invoke(Request $request): JsonResponse
    {
        $validator = Validator::make($request->only('username'), ['username' => $this->usernameRules()]);

        return response()->json(['data' => [
            'error' => $validator->errors()->first('username') ?: null,
        ]]);
    }
}
