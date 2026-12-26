<?php

namespace Tests\Unit\Rules;

use App\Rules\Username;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class UsernameTest extends TestCase
{
    private function usernameError(mixed $username): ?string
    {
        $translator = new Translator(new ArrayLoader, 'en');
        $validator = new Validator($translator, ['username' => $username], ['username' => new Username]);

        return $validator->errors()->first('username') ?: null;
    }

    #[DataProvider('validUsernames')]
    public function test_a_valid_username_is_accepted(string $username): void
    {
        $this->assertNull($this->usernameError($username));
    }

    /**
     * @return list<array{string}>
     */
    public static function validUsernames(): array
    {
        return [
            ['abc'],
            ['QuietRook42'],
            ['quiet_rook-42'],
            ['quiet.rook'],
            ['q.u.i.e.t'],
            ['4knights'],
            [str_repeat('a', 20)],
        ];
    }

    #[DataProvider('invalidUsernames')]
    public function test_an_invalid_username_is_refused_with_the_reason(mixed $username, string $reason): void
    {
        $this->assertSame($reason, $this->usernameError($username));
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function invalidUsernames(): array
    {
        return [
            'space' => ['quiet rook', 'Use only letters, numbers, dots, underscores and dashes.'],
            'accent' => ['tórre', 'Use only letters, numbers, dots, underscores and dashes.'],
            'line break' => ["rook\n", 'Use only letters, numbers, dots, underscores and dashes.'],
            'not text' => [['rook'], 'Use only letters, numbers, dots, underscores and dashes.'],
            'too short' => ['ab', 'Use between 3 and 20 characters.'],
            'too long' => [str_repeat('a', 21), 'Use between 3 and 20 characters.'],
            'starts with a dash' => ['-rook', 'Start and end with a letter or number.'],
            'starts with a dot' => ['.rook', 'Start and end with a letter or number.'],
            'ends with a dot' => ['rook.', 'Start and end with a letter or number.'],
            'two dots in a row' => ['quiet..rook', 'Use only one dot in a row.'],
            'ends with an underscore' => ['rook_', 'Start and end with a letter or number.'],
            'only numbers' => ['12345', 'Include at least one letter.'],
            'numbers with a dot' => ['3.14', 'Include at least one letter.'],
        ];
    }
}
