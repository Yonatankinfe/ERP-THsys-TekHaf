<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'id';
    protected $returnType = \App\Modules\Purchasing\Entities\Supplier::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'hash_id',
        'user_id',
        'region_id',
        'name',
        'tin',
        'vat',
        'contact_person',
        'phone',
        'phone_secondary',
        'position',
        'primary_email',
        'secondary_email',
        'web',
        'address',
        'city',
        'sub_city',
        'place',
        'zone',
        'wereda',
        'kebele',
        'house_number',
        'lead_time_days',
        'minimum_order_quantity',
        'notes',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'name' => [
                'label' => lang('Purchasing.labelSupplierName'),
                'rules' =>
                    'trim|required|min_length[4]|max_length[250]|is_unique[suppliers.name,id,{id}]',
            ],
            'tin' => [
                'label' => lang('Purchasing.labelTin'),
                'rules' =>
                    'permit_empty|exact_length[10]|regex_match[/^[0-9]{10}$/]|is_unique[suppliers.tin,id,{id}]',
            ],
           
            'phone' => [
                'label' => lang('Purchasing.labelPhone'),
                'rules' => 'permit_empty|min_length[10]|max_length[16]',
            ],
             'primary_email' => [
                'label' => lang('Purchasing.labelEmailAddress'),
                'rules' => 'permit_empty|valid_email',
            ],
        ];
    }

    /**
     *
     *
     */
    public function checkDuplicate($column, $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);
        if ($id > 0) {
            $builder->where('id !=', $id);
        }
        $builder->where($column, trim($value), 'like');
        $result = $builder->countAllResults();
        return intval($result);
    }


    /**
     * Retrieve an supplier by its ID.
     *
     * This method queries the database to find a single record
     * that matches the provided ID. If found, it returns
     * the supplier; otherwise, it returns null.
     *
     * @param string $id The ID of the supplier to retrieve.
     * @return object|null The retrieved supplier object or null if not found.
     */
    public function getSupplierById(int $id)
    {
        
        return $this->find($id);
    }




    /**
     * Retrieve an supplier by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the supplier; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the supplier to retrieve.
     * @return object|null The retrieved supplier object or null if not found.
     */
    public function getSupplierByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Gets a list of suppliers formatted for a select dropdown.
     *
     * @return array An associative array of supplier IDs and their names.
     */
    public function getSuppliersForSelect()
    {
        // Fetch all suppliers and order them by the 'name' column in ascending order.
        $suppliers = $this->orderBy('name', 'ASC')->findAll();

        $suppliersForSelect = [];
        foreach ($suppliers as $supplier) {
            $suppliersForSelect[$supplier->id] = $supplier->name;
        }

        return $suppliersForSelect;
    }



    public function getActiveSuppliers()
    {
        return $this->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();
    }



    /**
     * Fetches suppliers with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'name', 'phone', 'email').
     * @return array Of objects representing supplier records.
     */
    public function getSuppliersByFilters(array $filters = [])
    {
        $builder = $this->db->table('suppliers as s')->select('s.*');

        // Apply filters
        if (!empty($filters['search'])) {
            $builder
                ->groupStart()
                ->like('s.name', $filters['search'])
                ->orLike('s.contact_person', $filters['search'])
                ->orLike('s.phone', $filters['search'])
                ->orLike('s.primary_email', $filters['search'])
                ->groupEnd();
        }

        // Default order
        $builder->orderBy('s.name', 'ASC');

        return $builder->get()->getResult();
    }

    /**
     * Gets the count of active suppliers.
     */
    public function getActiveSuppliersCount(): int
    {
        return $this->where('deleted_at', null)->countAllResults();
    }

    /**
     * Gets the count of inactive suppliers.
     */
    public function getInactiveSuppliersCount(): int
    {
        return $this->onlyDeleted()->countAllResults();
    }

    /**
     * Gets the count of suppliers created today.
     */
    public function getSuppliersToday(): int
    {
        $today = \CodeIgniter\I18n\Time::today()->toDateString();

        return $this->where('DATE(created_at)', $today)->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last 7 days.
     */
    public function getSuppliersLast7Days(): int
    {
        $sevenDaysAgo = \CodeIgniter\I18n\Time::now()
            ->subDays(7)
            ->toDateString();

        return $this->where(
            'DATE(created_at) >=',
            $sevenDaysAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last 30 days.
     */
    public function getSuppliersLast30Days(): int
    {
        $thirtyDaysAgo = \CodeIgniter\I18n\Time::now()
            ->subDays(30)
            ->toDateString();

        return $this->where(
            'DATE(created_at) >=',
            $thirtyDaysAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last 365 days.
     */
    public function getSuppliersLast365Days(): int
    {
        $oneYearAgo = \CodeIgniter\I18n\Time::now()
            ->subDays(365)
            ->toDateString();

        return $this->where(
            'DATE(created_at) >=',
            $oneYearAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the current month.
     */
    public function getSuppliersCurrentMonth(): int
    {
        $currentMonth = \CodeIgniter\I18n\Time::now()->toDateString();

        return $this->where(
            'DATE_FORMAT(created_at, "%Y-%m") =',
            date('Y-m'),
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the current year.
     */
    public function getSuppliersCurrentYear(): int
    {
        return $this->where('YEAR(created_at)', date('Y'))->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last month.
     */
    public function getSuppliersLastMonth(): int
    {
        $lastMonth = \CodeIgniter\I18n\Time::now()
            ->subMonths(1)
            ->toDateString();

        return $this->where(
            'DATE_FORMAT(created_at, "%Y-%m") =',
            date('Y-m', strtotime($lastMonth)),
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last year.
     */
    public function getSuppliersLastYear(): int
    {
        $lastYear = \CodeIgniter\I18n\Time::now()->subYears(1)->toDateString();

        return $this->where(
            'YEAR(created_at)',
            date('Y', strtotime($lastYear)),
        )->countAllResults();
    }

    /**
     * Gets the count of all suppliers.
     */
    public function getAllSuppliersCount(): int
    {
        return $this->countAllResults();
    }

    /**
     * Gets the count of suppliers by status.
     *
     * @param string $status The status to filter by ('active', 'inactive').
     * @return int The count of suppliers with the specified status.
     */
    public function getSuppliersCountByStatus(string $status): int
    {
        if ($status === 'active') {
            return $this->where('deleted_at', null)->countAllResults();
        } elseif ($status === 'inactive') {
            return $this->onlyDeleted()->countAllResults();
        }
        return 0;
    }

    /**
     * Gets the count of suppliers by creation period.
     *
     * @param string $period The period to filter by ('today', 'last7days', 'last30days', 'last365days', 'currentmonth', 'currentyear', 'lastmonth', 'lastyear', 'all').
     * @return int The count of suppliers created within the specified period.
     */
    public function getSuppliersCountByPeriod(string $period): int
    {
        switch ($period) {
            case 'today':
                return $this->getSuppliersToday();
            case 'last7days':
                return $this->getSuppliersLast7Days();
            case 'last30days':
                return $this->getSuppliersLast30Days();
            case 'last365days':
                return $this->getSuppliersLast365Days();
            case 'currentmonth':
                return $this->getSuppliersCurrentMonth();
            case 'currentyear':
                return $this->getSuppliersCurrentYear();
            case 'lastmonth':
                return $this->getSuppliersLastMonth();
            case 'lastyear':
                return $this->getSuppliersLastYear();
            case 'all':
                return $this->getAllSuppliersCount();
            default:
                return 0;
        }
    }
}
