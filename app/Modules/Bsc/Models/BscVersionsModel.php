<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscVersionsModel extends Model
{
    protected $table          = 'bsc_versions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'hash_id', 'title', 'description', 'department_id', 'scope_year', 'label',
        'parent_version_id', 'lineage_root_id', 'status', 'change_reason', 'strategic_map',
        'created_by', 'updated_by',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Public, opaque identifier used in scorecard URLs. Generated on insert
     * when the caller does not supply one (standards §9, §11.5).
     */
    protected $beforeInsert = ['assignHashId'];

    public function findNewestFirst(): array
    {
        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();
    }

    /**
     * The newest version of each scorecard lineage, newest lineage first.
     *
     * A scorecard is ONE row made of many versions, so the list must not render
     * a row per version: doing so made every new version look like a brand new
     * scorecard and inflated the KPI/threshold counts. Versions are grouped by
     * `lineage_root_id` and only the most recent one of each is kept.
     *
     * @param  list<int>|null $onlyIds restrict to these version ids (null = all)
     * @param  string|null     $status restrict to one status, e.g. 'published'
     * @return list<array<string, mixed>>
     */
    public function findLatestPerLineage(?array $onlyIds = null, ?string $status = null): array
    {
        $all = $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');

        if ($onlyIds !== null) {
            if ($onlyIds === []) {
                return [];
            }

            $all->whereIn('id', $onlyIds);
        }

        if ($status !== null) {
            $all->where('status', $status);
        }

        $latest = [];

        foreach ($all->findAll() as $version) {
            // Rows predating the lineage column fall back to their own id, so
            // each is treated as a separate single-version scorecard.
            $root = $version['lineage_root_id'] !== null ? (int) $version['lineage_root_id'] : (int) $version['id'];

            if (! isset($latest[$root])) {
                $latest[$root] = $version;
            }
        }

        return array_values($latest);
    }

    /**
     * Every version of the given lineages, newest first.
     *
     * @param  list<int> $rootIds
     * @return list<array<string, mixed>>
     */
    public function findByLineageRoots(array $rootIds): array
    {
        if ($rootIds === []) {
            return [];
        }

        return $this->whereIn('lineage_root_id', $rootIds)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Resolves the public hash_id used in the URL to the stored record.
     *
     * @return array<string, mixed>|null
     */
    public function findByHashId(string $hashId): ?array
    {
        if (preg_match('/^[a-f0-9]{20}$/', $hashId) !== 1) {
            return null; // reject anything that is not a well-formed hash
        }

        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * @param list<string> $hashIds
     * @return array<string, array<string, mixed>> keyed by hash_id
     */
    public function findByHashIds(array $hashIds): array
    {
        if ($hashIds === []) {
            return [];
        }

        $found = [];
        foreach ($this->whereIn('hash_id', $hashIds)->findAll() as $row) {
            $found[(string) $row['hash_id']] = $row;
        }

        return $found;
    }

    /**
     * Assigns the public hash_id before every insert.
     *
     * CodeIgniter hands the callback an event envelope, not the row itself:
     * ['data' => $row]. Writing straight into the envelope would drop the
     * value before it reached the query, so the row is edited inside 'data'.
     *
     * @param  array<string, mixed> $eventData
     * @return array<string, mixed>
     */
    protected function assignHashId(array $eventData): array
    {
        $row = $eventData['data'] ?? [];

        if (! is_array($row)) {
            return $eventData;
        }

        if (($row['hash_id'] ?? '') === '') {
            $eventData['data']['hash_id'] = bin2hex(random_bytes(10));
        }

        return $eventData;
    }
}