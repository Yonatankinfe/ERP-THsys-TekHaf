<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Entities\Aftersale;
use CodeIgniter\Model;

class AftersalesModel extends Model
{
    protected $table          = 'aftersales_request';
    protected $primaryKey     = 'id';
    protected $returnType     = Aftersale::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id', 'customer_id', 'vehicle_id', 'request_type', 'warranty_id',
        'description', 'priority', 'status', 'request_date', 'assigned_person',
        'created_by', 'financial_document_id', 'created_at', 'updated_at', 'deleted_at',
    ];

    protected $validationRules = [
        'customer_id'           => ['rules' => 'required|integer'],
        'vehicle_id'            => ['rules' => 'required|integer'],
        'request_type'          => ['rules' => 'required|in_list[Warranty,Service,Complaint]'],
        'priority'              => ['rules' => 'permit_empty|in_list[Low,Medium,High,Urgent]'],
        'status'                => ['rules' => 'permit_empty|in_list[Open,In Progress,Closed]'],
        'assigned_person'       => ['rules' => 'required|integer'],
        'warranty_id'           => ['rules' => 'permit_empty|integer'],
        'financial_document_id' => ['rules' => 'permit_empty|integer'],
    ];

    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Find a single case (entity) by its hash_id.
     */
    public function findByHash(string $hash): ?Aftersale
    {
        return $this->where('hash_id', $hash)->first();
    }

    /**
     * Find a case with all related data joined in (for view/edit screens).
     */
    public function getCaseByHash(string $hash): ?array
    {
        return $this->builder()
            ->select('aftersales_request.*,
                      clients.title as customer_name, clients.tin, clients.phone as customer_phone,
                      clients.place as customer_place, clients.contact_person,
                      vehicles.brand as vehicle_brand, vehicles.model as vehicle_model, vehicles.year as vehicle_year,
                      vehicles.plate_number, vehicles.chassis_number, vehicles.engine_number,
                      vehicles.vehicle_type, vehicles.status as vehicle_status,
                      financial_documents.reference_number as invoice_reference,
                      financial_documents.issue_date as invoice_issue_date,
                      financial_documents.warranty_period as invoice_warranty_period,
                      users.id as staff_user_id, users.first_name as staff_first_name, users.last_name as staff_last_name')
            ->join('clients', 'clients.id = aftersales_request.customer_id', 'left')
            ->join('vehicles', 'vehicles.id = aftersales_request.vehicle_id', 'left')
            ->join('financial_documents', 'financial_documents.id = aftersales_request.financial_document_id', 'left')
            ->join('users', 'users.id = aftersales_request.assigned_person', 'left')
            ->where('aftersales_request.hash_id', $hash)
            ->where('aftersales_request.deleted_at', null)
            ->get()
            ->getRowArray();
    }

    /**
     * Filtered list for the index page.
     */
    public function getCasesForList(array $filters = []): array
    {
        $builder = $this->buildListQuery($filters);
        return $builder->orderBy('aftersales_request.created_at', 'DESC')->get()->getResultArray();
    }

    /**
     * Filtered rows for exports (CSV / Excel / JSON).
     */
    public function getCasesForExport(array $hashIds = [], array $filters = []): array
    {
        $builder = $this->builder()
            ->select('aftersales_request.hash_id, aftersales_request.request_type,
                    aftersales_request.priority, aftersales_request.status, aftersales_request.created_at,
                    clients.title as customer_name, clients.phone as customer_phone,
                    vehicles.brand as vehicle_brand, vehicles.model as vehicle_model, vehicles.plate_number,
                    users.first_name as staff_first_name, users.last_name as staff_last_name')
            ->join('clients', 'clients.id = aftersales_request.customer_id', 'left')
            ->join('vehicles', 'vehicles.id = aftersales_request.vehicle_id', 'left')
            ->join('users', 'users.id = aftersales_request.assigned_person', 'left')
            ->where('aftersales_request.deleted_at', null);

        if (!empty($hashIds)) {
            $builder->whereIn('aftersales_request.hash_id', $hashIds);
        } else {
            $this->applyFilters($builder, $filters);
        }

        return $builder->orderBy('aftersales_request.created_at', 'DESC')->get()->getResultArray();
    }

    /**
     * Aggregated stats for the dashboard tiles.
     */
    public function getStats(): array
    {
        $allCases = $this->select('status, priority')->findAll();

        return [
            'total'       => count($allCases),
            'open'        => count(array_filter($allCases, fn($r) => $r->status === 'Open')),
            'in_progress' => count(array_filter($allCases, fn($r) => $r->status === 'In Progress')),
            'closed'      => count(array_filter($allCases, fn($r) => $r->status === 'Closed')),
            'urgent'      => count(array_filter($allCases, fn($r) => $r->priority === 'Urgent')),
        ];
    }

    /**
     * Generate a unique hash_id for new records.
     */
    public function generateUniqueHashId(): string
    {
        return bin2hex(random_bytes(9));
    }

    /**
     * Shared join + filter builder for the list view.
     */
    protected function buildListQuery(array $filters)
    {
        $builder = $this->builder()
            ->select('aftersales_request.id, aftersales_request.hash_id, aftersales_request.request_type,
                      aftersales_request.priority, aftersales_request.status, aftersales_request.created_at,
                      clients.title as customer_name, clients.phone as customer_phone,
                      vehicles.brand as vehicle_brand, vehicles.model as vehicle_model, vehicles.plate_number,
                      users.first_name as staff_first_name, users.last_name as staff_last_name')
            ->join('clients', 'clients.id = aftersales_request.customer_id', 'left')
            ->join('vehicles', 'vehicles.id = aftersales_request.vehicle_id', 'left')
            ->join('users', 'users.id = aftersales_request.assigned_person', 'left')
            ->where('aftersales_request.deleted_at', null);

        $this->applyFilters($builder, $filters);

        return $builder;
    }

    /**
     * Apply search + filter conditions to any builder.
     */
    protected function applyFilters($builder, array $filters): void
    {
        $search         = trim((string) ($filters['search'] ?? ''));
        $statusFilter   = $filters['status']   ?? null;
        $priorityFilter = $filters['priority'] ?? null;
        $typeFilter     = $filters['type']     ?? null;

        if ($search !== '') {
            $builder->groupStart()
                ->like('clients.title', $search)
                ->orLike('vehicles.plate_number', $search)
                ->orLike('aftersales_request.hash_id', $search)
                ->orLike('aftersales_request.description', $search)
                ->groupEnd();
        }
        if ($statusFilter)   $builder->where('aftersales_request.status', $statusFilter);
        if ($priorityFilter) $builder->where('aftersales_request.priority', $priorityFilter);
        if ($typeFilter)     $builder->where('aftersales_request.request_type', $typeFilter);
    }

    public function deleteMeta(array $data): array
    {
        if (!$data['purge']) {
            return $data;
        }

        $aftersale = $this->withDeleted()->find($data['id'][0]);

        if ($aftersale && method_exists($aftersale, 'allMeta') && !empty($aftersale->allMeta())) {
            $aftersale->deleteResourceMeta();
        }

        return $data;
    }
}