<?php

declare(strict_types=1);

namespace Tests;

use App\Database;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Basis für Tests mit Datenbank. Jeder Test läuft in einer Transaktion,
 * die danach zurückgerollt wird – die echten Daten bleiben unverändert.
 */
abstract class DatabaseTestCase extends TestCase
{
    protected PDO $db;

    protected function setUp(): void
    {
        $this->db = Database::connection();
        $this->db->beginTransaction();
    }

    protected function tearDown(): void
    {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }
    }
}
