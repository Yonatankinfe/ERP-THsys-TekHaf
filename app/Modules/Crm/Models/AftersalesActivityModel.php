<?php

namespace App\Modules\Crm\Models;

use CodeIgniter\Model;

class AftersalesActivityModel extends Model
{
    protected $table         = 'aftersales_activities';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'aftersales_id',
        'type',
        'actor_id',
        'actor_name',
        'action',
        'tag_label',
        'tag_class',
        'detail',
        'created_at',
    ];

    /**
     * Record one entry in a case's activity feed.
     *
     * @param int         $aftersalesId The aftersales_request.request_id this belongs to
     * @param string      $type         system|status|priority|assignment|comment
     * @param string      $action       Short verb phrase, e.g. "changed status to"
     * @param int|null    $actorId      auth()->user()->id of whoever did it (null for system)
     * @param string|null $actorName    Display name, cached so the feed renders without joins
     * @param string|null $tagLabel     Optional badge text, e.g. "High" or a staff name
     * @param string|null $tagClass     CSS class for the badge (fb-blue, fb-amber, fb-red, fb-green, fb-gray)
     * @param string|null $detail       Free text, used for comments
     */
    public function log(
        int $aftersalesId,
        string $type,
        string $action,
        ?int $actorId = null,
        ?string $actorName = null,
        ?string $tagLabel = null,
        ?string $tagClass = null,
        ?string $detail = null
    ) {
        return $this->insert([
            'aftersales_id' => $aftersalesId,
            'type'          => $type,
            'actor_id'      => $actorId,
            'actor_name'    => $actorName,
            'action'        => $action,
            'tag_label'     => $tagLabel,
            'tag_class'     => $tagClass,
            'detail'        => $detail,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Newest-first feed for a single case, optionally filtered by type.
     */
    public function getFeed(int $aftersalesId, ?string $type = null): array
    {
        $builder = $this->where('aftersales_id', $aftersalesId)->orderBy('created_at', 'DESC');

        if ($type && $type !== 'all') {
            $builder->where('type', $type);
        }

        return $builder->findAll();
    }

    /**
     * Timestamp of the most recent activity for each of the given case ids.
     * Used by the list view so "Last activity" reflects comments/status changes,
     * not just the created_at date.
     *
     * @return array<int,string> aftersales_id => last activity datetime
     */
    public function getLatestActivityMap(array $aftersalesIds): array
    {
        if (empty($aftersalesIds)) {
            return [];
        }

        $rows = $this->select('aftersales_id, MAX(created_at) as last_activity_at')
            ->whereIn('aftersales_id', $aftersalesIds)
            ->groupBy('aftersales_id')
            ->findAll();

        return array_column($rows, 'last_activity_at', 'aftersales_id');
    }
}