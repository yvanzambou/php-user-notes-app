<?php

declare(strict_types=1);

namespace Tests;

use App\Validation\NoteValidator;
use PHPUnit\Framework\TestCase;

final class NoteValidatorTest extends TestCase
{
    public function testNoteIsTrimmed(): void
    {
        $result = NoteValidator::validate(['note' => '  Milch kaufen  ']);

        $this->assertNull($result['error']);
        $this->assertSame('Milch kaufen', $result['content']);
    }

    public function testEmptyNoteIsRejected(): void
    {
        $result = NoteValidator::validate(['note' => '   ']);

        $this->assertNotNull($result['error']);
    }

    public function testTooLongNoteIsRejected(): void
    {
        $result = NoteValidator::validate(['note' => str_repeat('a', NoteValidator::MAX_LENGTH + 1)]);

        $this->assertNotNull($result['error']);
    }
}
