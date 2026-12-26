<?php

namespace App\Http\Controllers;

use App\Actions\SuggestUsernames;
use Illuminate\Http\JsonResponse;

class UsernameSuggestionController extends Controller
{
    public function __invoke(SuggestUsernames $suggestUsernames): JsonResponse
    {
        return response()->json(['data' => $suggestUsernames->handle()]);
    }
}
