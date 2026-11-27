<?php

declare(strict_types=1);

namespace Tests;

use App\Repository\UserRepository;
use PDOException;

final class UserRepositoryTest extends DatabaseTestCase
{
    private UserRepository $users;

    protected function setUp(): void
    {
        parent::setUp();
        $this->users = new UserRepository($this->db);
    }

    public function testCreateStoresPasswordHash(): void
    {
        $id = $this->users->create('Max Mustermann', 'test_max', 'test-max@example.test', 'hash123');

        $user = $this->users->findById($id);

        $this->assertSame('Max Mustermann', $user['name']);
        $this->assertSame('hash123', $user['password_hash']);
    }

    public function testFindByLoginWorksWithUsernameAndEmail(): void
    {
        $id = $this->users->create('Max', 'test_max', 'test-max@example.test', 'hash');

        $this->assertSame($id, (int) $this->users->findByLogin('TEST_MAX')['id']);
        $this->assertSame($id, (int) $this->users->findByLogin('test-max@example.test')['id']);
        $this->assertNull($this->users->findByLogin('gibt-es-nicht'));
    }

    public function testDuplicateEmailIsRejectedByDatabase(): void
    {
        $this->users->create('Max', 'test_max', 'test-max@example.test', 'hash');

        $this->expectException(PDOException::class);
        $this->users->create('Anna', 'test_anna', 'test-max@example.test', 'hash');
    }
}
