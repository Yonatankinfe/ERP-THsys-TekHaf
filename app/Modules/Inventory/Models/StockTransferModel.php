<?php

namespace App\Modules\Inventory\Models;

use CodeIgniter\Model;

class StockTransferModel extends Model
{
    protected $table = 'stock_transfer_vouchers';
    protected $primaryKey = 'id';
    protected $returnType = \App\Modules\Inventory\Entities\StockTransfer::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'hash_id',
        'reference_number',
        'transfer_type',
        'transfer_date',
        'status',
        'priority',
        'source_entity_type',
        'source_entity_id',
        'source_department',
        'destination_entity_type',
        'destination_entity_id',
        'destination_department',
        'raised_by_user_id',
        'approved_by_user_id',
        'completed_by_user_id',
        'purpose',
        'approved_at',
        'completed_at',
    ];


    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];



    /**
     * Finds and returns all line items for a given STV ID.
     * This will be used in the controller's approval method.
     *
     * @param int $stvId
     * @return object
     */
    public function getTransferItems(int $stvId)
    {
        return $this->db
            ->table('stock_transfer_items')
            ->where('stv_id', $stvId)
            ->get()
            ->getResult();
    }


    /**
     * Retrieve an stv by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the stv; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the stv to retrieve.
     * @return object|null The retrieved stv object or null if not found.
     */
    public function getSTVsByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }


    /**
     * Calculates the grand total amount for a specific STV.
     *
     * @param int $sivId The ID of the stock transfer voucher.
     * @return float The calculated grand total amount.
     */
    public function getGrandTotalQuantity(int $stvId): float
    {
        $builder = $this->db->table('stock_transfer_items');

        $builder->select('SUM(quantity) AS grand_total');
        $builder->where('stv_id', $stvId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }    




    /**
     * Fetches SIV with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'issue_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getSTVsByFilters(array $filters = [])
    {
        $builder = $this->db
            ->table('stock_transfer_vouchers as stv')
            ->select('stv.*, d.title as dept_name, SUM(stvi.quantity) AS stv_total')
            ->join('stock_transfer_items as stvi', 'stvi.stv_id = stv.id', 'left')
            ->join('departments as d', 'd.id = stv.source_entity_id', 'left')
            ->join('users as u', 'u.id = stv.raised_by_user_id', 'left');

        // Apply filters
        if (!empty($filters['start_date'])) {
            $builder->where('stv.transfer_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('stv.transfer_date <=', $filters['end_date']);
        }

        if (!empty($filters['source_department_name'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['source_department_name'])) {
                $builder->whereIn('stv.source_entity_id', $filters['source_department_name']);
            } else {
                $builder->where('stv.source_entity_id', $filters['source_department_name']);
            }
        }       


        if (!empty($filters['destination_department_name'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['destination_department_name'])) {
                $builder->whereIn('stv.destination_entity_id', $filters['destination_department_name']);
            } else {
                $builder->where('stv.destination_entity_id', $filters['destination_department_name']);
            }
        }           

        if (!empty($filters['approval_status'])) {
            // Allow multiple types if passed as an array
            if (is_array($filters['approval_status'])) {
                $builder->whereIn('stv.status', $filters['approval_status']);
            } else {
                $builder->where('stv.status', $filters['approval_status']);
            }
        }        

        if (!empty($filters['item_search'])) {
            $builder
                ->groupStart()
                ->like('u.first_name', $filters['item_search'])
                ->orLike('u.last_name', $filters['item_search'])
                ->orLike('d.title', $filters['item_search'])
                ->orLike('stv.reference_number', $filters['item_search'])
                ->orLike('stv.priority', $filters['item_search'])
                ->groupEnd();
        }

        $builder->groupBy('stv.id'); // Group by stv.id
        // Default order
        $builder->orderBy('stv.transfer_date', 'DESC');

        return $builder->get()->getResult();
    }



    /**
     * Retrieves all source department of stock transfer.
     *
     */
    public function getSourceDepartmentsForFilters()
    {
        return $this->db->table('stock_transfer_vouchers stv')
            ->distinct()
            ->select('stv.source_entity_id as source_id, d.title as dept_name')
            ->join('departments d', 'd.id = stv.source_entity_id', 'left')
            ->where('stv.source_entity_id IS NOT NULL')
            ->orderBy('d.title', 'ASC')
            ->get()
            ->getResult();
    }  


    /**
     * Retrieves all source department of stock transfer.
     *
     */
    public function getDestinationDepartmentsForFilters()
    {
        return $this->db->table('stock_transfer_vouchers stv')
            ->distinct()
            ->select('stv.destination_entity_id as destination_id, d.title as dept_name')
            ->join('departments d', 'd.id = stv.destination_entity_id', 'left')
            ->where('stv.destination_entity_id IS NOT NULL')
            ->orderBy('d.title', 'ASC')
            ->get()
            ->getResult();
    }      



    /**
     * Get last reference number
     */
    public function getLastReferenceNumber()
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
     * Generates a unique and sequential reference number for inventory such as Stock Transfer Voucher.
     *
     * The generated reference number follows the format: PREFIX-YYYY-XXXX
     * - PREFIX: "STV" for Stock Transfer Voucher.
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number that resets every year per document type.
     *
     * The method:
     * - Checks if there is already a number tracker entry for the given type and year.
     * - If found, it increments the last used number and updates the tracker.
     * - If not found, it initializes a new entry starting with 0001.
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type, either 'stock_transfer_vouchers'. Defaults to 'stock_transfer_vouchers'.
     * @return string The generated reference number, e.g., "STV-2025-0003".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber($type = 'stock_transfer_vouchers')
    {
        $db = \Config\Database::connect();
        $currentYear = date('Y');
        $voucherNumber = '';

        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table('inventory_number_tracker')
            ->where(['type' => $type, 'year' => $currentYear])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table('inventory_number_tracker')
                ->where(['type' => $type, 'year' => $currentYear])
                ->update(['last_number' => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table('inventory_number_tracker')->insert([
                'type' => $type,
                'year' => $currentYear,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to generate reference number.');
        }

        // Format the reference number (e.g., "STV-2024-0001")
        $prefix = $type === 'stock_transfer_vouchers' ? 'STV' : 'STV';
        $voucherNumber = sprintf(
            '%s-%d-%04d',
            $prefix,
            $currentYear,
            $newNumber,
        );

        return $voucherNumber;
    }

    /**
     * Generate the next sequential reference number for a Stock Transfer Voucher (STV) for the current year.
     *
     * The reference number follows the format: STV-YYYY-XXXX
     * - STV: A fixed prefix indicating Stock Transfer Voucher.
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "STV-2025-0032").
     * @return string The next formatted reference number (e.g., "STV-2025-0033").
     */

    public function generateNextReferenceNumber($lastReference)
    {
        $currentYear = date('Y');
        $voucherPrefix = 'STV'; // Prefix for Stock Transfer Voucher (e.g., "STV")

        // If there is a last voucher, extract its number
        if ($lastReference) {
            $lastReferenceNumber = $lastReference->reference_number;

            // Extract the numeric part after the year prefix
            $lastParts = explode('-', $lastReferenceNumber);

            // Check if last number is valid and in the same year
            if (count($lastParts) === 3 && $lastParts[1] == $currentYear) {
                $lastNumber = (int) $lastParts[2];
            } else {
                $lastNumber = 0; // If it's the first voucher of the year
            }
        } else {
            $lastNumber = 0; // No invoices yet, start from 0
        }

        // Increment the last number by 1
        $newNumber = $lastNumber + 1;

        // Generate the new voucher number
        return sprintf('%s-%d-%04d', $voucherPrefix, $currentYear, $newNumber);
    }
}
