<?php
namespace App\Modules\Purchasing\Models;
use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class PurchaseRequisitionModel extends Model
{
    protected $table = 'purchase_requisitions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\PurchaseRequisition::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'hash_id',
        'reference_number',
        'request_date',
        'requested_by',
        'department_id',
        'store_requisition_id',
        'item_type',
        'sourcing_type',
        'priority',
        'approval_status',
        'purpose',
        'notes',
        'approved_by',
        'approved_at',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Callbacks to generate the requisition number (no need for now)
    //protected $beforeInsert = ['generateRequisitionNumber'];

    // consumable,spare_parts,fixed_asset,electronics_appliances,building_materials,industrial_equipment,automotive_parts,equipment,service,other

    protected $validationRules = [
        'reference_number' =>
            'required|is_unique[purchase_requisitions.reference_number]',
        'request_date' => 'required|valid_date',
        'requested_by' => 'required|numeric',
        'department_id' => 'required|numeric',
        'store_requisition_id' => 'permit_empty|numeric',
        'item_type' =>
            'required|in_list[consumable,spare_parts,fixed_asset,electronics_appliances,building_materials,industrial_equipment,automotive_parts,equipment,service,other]',
        'sourcing_type' => 'required|in_list[local,foreign]',
        'priority' => 'required|in_list[low,normal,urgent,top_urgent]',
        'approval_status' => 'required|in_list[draft,pending,approved,rejected,converted_to_po]',
    ];

    /**
     *
     *
     */
    public function getRequisitions($conditions = [])
    {
        $builder = $this->db->table('purchase_requisitions pr');
        $builder->select(
            'pr.*, u.username as requester, d.title as department',
        );
        $builder->join('users u', 'u.id = pr.requested_by');
        $builder->join('departments d', 'd.id = pr.department_id');

        if (!empty($conditions)) {
            $builder->where($conditions);
        }

        //return $builder->get()->getResultArray();
        return $builder->get()->getResult();
    }

    /**
     *
     *
     */
    public function getRequisitionWithItems($id)
    {
        $requisition = $this->find($id);
        if (!$requisition) {
            return null;
        }

        $items = $this->db
            ->table('purchase_requisition_items pri')
            ->select(
                'pri.*, 
                CASE 
                    WHEN pri.item_type = "raw_material" THEN rm.name
                    WHEN pri.item_type = "finished_goods" THEN i.title
                    ELSE pri.specifications
                END as item_name,
                CASE 
                    WHEN pri.item_type = "raw_material" THEN rm.code
                    WHEN pri.item_type = "finished_goods" THEN i.code
                    ELSE ""
                END as item_code',
            )
            ->join(
                'raw_materials rm',
                'rm.id = pri.item_id AND pri.item_type = "raw_material"',
                'left',
            )
            ->join(
                'items i',
                'i.id = pri.item_id AND pri.item_type = "finished_goods"',
                'left',
            )
            ->where('pri.purchase_requisition_id', $id)
            ->get()
            ->getResultArray();

        $requisition['items'] = $items;
        return $requisition;
    }

    /**
     * Automatically generates a unique requisition number before a new record is inserted.
     * Format: PR-YYYY-MM-0001
     */

    protected function generateRequisitionNumber(array $data)
    {
        $yearMonth = date('Y-m');
        $prefix = 'PR-' . $yearMonth . '-';

        // Find the last requisition number for the current month
        $lastRequisition = $this->select('reference_number')
            ->like('reference_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $number = 1;
        if ($lastRequisition) {
            $lastNumber = explode('-', $lastRequisition->reference_number);
            $number = intval(end($lastNumber)) + 1;
        }

        $data['data']['reference_number'] = $prefix . sprintf('%04d', $number);
        $data['data']['approval_status'] = 'draft'; // Set default status

        return $data;
    }

    /**
     * Retrieve an requisition by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the requisition; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the requisition to retrieve.
     * @return object|null The retrieved requisition object or null if not found.
     */
    public function getRequisitionsByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'request_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getRequisitionsByFilters(array $filters = [])
    {
        $builder = $this->db
            ->table('purchase_requisitions as pr')
            ->select(
                '
                                pr.*,
                                u.first_name,
                                u.last_name,
                                CONCAT(u.first_name, " " , u.last_name) AS full_name,
                                d.title as dept_name                                                           
                                                            
                            ',
            )
            ->join(
                'purchase_requisition_items as pri',
                'pri.purchase_requisition_id = pr.id',
            )
            ->join('users as u', 'u.id = pr.requested_by')
            ->join('departments as d', 'd.id = pr.department_id');

        // Apply filters
        if (!empty($filters['start_date'])) {
            $builder->where('pr.request_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('pr.request_date <=', $filters['end_date']);
        }

        if (!empty($filters['priority'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['priority'])) {
                $builder->whereIn('pr.priority', $filters['priority']);
            } else {
                $builder->where('pr.priority', $filters['priority']);
            }
        }

        if (!empty($filters['approval_status'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['approval_status'])) {
                $builder->whereIn(
                    'pr.approval_status',
                    $filters['approval_status'],
                );
            } else {
                $builder->where(
                    'pr.approval_status',
                    $filters['approval_status'],
                );
            }
        }

        if (!empty($filters['item_search'])) {
            $builder
                ->groupStart()
                ->like('u.first_name', $filters['item_search'])
                ->orLike('u.last_name', $filters['item_search'])
                ->orLike('d.title', $filters['item_search'])
                ->groupEnd();
        }

        $builder->groupBy('purchase_requisition_id'); // Group by purchase_requisition_id
        // Default order
        $builder->orderBy('pr.request_date', 'DESC');

        return $builder->get()->getResult();
    }

    /**
     * Calculates the total monetary value of all issued inventory within a date range.
     * Assumes you have a `inventory_transactions` table and an `items` table.
     * `transaction_type` should be 'sale',.
     *
     * @param string $startDate
     * @param string $endDate
     * @return float The total value.
     */
    public function getTotalRequestedQuantity(
        string $startDate,
        string $endDate,
    ): int {
        $builder = $this->db->table('purchase_requisitions as requisitions');

        $builder->select(
            'COUNT(requisitions.id) as total_requested_quantity',
            false,
        );
        $builder->where('requisitions.request_date >=', $startDate);
        $builder->where('requisitions.request_date <=', $endDate);

        $query = $builder->get();
        $result = $query->getRow();

        return $result->total_issued_value ?? 0;
    }


    /**
     * Gets the count of requisitions created today.
     */
    public function getRequisitionsToday(): int
    {
        $today = Time::today()->toDateString();

        return $this->where('DATE(request_date)', $today)->countAllResults();
    }

    /**
     * Gets the count of requisitions created in the last 7 days.
     */
    public function getRequisitionsLast7Days(): int
    {
        $sevenDaysAgo = Time::now()->subDays(7)->toDateString();

        return $this->where(
            'DATE(request_date) >=',
            $sevenDaysAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of requisitions created in the last 30 days.
     */
    public function getRequisitionsLast30Days(): int
    {
        $thirtyDaysAgo = Time::now()->subDays(30)->toDateString();

        return $this->where(
            'DATE(request_date) >=',
            $thirtyDaysAgo,
        )->countAllResults();
    }

    

    /**
     * Gets a list of requisitions formatted for a select dropdown.
     *
     * @return array An associative array of requisition IDs and their reference numbers.
     */
    public function getRequisitionsForSelect()
    {
        // Fetch all requisitions and order them by the 'reference_number' column in ascending order.
        $requisitions = $this->orderBy('reference_number', 'DESC')->findAll();

        $requisitionsForSelect = [];
        foreach ($requisitions as $requisition) {
            $requisitionsForSelect[$requisition->id] =
                $requisition->reference_number;
        }

        return $requisitionsForSelect;
    }

    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }



}
