<?php

namespace App\Modules\StatusTracker\Models;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Model;

class StatusTrackerModel extends Model
{
    protected $table = 'status_follow_up';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\StatusTracker\Entities\StatusTracker::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $statusEntityTypes = [];
    public $statusEntityTypeKeys = [];

    protected $allowedFields = [
        'entity_type',
        'entity_id',
        'user_id',
        'follow_up_date',
        'next_follow_up_date',
        'status',
        'priority',
        'feedback_id',
        'notes',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->statusEntityTypes = [
            'client'  => 'Client',
            'quote'   => 'Quote',
            'invoice' => 'Invoice',
            'other'   => 'Other',
        ];

        $this->statusEntityTypeKeys = implode(',', array_keys($this->statusEntityTypes));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'feedback_id' => [
                'label' => 'feedback_id',
                'rules' => 'required',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required',
            ],
            'notes' => [
                'label' => 'Remarks',
                'rules' => 'permit_empty|min_length[3]',
            ],
            'entity_type' => [
                'label' => 'Entity type',
                'rules' => 'required|in_list[' . $this->statusEntityTypeKeys . ']',
            ],
            'entity_id' => [
                'rules' => 'required|numeric',
            ],
            'follow_up_date' => [
                'rules' => 'required',
            ],
            'next_follow_up_date' => [
                'rules' => 'required',
            ],
        ];
    }

    // Method to get item interests by customer ID
    public function getStatusFollowUpByEntityId($entity_type = 'client', $entityId = 0)
    {
        return $this->where('entity_type', "$entity_type")
            ->where('entity_id', $entityId)
            ->join('predefined_feedback', 'predefined_feedback.id = status_follow_up.feedback_id', 'left')
            ->join('users', 'users.id = status_follow_up.user_id', 'left')
            ->select(
                'status_follow_up.*, predefined_feedback.feedback_text AS feedback_text, users.first_name AS user_first_name, users.last_name AS user_last_name',
            )
            ->findAll();
    }

    /* =================================================================
     * FOLLOWED-UP LISTS
     * Filters are applied in SQL. Rows with status failed/completed are
     * always excluded (previously done in PHP in the controller).
     *
     * Supported $filters keys: search, region_id, agent_id, status,
     * date_from, date_to (next follow-up date).
     * ================================================================= */

    /**
     * Followed-up customers (all agents).
     * Returns an array of objects, same as before.
     */
    public function getFollowedUp($entity_type = 'client', $userId = 0, array $filters = [])
    {
        return $this->followedUpQuery((string) $entity_type, null, $filters);
    }

    /**
     * Followed-up customers for one agent (latest follow-up by that agent).
     */
    public function getFollowedUpByAgent($entity_type = 'client', $agentId = 0, array $filters = [])
    {
        return $this->followedUpQuery((string) $entity_type, (int) $agentId, $filters);
    }

    private function followedUpQuery(string $entityType, ?int $agentId, array $filters): array
    {
        // Latest (non-deleted) follow-up per client
        $latest = $this->db
            ->table('status_follow_up')
            ->select('entity_id, MAX(id) AS latest_id')
            ->where('entity_type', $entityType)
            ->where('deleted_at', null);

        if ($agentId !== null) {
            $latest->where('user_id', $agentId);
        }

        $latestSubQuery = $latest->groupBy('entity_id')->getCompiledSelect();

        $builder = $this->db
            ->table('clients')
            ->select(
                'clients.id, clients.hash_id, clients.title, clients.tin, clients.contact_person, clients.phone, clients.user_id, clients.region_id,
                 sf.follow_up_date, sf.next_follow_up_date, sf.status, sf.created_at,
                 predefined_feedback.feedback_text AS feedback_text',
            )
            ->join("({$latestSubQuery}) latest", 'latest.entity_id = clients.id', 'inner', false)
            ->join('status_follow_up sf', 'sf.id = latest.latest_id', 'inner')
            ->join('predefined_feedback', 'predefined_feedback.id = sf.feedback_id', 'left')
            ->where("LOWER(TRIM(sf.status)) NOT IN ('failed','completed')", null, false);

        $this->applySharedFilters($builder, $filters, true);

        $status = strtolower(trim((string) ($filters['status'] ?? '')));
        if ($status !== '') {
            $builder->where('LOWER(TRIM(sf.status))', $status);
        }

        $this->applyDateRange(
            $builder,
            'sf.next_follow_up_date',
            trim((string) ($filters['date_from'] ?? '')),
            trim((string) ($filters['date_to'] ?? '')),
        );

        return $builder->orderBy('clients.title', 'ASC')->get()->getResult();
    }

    /* =================================================================
     * NOT-FOLLOWED-UP LISTS
     *
     * Supported $filters keys: search, region_id, agent_id, location,
     * created_from, created_to (client created_at).
     * ================================================================= */

    /**
     * Customers with no follow-up at all (all agents).
     * Returns an array of arrays, same as before.
     */
    public function getCustomersWithoutFollowUp($entity_type = 'client', $userId = 0, array $filters = [])
    {
        $builder = $this->notFollowedUpBuilder()
            ->where(
                'NOT EXISTS (SELECT 1 FROM status_follow_up sf
                             WHERE sf.entity_id = clients.id
                               AND sf.entity_type = ' . $this->db->escape((string) $entity_type) . ')',
                null,
                false,
            );

        $this->applySharedFilters($builder, $filters, false);
        $this->applyNotFollowedUpFilters($builder, $filters);

        return $builder->orderBy('clients.title', 'ASC')->get()->getResultArray();
    }

    /**
     * Customers of one agent that this agent has not followed up.
     * (The old version put $agentId straight into the SQL string - SQL injection
     * risk. It is cast to int here.)
     */
    public function getCustomersNotFollowedUpByAgent($agentId, array $filters = [])
    {
        $agentId = (int) $agentId;

        $builder = $this->notFollowedUpBuilder()
            ->where('clients.user_id', $agentId)
            ->where(
                "NOT EXISTS (SELECT 1 FROM status_follow_up sf
                             WHERE sf.entity_id = clients.id
                               AND sf.entity_type = 'client'
                               AND sf.user_id = {$agentId})",
                null,
                false,
            );

        $this->applySharedFilters($builder, $filters, false);
        $this->applyNotFollowedUpFilters($builder, $filters);

        return $builder->orderBy('clients.title', 'ASC')->get()->getResultArray();
    }

    private function notFollowedUpBuilder(): BaseBuilder
    {
        // The NULL columns keep the same array keys the views got before
        // (they were always NULL for customers without a follow-up).
        return $this->db
            ->table('clients')
            ->select(
                'clients.id, clients.hash_id, clients.title, clients.tin, clients.contact_person, clients.phone, clients.user_id,
                 NULL AS follow_up_date, NULL AS next_follow_up_date, NULL AS status, NULL AS created_at',
                false,
            );
    }

    private function applyNotFollowedUpFilters(BaseBuilder $builder, array $filters): void
    {
        $location = trim((string) ($filters['location'] ?? ''));
        if ($location !== '') {
            $builder->groupStart()
                ->like('clients.place', $location)
                ->orLike('clients.city', $location)
                ->orLike('clients.zone', $location)
                ->orLike('clients.wereda', $location)
                ->orLike('clients.kebele', $location)
                ->orLike('clients.address', $location)
                ->groupEnd();
        }

        $this->applyDateRange(
            $builder,
            'clients.created_at',
            trim((string) ($filters['created_from'] ?? '')),
            trim((string) ($filters['created_to'] ?? '')),
        );
    }

    /* =================================================================
     * SHARED FILTER HELPERS
     * ================================================================= */

    private function applySharedFilters(BaseBuilder $builder, array $filters, bool $followedUp): void
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $builder->groupStart()
                ->like('clients.title', $search)
                ->orLike('clients.tin', $search)
                ->orLike('clients.contact_person', $search)
                ->orLike('clients.phone', $search);

            if ($followedUp) {
                $builder
                    ->orLike('clients.phone2', $search)
                    ->orLike('clients.phone3', $search)
                    ->orLike('sf.status', $search)
                    ->orLike('predefined_feedback.feedback_text', $search);
            }

            $builder->groupEnd();
        }

        $region = trim((string) ($filters['region_id'] ?? ''));
        if ($region !== '') {
            $builder->where('clients.region_id', (int) $region);
        }

        $agent = trim((string) ($filters['agent_id'] ?? ''));
        if ($agent !== '') {
            $builder->where('clients.user_id', (int) $agent);
        }
    }

    /**
     * Index-friendly date range (works for DATE and DATETIME columns).
     * Invalid / empty dates are ignored.
     */
    private function applyDateRange(BaseBuilder $builder, string $column, string $from, string $to): void
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $builder->where("{$column} >=", $from . ' 00:00:00');
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $nextDay = date('Y-m-d', strtotime($to . ' +1 day'));
            $builder->where("{$column} <", $nextDay . ' 00:00:00');
        }
    }

    /* =================================================================
     * UNCHANGED METHODS
     * ================================================================= */

    public function getLatestCreatedAt($entityType = 'client', $clientId = 0)
    {
        $builder = $this->db->table($this->table);
        $builder->select('created_at');
        $builder->where('entity_type', "$entityType");
        $builder->where('entity_id', $clientId);
        $builder->orderBy('created_at', 'DESC');
        $builder->limit(1);

        $result = $builder->get()->getRow();

        return $result ? $result->created_at : null;
    }

    public function getLatestNextFollowUpDate($entityType = 'client', $clientId = 0, $createdAt = '')
    {
        $builder = $this->db->table($this->table);
        $builder->select('next_follow_up_date');
        $builder->where('entity_type', "$entityType");
        $builder->where('entity_id', $clientId);
        $builder->where('created_at', "$createdAt");
        $builder->limit(1);

        $result = $builder->get()->getRow();

        return $result ? $result->next_follow_up_date : null;
    }

    public function getFollowUpStatusCounts()
    {
        $today = date('Y-m-d');

        return [
            'pending'   => $this->where('next_follow_up_date >', $today)->countAllResults(),
            'due'       => $this->where('next_follow_up_date', $today)->countAllResults(),
            'overdue'   => $this->where('next_follow_up_date <', $today)
                ->where('status !=', 'completed')
                ->countAllResults(),
            'completed' => $this->where('status', 'completed')->countAllResults(),
            'failed'    => $this->where('status', 'failed')->countAllResults(),
        ];
    }
}