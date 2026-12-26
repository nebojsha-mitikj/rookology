<?php

namespace Tests\Feature;

use App\Actions\SuggestUsernames;
use App\Models\User;
use App\Rules\Username;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UsernameSuggestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_gets_three_different_usernames_that_can_be_used(): void
    {
        $suggestions = $this->getJson('/api/username-suggestions')->assertOk()->json('data');

        $this->assertCount(3, $suggestions);
        $this->assertCount(3, array_unique($suggestions));
        $this->assertTrue(Validator::make($suggestions, ['*' => [new Username]])->passes());
    }

    public function test_taken_usernames_are_not_suggested_whatever_their_capitals(): void
    {
        User::factory()->create(['username' => 'CalmRook10']);
        User::factory()->create(['username' => 'swiftking20']);

        $suggestUsernames = new class extends SuggestUsernames
        {
            protected function drawCandidates(): array
            {
                return ['CalmRook10', 'SwiftKing20', 'BravePawn30', 'BravePawn30'];
            }
        };

        $this->assertSame(['BravePawn30'], $suggestUsernames->handle());
    }
}
