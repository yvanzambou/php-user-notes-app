<?php

declare(strict_types=1);

namespace Tests;

use App\Repository\NoteRepository;
use App\Repository\UserRepository;

final class NoteRepositoryTest extends DatabaseTestCase
{
    private NoteRepository $notes;
    private int $max;
    private int $anna;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notes = new NoteRepository($this->db);

        $users = new UserRepository($this->db);
        $this->max = $users->create('Max', 'test_max', 'test-max@example.test', 'hash');
        $this->anna = $users->create('Anna', 'test_anna', 'test-anna@example.test', 'hash');
    }

    public function testCreateAndFindNote(): void
    {
        $id = $this->notes->create($this->max, 'Erste Notiz');

        $this->assertSame('Erste Notiz', $this->notes->find($id, $this->max)['content']);
    }

    public function testUserOnlySeesOwnNotes(): void
    {
        $this->notes->create($this->max, 'von Max');
        $this->notes->create($this->anna, 'von Anna');

        $this->assertSame(['von Max'], array_column($this->notes->forUser($this->max), 'content'));
    }

    public function testUpdateChangesContent(): void
    {
        $id = $this->notes->create($this->max, 'vorher');

        $this->assertTrue($this->notes->update($id, $this->max, 'nachher'));
        $this->assertSame('nachher', $this->notes->find($id, $this->max)['content']);
    }

    public function testForeignNoteCannotBeChangedOrDeleted(): void
    {
        $id = $this->notes->create($this->max, 'privat');

        $this->assertFalse($this->notes->update($id, $this->anna, 'geändert'));
        $this->assertFalse($this->notes->delete($id, $this->anna));
        $this->assertSame('privat', $this->notes->find($id, $this->max)['content']);
    }

    public function testDeleteRemovesNote(): void
    {
        $id = $this->notes->create($this->max, 'weg damit');

        $this->assertTrue($this->notes->delete($id, $this->max));
        $this->assertNull($this->notes->find($id, $this->max));
    }
}
