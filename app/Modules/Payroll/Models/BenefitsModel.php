<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;

class BenefitsModel extends Model
{
    protected $table          = 'benefits';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'hash_id',
        'name',
        'description',
        'include_in',
        'sort_order',
        'status',
        'created_at',
        'updated_at',
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $beforeInsert = ['generateHashId'];

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[benefits.hash_id,id,{id}]',
            ],
            'name' => [
                'label' => 'Benefit',
                'rules' => 'required|max_length[255]|is_unique[benefits.name,id,{id}]',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty',
            ],
            'include_in' => [
                'label' => 'Include In',
                'rules' => 'permit_empty',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    protected function generateHashId(array $data)
    {
        if (empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(16));
        }

        return $data;
    }

    public function findByHashId(string $hashId)
    {
        return $this->where('deleted_at', null)->where('hash_id', $hashId)->first();
    }

    public function getActiveBenefits()
    {
        return $this->where('deleted_at', null)->where('status', 'Active')->findAll();
    }

    /**
     * Get associated benefit types for a benefit group
     */
    public function getItems(int $benefitId)
    {
        return $this->db->table('benefit_group_items')
            ->select('benefit_type_id')
            ->where('benefit_id', $benefitId)
            ->get()
            ->getResultArray();
    }

    /**
     * Save associated benefit types for a benefit group
     */
    public function saveItems(int $benefitId, array $itemIds)
    {
        $this->db->table('benefit_group_items')->where('benefit_id', $benefitId)->delete();

        if (empty($itemIds)) {
            return true;
        }

        $data = [];
        foreach ($itemIds as $itemId) {
            $data[] = [
                'benefit_id'      => $benefitId,
                'benefit_type_id' => $itemId,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
        }

        return $this->db->table('benefit_group_items')->insertBatch($data);
    }

    /**
     * Get sort orders for a benefit, keyed by report_type
     */
    public function getSortOrders(int $benefitId): array
    {
        $rows = $this->db->table('benefit_sort_orders')
            ->where('benefit_id', $benefitId)
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['report_type']] = $row['sort_order'] !== null ? (int) $row['sort_order'] : null;
        }
        return $result;
    }

    /**
     * Save sort orders for a benefit per report type.
     * $orders = ['payroll-sheet' => 2, 'income-tax' => 1, ...]
     */
    public function saveSortOrders(int $benefitId, array $orders): void
    {
        $now = date('Y-m-d H:i:s');

        foreach ($orders as $reportType => $sortOrder) {
            $sortOrder = ($sortOrder !== null && $sortOrder !== '') ? (int) $sortOrder : null;

            $existing = $this->db->table('benefit_sort_orders')
                ->where('benefit_id', $benefitId)
                ->where('report_type', $reportType)
                ->get()
                ->getRowArray();

            if ($existing) {
                $this->db->table('benefit_sort_orders')
                    ->where('benefit_id', $benefitId)
                    ->where('report_type', $reportType)
                    ->update(['sort_order' => $sortOrder, 'updated_at' => $now]);
            } else {
                $this->db->table('benefit_sort_orders')->insert([
                    'benefit_id'  => $benefitId,
                    'report_type' => $reportType,
                    'sort_order'  => $sortOrder,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }

        // Remove entries for report types no longer included
        if (! empty($orders)) {
            $this->db->table('benefit_sort_orders')
                ->where('benefit_id', $benefitId)
                ->whereNotIn('report_type', array_keys($orders))
                ->delete();
        }
    }

    /**
     * Get benefit groups for payroll display, ordered by per-report sort_order
     */
    public function getBenefitGroupsForPayroll()
    {
        return $this->db->table('benefits b')
            ->select('b.id, b.name, bso.sort_order')
            ->join('benefit_sort_orders bso', "bso.benefit_id = b.id AND bso.report_type = 'payroll-sheet'", 'left')
            ->where('b.deleted_at', null)
            ->orderBy('bso.sort_order IS NULL', 'ASC', false)
            ->orderBy('bso.sort_order', 'ASC')
            ->orderBy('b.name', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Get benefit groups filtered by inclusion tag, ordered by per-report sort_order
     */
    public function getGroupsByIncludeIn(string $tag, string $order = 'ASC'): array
    {
        return $this->db->table('benefits b')
            ->select('b.id, b.name, bso.sort_order')
            ->join('benefit_sort_orders bso', 'bso.benefit_id = b.id AND bso.report_type = ' . $this->db->escape($tag), 'left')
            ->where('b.deleted_at', null)
            ->where("FIND_IN_SET(" . $this->db->escape($tag) . ", b.include_in) >", 0)
            ->orderBy('bso.sort_order IS NULL', 'ASC', false)
            ->orderBy('bso.sort_order', 'ASC')
            ->orderBy('b.name', $order)
            ->get()
            ->getResult();
    }
}
