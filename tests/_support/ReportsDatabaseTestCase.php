<?php

declare(strict_types=1);

namespace Tests\Support;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;
use RuntimeException;

/**
 * Base test case for Reports MySQL database tests.
 * Guards against ever running against a non-*_test database.
 */
abstract class ReportsDatabaseTestCase extends CIUnitTestCase
{
    protected $db;

    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Database::connect('tests');
        $dbName   = strtolower((string) $this->db->getDatabase());

        if (!str_ends_with($dbName, '_test')) {
            throw new RuntimeException(
                sprintf('SAFETY GUARD: Refusing to run database tests against "%s" (must end with "_test").', $dbName)
            );
        }

        if ($this->db->DBDriver !== 'MySQLi') {
            throw new RuntimeException(
                sprintf('Expected MySQLi driver for Reports tests, got "%s".', $this->db->DBDriver)
            );
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ([
            'financial_document_items',
            'financial_documents',
            'client_item_interests',
            'status_follow_up',
            'inventory_transactions',
            'items',
            'item_categories',
            'clients',
            'regions',
            'auth_groups_users',
            'users',
        ] as $table) {
            $this->db->table($table)->truncate();
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
