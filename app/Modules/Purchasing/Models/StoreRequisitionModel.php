<?php

namespace App\Modules\Purchasing\Models;
use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class StoreRequisitionModel extends Model
{
    protected $table = 'store_requisitions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\StoreRequisition::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'hash_id',
        'reference_number',
        'request_date',
        'requested_by',
        'department_id',
        'requested_by_user_id',
        'approver_supervisor_id',
        'store_chief_id',
        'item_type',
        'notes',
        'approval_status',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    protected $validationRules = [
        'reference_number' =>
            'required|is_unique[store_requisitions.reference_number]',
        'request_date' => 'required|valid_date',
        'requested_by_user_id' => 'required|numeric',
        'department_id' => 'required|numeric',
        'item_type' =>
            'required|in_list[consumable,spare_parts,fixed_asset,electronics_appliances,building_materials,industrial_equipment,automotive_parts,equipment,service,other]',
        'approval_status' =>
            'required|in_list[draft,pending_supervisor,approved_by_supervisor,pending_procurement,approved_by_procurement,rejected,issued]',
    ];

    /**
     * Retrieve an sr by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the sr; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the sr to retrieve.
     * @return object|null The retrieved sr object or null if not found.
     */
    public function getSRsByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Fetches SR with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'request_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getSRsByFilters(array $filters = [])
    {
        $builder = $this->db
            ->table('store_requisitions as sr')
            ->select(
                '
                    sr.*,
                    u.first_name,
                    u.last_name,
                    d.title as dept_name, 
                    SUM(sri.quantity) AS sr_total
                                                            
                ',
            )
            ->join(
                'store_requisition_items as sri',
                'sri.store_requisition_id = sr.id',
                'left',
            )
            ->join('users as u', 'u.id = sr.requested_by_user_id', 'left')
            ->join('departments as d', 'd.id = sr.department_id', 'left');

        // Apply filters
        if (!empty($filters['start_date'])) {
            $builder->where('sr.request_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('sr.request_date <=', $filters['end_date']);
        }

        if (!empty($filters['dept_name'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['dept_name'])) {
                $builder->whereIn('d.title', $filters['dept_name']);
            } else {
                $builder->where('d.title', $filters['dept_name']);
            }
        }

        if (!empty($filters['approval_status'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['approval_status'])) {
                $builder->whereIn(
                    'sr.approval_status',
                    $filters['approval_status'],
                );
            } else {
                $builder->where(
                    'sr.approval_status',
                    $filters['approval_status'],
                );
            }
        }

        if (!empty($filters['item_search'])) {
            $search = $filters['item_search'];
            $builder
                ->groupStart()
                ->like('u.first_name', $search)
                ->orLike('u.last_name', $search)
                ->orLike('d.title', $search)
                ->orLike('sr.notes', $search)
                ->orLike('sr.approval_status', $search)
                ->orLike('sr.reference_number', $search)
                ->groupEnd();
        }

        $builder->groupBy('sr.id'); // Group by sr id
        // Default order
        $builder->orderBy('sr.request_date', 'DESC');

        return $builder->get()->getResult();
    }

    /**
     * Calculates the grand total amount for a specific SR.
     *
     * @param int $srId The ID of the goods receiving voucher.
     * @return float The calculated grand total amount.
     */
    public function getGrandTotalQuantity(int $srId): float
    {
        $builder = $this->db->table('store_requisition_items');

        $builder->select('SUM(quantity) AS grand_total');
        $builder->where('store_requisition_id', $srId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }

    /**
     * Retrieves all items linked to a specific SR.
     * Joins the main SR table to its items table.
     * @param int $srId The ID of the SR.
     * @return array List of SR items as objects with item_id and quantity properties.
     */
    public function getSRItems(int $srId)
    {
        // Fetch item ID and the required quantity from the junction table
        return $this->db
            ->table('store_requisition_items')
            ->select('item_id, quantity')
            ->where('store_requisition_id', $srId)
            ->get()
            ->getResult();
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
     * Get the latest reference number
     */
    public function getLatestReferenceNumber()
    {
        return $this->select('reference_number')
            ->orderBy('id', 'DESC')
            ->first();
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

    /**
     * Generates a unique and sequential reference number for purchasing documents (SR).
     *
     * The generated reference number follows the format: XXXXXXX
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type: 'store_requisitions'.
     * @return string The generated reference number, e.g., "0005051".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber(
        string $type = 'store_requisitions',
    ): string {
        $db = \Config\Database::connect();
        $referenceNumber = '';

        // Start transaction to lock the tracker table row
        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table('purchasing_number_tracker')
            ->where(['type' => $type])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table('purchasing_number_tracker')
                ->where(['type' => $type])
                ->update(['last_number' => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table('purchasing_number_tracker')->insert([
                'type' => $type,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            // If the transaction failed, throw an exception
            throw new RuntimeException(
                'Failed to generate reference number for type: ' . $type,
            );
        }

        // Determine the prefix based on the type
        $prefix = match ($type) {
            'store_requisitions' => 'SR',
            default => 'SR', // Defaults to SR for 'store_requisitions'
        };

        // Format the reference number (e.g., "0005051")
        $referenceNumber = sprintf('%07d', $newNumber);

        return $referenceNumber;
    }

    /**
     * Generate the next sequential reference number for a Store Requisition (SR) for the current year.
     *
     * The reference number follows the format: XXXXXXX
     * - PI: A fixed prefix indicating Store Requisition.
     * - YYYY: The current year.
     * - XXXXXXX: A 7-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "SR-2025-0005051").
     * @return string The next formatted reference number (e.g., "SR-2025-0005051").
     */

    public function generateNextReferenceNumber($lastReference)
    {
        // If there is no last reference, start from 1
        if (!$lastReference || !$lastReference->reference_number) {
            return sprintf('%07d', 1);
        }

        $lastReferenceNumber = $lastReference->reference_number;

        // Check if the reference number is already in the 7-digit format
        if (preg_match('/^\d{7}$/', $lastReferenceNumber)) {
            // It's already a 7-digit number, just increment it
            $lastNumber = (int) $lastReferenceNumber;
            $newNumber = $lastNumber + 1;
            return sprintf('%07d', $newNumber);
        }

        // Try to extract number from hyphen-separated format
        $lastParts = explode('-', $lastReferenceNumber);

        // If we have multiple parts, try to find the numeric part
        if (count($lastParts) > 1) {
            // Look for the numeric part (could be in different positions)
            foreach ($lastParts as $part) {
                if (is_numeric($part)) {
                    $lastNumber = (int) $part;
                    $newNumber = $lastNumber + 1;
                    return sprintf('%07d', $newNumber);
                }
            }
        } else {
            // If it's not hyphen-separated, try to extract the number directly
            if (is_numeric($lastReferenceNumber)) {
                $lastNumber = (int) $lastReferenceNumber;
                $newNumber = $lastNumber + 1;
                return sprintf('%07d', $newNumber);
            }
        }

        // Fallback: if nothing works, start from 1
        return sprintf('%07d', 1);
    }
}
