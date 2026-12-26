<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class SuggestUsernames
{
    private const array ADJECTIVES = [
        'Able', 'Active', 'Agile', 'Amber', 'Ancient', 'Artful', 'Balanced', 'Blazing', 'Bold',
        'Brave', 'Bright', 'Calm', 'Candid', 'Careful', 'Cheerful', 'Clever', 'Cosmic', 'Cozy',
        'Crafty', 'Curious', 'Dapper', 'Daring', 'Dashing', 'Diligent', 'Eager', 'Elegant', 'Fearless',
        'Focused', 'Friendly', 'Gallant', 'Generous', 'Gentle', 'Golden', 'Graceful', 'Grand', 'Happy',
        'Hardy', 'Hidden', 'Honest', 'Humble', 'Jolly', 'Keen', 'Kind', 'Lively', 'Loyal',
        'Lucky', 'Merry', 'Mighty', 'Mindful', 'Modest', 'Nimble', 'Noble', 'Patient', 'Playful',
        'Polite', 'Proud', 'Quick', 'Quiet', 'Radiant', 'Serene', 'Sharp', 'Silent', 'Silver',
        'Sincere', 'Skilled', 'Steady', 'Subtle', 'Sunny', 'Swift', 'Tidy', 'Tranquil', 'Vivid',
        'Warm', 'Wise', 'Witty', 'Zesty',
    ];

    private const array PIECES = ['Pawn', 'Knight', 'Bishop', 'Rook', 'Queen', 'King'];

    private const int SUGGESTIONS = 3;

    /**
     * More names than needed, because some may be taken.
     */
    private const int CANDIDATES = 12;

    /**
     * Suggest usernames nobody has yet. Someone else can still take one before it is used.
     *
     * @return array<int, string>
     */
    public function handle(): array
    {
        $candidates = collect($this->drawCandidates())->unique();

        $taken = User::query()
            ->whereIn('username', $candidates)
            ->pluck('username')
            ->map(fn (string $username): string => strtolower($username));

        return $candidates
            ->reject(fn (string $username): bool => $taken->contains(strtolower($username)))
            ->take(self::SUGGESTIONS)
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    protected function drawCandidates(): array
    {
        return Collection::times(
            self::CANDIDATES,
            fn (): string => Arr::random(self::ADJECTIVES).Arr::random(self::PIECES).random_int(10, 999),
        )->all();
    }
}
