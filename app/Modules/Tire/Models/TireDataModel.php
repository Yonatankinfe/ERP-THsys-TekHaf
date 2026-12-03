<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Model;

/** Shared data access helpers for Tire module models. */
abstract class TireDataModel extends Model
{
    public function useConnection(BaseConnection $db): void
    {
        $this->db = $db;
    }

    public function findOne(string $table, array $conditions = [], string|array $select = '*', array $options = []): ?object
    {
        $builder = $this->db->table($table)->select($select, (bool) ($options['raw_select'] ?? false));
        foreach ($conditions as $field => $value) $builder->where($field, $value);
        foreach (($options['where_in'] ?? []) as $field => $values) $builder->whereIn($field, $values);
        foreach (($options['where_not_in'] ?? []) as $field => $values) $builder->whereNotIn($field, $values);
        foreach (($options['raw_where'] ?? []) as $condition) $builder->where($condition, null, false);
        foreach (($options['order_by'] ?? []) as $order) $builder->orderBy($order[0], $order[1] ?? 'ASC', $order[2] ?? true);

        return $builder->get(1)->getRow();
    }

    /** @return list<object> */
    public function findMany(string $table, array $conditions = [], string|array $select = '*', array $options = []): array
    {
        $builder = $this->db->table($table)->select($select, (bool) ($options['raw_select'] ?? false));
        foreach ($conditions as $field => $value) $builder->where($field, $value);
        foreach (($options['where_in'] ?? []) as $field => $values) $builder->whereIn($field, $values);
        foreach (($options['where_not_in'] ?? []) as $field => $values) $builder->whereNotIn($field, $values);
        foreach (($options['raw_where'] ?? []) as $condition) $builder->where($condition, null, false);
        foreach (($options['order_by'] ?? []) as $order) $builder->orderBy($order[0], $order[1] ?? 'ASC', $order[2] ?? true);

        return $builder->get()->getResult();
    }

    public function countMatching(string $table, array $conditions = [], array $options = []): int
    {
        $builder = $this->db->table($table);
        foreach ($conditions as $field => $value) $builder->where($field, $value);
        foreach (($options['where_in'] ?? []) as $field => $values) $builder->whereIn($field, $values);
        foreach (($options['raw_where'] ?? []) as $condition) $builder->where($condition, null, false);

        return (int) $builder->countAllResults();
    }

    public function updateMatching(string $table, array $conditions, array $values): bool
    {
        $builder = $this->db->table($table);
        foreach ($conditions as $field => $value) $builder->where($field, $value);

        return $builder->update($values);
    }

    public function insertRecord(string $table, array $values): int
    {
        $this->db->table($table)->insert($values);

        return (int) $this->db->insertID();
    }

    public function insertBatchRecords(string $table, array $rows): bool
    {
        return $rows === [] || $this->db->table($table)->insertBatch($rows);
    }

    public function deleteMatching(string $table, array $conditions): bool
    {
        $builder = $this->db->table($table);
        foreach ($conditions as $field => $value) $builder->where($field, $value);

        return $builder->delete();
    }
}
