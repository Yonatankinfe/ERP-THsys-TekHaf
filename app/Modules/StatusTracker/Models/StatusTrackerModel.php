<?php

namespace App\Modules\StatusTracker\Models;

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
        /*
            'client','quote','invoice','other'
        */

        $this->statusEntityTypes = [
            'client' => 'Client',
            'quote' => 'Quote',
            'invoice' => 'Invoice',
            'other' => 'Other',
        ];

        $this->statusEntityTypeKeys = implode(
            ',',
            array_keys($this->statusEntityTypes),
        );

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
                'rules' =>
                    'required|in_list[' . $this->statusEntityTypeKeys . ']',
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
    public function getStatusFollowUpByEntityId(
        $entity_type = 'client',
        $entityId = 0,
    ) {
        return $this->where('entity_type', "$entity_type")
            ->where('entity_id', $entityId)
            ->join(
                'predefined_feedback',
                'predefined_feedback.id = status_follow_up.feedback_id',
                'left',
            )
            ->join('users', 'users.id = status_follow_up.user_id', 'left')
            ->select(
                'status_follow_up.*, predefined_feedback.feedback_text AS feedback_text, users.first_name AS user_first_name, users.last_name AS user_last_name',
            )
            ->findAll();
    }

    /**
     * Get customers who have been followed up
     *
     * @return array List of customers with follow-up records
     */
    /*  

    public function getFollowedUp($entity_type = 'client', $userId = 0)
    {
        

        return $this->select('clients.id,clients.hash_id, clients.title, clients.tin, clients.contact_person,clients.phone,clients.user_id, status_follow_up.follow_up_date, status_follow_up.next_follow_up_date, status_follow_up.status,status_follow_up.created_at, predefined_feedback.feedback_text')
        ->where('status_follow_up.entity_type', "$entity_type")
        ->join('clients', 'clients.id = status_follow_up.entity_id')
        ->join('predefined_feedback', 'predefined_feedback.id = status_follow_up.feedback_id', 'left')
        ->groupBy('clients.id') // Avoid duplicate rows if multiple follow-ups exist
        ->orderBy('clients.title', 'ASC')
        ->findAll();      

        
    }

    */

    public function getFollowedUp($entity_type = 'client', $userId = 0)
    {
        $db = db_connect();

        $latestSubQuery = $db
            ->table('status_follow_up')
            ->select('entity_id, MAX(id) AS latest_id')
            ->where('entity_type', $entity_type)
            ->where('deleted_at', null)
            ->groupBy('entity_id')
            ->getCompiledSelect();

        return $db
            ->table('clients')
            ->select(
                'clients.id, clients.hash_id, clients.title, clients.tin, clients.contact_person, clients.phone, clients.user_id,
                 sf.follow_up_date, sf.next_follow_up_date, sf.status, sf.created_at,
                 predefined_feedback.feedback_text AS feedback_text',
            )
            ->join("({$latestSubQuery}) latest", 'latest.entity_id = clients.id', 'inner', false)
            ->join('status_follow_up sf', 'sf.id = latest.latest_id', 'inner')
            ->join(
                'predefined_feedback',
                'predefined_feedback.id = sf.feedback_id',
                'left',
            )
            ->orderBy('clients.title', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Get customers who have been followed up
     *
     * @return array List of customers with follow-up records
     */
    public function getFollowedUpByAgent($entity_type = 'client', $agentId = 0)
    {
        $db = db_connect();

        $latestSubQuery = $db
            ->table('status_follow_up')
            ->select('entity_id, MAX(id) AS latest_id')
            ->where('entity_type', $entity_type)
            ->where('user_id', $agentId)
            ->where('deleted_at', null)
            ->groupBy('entity_id')
            ->getCompiledSelect();

        return $db
            ->table('clients')
            ->select(
                'clients.id, clients.hash_id, clients.title, clients.tin, clients.contact_person, clients.phone, clients.user_id,
                 sf.follow_up_date, sf.next_follow_up_date, sf.status, sf.created_at,
                 predefined_feedback.feedback_text AS feedback_text',
            )
            ->join("({$latestSubQuery}) latest", 'latest.entity_id = clients.id', 'inner', false)
            ->join('status_follow_up sf', 'sf.id = latest.latest_id', 'inner')
            ->join(
                'predefined_feedback',
                'predefined_feedback.id = sf.feedback_id',
                'left',
            )
            ->orderBy('clients.title', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Get customers who have not been followed up.
     *
     * @return array
     */
    public function getCustomersWithoutFollowUp(
        $entity_type = 'client',
        $userId = 0,
    ) {
        $db = db_connect();

        // Build the query
        $builder = $this->db->table('clients');
        $builder->select(
            'clients.id,clients.hash_id, clients.title, clients.tin, clients.contact_person,clients.phone, clients.user_id, status_follow_up.follow_up_date, status_follow_up.next_follow_up_date, status_follow_up.status,status_follow_up.created_at',
        );
        $builder->join(
            'status_follow_up',
            'clients.id = status_follow_up.entity_id AND status_follow_up.entity_type = "client"',
            'left',
        );
        $builder->where('status_follow_up.id IS NULL'); // No follow-up records exist

        // Execute the query
        $query = $builder->get();
        return $query->getResultArray();
    }

    /**
     * Get customers not followed up by a specific sales agent.
     *
     * @param int $agentId The ID of the sales agent.
     * @return array
     */
    public function getCustomersNotFollowedUpByAgent($agentId)
    {
        // $db = db_connect();

        // Build the SQL query
        $sql = "
            SELECT c.id AS id, c.hash_id AS hash_id, c.title AS title, c.tin AS tin, c.contact_person AS contact_person, c.phone AS phone, c.user_id AS user_id
            FROM clients c WHERE c.user_id = $agentId 
            AND NOT EXISTS (
                SELECT 1 
                FROM status_follow_up sf
                WHERE sf.entity_id = c.id 
                  AND sf.entity_type = 'client'
                  AND sf.user_id = ?
            ) 
        ";

        // Execute the query with the agent ID
        $query = $this->db->query($sql, [$agentId]);

        return $query->getResultArray();
    }

    /**
     * Get the latest created_at for a given client_id.
     *
     * @param int $clientId
     * @return string|null Latest created_at timestamp or null if no record exists.
     */
    public function getLatestCreatedAt($entityType = 'client', $clientId = 0)
    {
        $db = db_connect();

        // Build the query
        $builder = $this->db->table($this->table);
        $builder->select('created_at');
        $builder->where('entity_type', "$entityType");
        $builder->where('entity_id', $clientId);
        $builder->orderBy('created_at', 'DESC');
        $builder->limit(1);

        // Execute the query
        $query = $builder->get();
        $result = $query->getRow();

        return $result ? $result->created_at : null;
    }

    /**
     * Get the latest created_at for a given client_id.
     *
     * @param int $clientId
     * @return string|null Latest created_at timestamp or null if no record exists.
     */
    public function getLatestNextFollowUpDate(
        $entityType = 'client',
        $clientId = 0,
        $createdAt = '',
    ) {
        $db = db_connect();

        // Build the query
        $builder = $this->db->table($this->table);
        $builder->select('next_follow_up_date');
        $builder->where('entity_type', "$entityType");
        $builder->where('entity_id', $clientId);
        $builder->where('created_at', "$createdAt");
        //$builder->orderBy('next_follow_up_date', 'DESC');
        $builder->limit(1);

        // Execute the query
        $query = $builder->get();
        $result = $query->getRow();

        return $result ? $result->next_follow_up_date : null;
    }

    /**
     * Get counts for follow-up statuses.
     *
     * @return array
     */
    public function getFollowUpStatusCounts()
    {
        $today = date('Y-m-d');

        $counts = [
            'pending' => $this->where(
                'next_follow_up_date >',
                $today,
            )->countAllResults(),
            'due' => $this->where(
                'next_follow_up_date',
                $today,
            )->countAllResults(),
            'overdue' => $this->where('next_follow_up_date <', $today)
                ->where('status !=', 'completed')
                ->countAllResults(),
            'completed' => $this->where(
                'status',
                'completed',
            )->countAllResults(),
            'failed' => $this->where('status', 'failed')->countAllResults(),
        ];

        return $counts;
    }
}
