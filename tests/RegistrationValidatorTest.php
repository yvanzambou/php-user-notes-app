<?php

declare(strict_types=1);

namespace Tests;

use App\Validation\RegistrationValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RegistrationValidatorTest extends TestCase
{
    private function validInput(array $changes = []): array
    {
        return $changes + [
            'name'     => 'Max Mustermann',
            'username' => 'max.m',
            'email'    => 'max@example.de',
            'password' => 'geheim-1234',
        ];
    }

    public function testValidInputHasNoErrors(): void
    {
        $result = RegistrationValidator::validate($this->validInput());

        $this->assertSame([], $result['errors']);
    }

    public function testEmailIsTrimmedAndLowercased(): void
    {
        $result = RegistrationValidator::validate($this->validInput(['email' => '  Max@Example.DE ']));

        $this->assertSame('max@example.de', $result['values']['email']);
    }

    #[DataProvider('invalidEmails')]
    public function testInvalidEmailIsRejected(string $email): void
    {
        $result = RegistrationValidator::validate($this->validInput(['email' => $email]));

        $this->assertArrayHasKey('email', $result['errors']);
    }

    public static function invalidEmails(): array
    {
        return [
            'ohne @'          => ['max.example.de'],
            'ohne Domain'     => ['max@'],
            'ohne Endung'     => ['max@localhost'],
            'mit Leerzeichen' => ['ma x@example.de'],
        ];
    }

    public function testInvalidUsernameIsRejected(): void
    {
        $result = RegistrationValidator::validate($this->validInput(['username' => 'a b']));

        $this->assertArrayHasKey('username', $result['errors']);
    }

    public function testTooShortPasswordIsRejected(): void
    {
        $result = RegistrationValidator::validate($this->validInput(['password' => '1234567']));

        $this->assertArrayHasKey('password', $result['errors']);
    }

    public function testEmptyNameIsRejected(): void
    {
        $result = RegistrationValidator::validate($this->validInput(['name' => '  ']));

        $this->assertArrayHasKey('name', $result['errors']);
    }
}
