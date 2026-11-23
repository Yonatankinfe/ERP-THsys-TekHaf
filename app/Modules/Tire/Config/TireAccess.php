<?php

declare(strict_types=1);

namespace App\Modules\Tire\Config;

use CodeIgniter\Database\BaseConnection;

/** Resolved from departments.title LIKE '%Transport%' in thsys on 2026-11-20. */
final class TireAccess
{
    public const TRANSPORT_DEPARTMENT_PATTERN = '%Transport%';

    /** @var list<int>|null */
    private static ?array $transportDepartmentIds = null;

    /** @return list<int> */
    public static function transportDepartmentIds(?BaseConnection $db = null): array
    {
        if (self::$transportDepartmentIds !== null) {
            return self::$transportDepartmentIds;
        }

        $db ??= db_connect();
        if (! $db->tableExists('departments') || ! $db->fieldExists('title', 'departments')) {
            return self::$transportDepartmentIds = [];
        }

        $query = $db->table('departments')->select('id')->where('title LIKE', self::TRANSPORT_DEPARTMENT_PATTERN);
        if ($db->fieldExists('deleted_at', 'departments')) {
            $query->where('deleted_at', null);
        }

        return self::$transportDepartmentIds = array_values(array_map(
            'intval',
            array_column($query->get()->getResultArray(), 'id')
        ));
    }
}
