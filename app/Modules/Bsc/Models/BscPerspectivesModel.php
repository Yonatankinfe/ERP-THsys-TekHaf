<?php

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Perspective;
use CodeIgniter\Model;

class BscPerspectivesModel extends Model
{
    protected $table          = 'bsc_perspectives';
    protected $primaryKey     = 'id';
    protected $returnType     = Perspective::class; // default array
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name',
        'code',
        'description',
        'weight',
        'sort_order',
        'color',
        'icon',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public $validationRules   = [];
    protected $allowCallbacks = true;

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'name' => [
                'rules' => 'required|max_length[100]',
            ],
            'code' => [
                // {id} lets update() skip the current row when checking uniqueness
                'rules' => 'required|max_length[20]|is_unique[bsc_perspectives.code,id,{id}]',
            ],
            'weight' => [
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'sort_order' => [
                'rules' => 'permit_empty|integer',
            ],
            'is_active' => [
                'rules' => 'permit_empty|in_list[0,1]',
            ],
        ];
    }

    /**
     * Get all active perspectives, ordered for display
     *
     * @return array|Perspective[]
     */
    public function getActivePerspectives()
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }

     /**
     * Get the next available sort_order value.
     */
    public function getNextSortOrder(): int
    {
        $max = $this->selectMax('sort_order')->first();
        return ($max && isset($max->sort_order)) ? (int) $max->sort_order + 1 : 1;
    }

    /**
     * Get a single perspective by its unique code (e.g. FIN, CUST, PROC, LEARN)
     *
     * @param string $code
     * @return object|Perspective|null
     */
    public function getByCode($code)
    {
        return $this->where('code', $code)->first();
    }

    /**
     * Get every perspective (active + inactive), ordered for display
     *
     * @return array|Perspective[]
     */
    public function getAllOrdered()
    {
        return $this->orderBy('sort_order', 'ASC')->findAll();
    }

    /**
     * Sum the weight of all active perspectives.
     * Handy for validating that active perspectives total 100%.
     *
     * @return float
     */
    public function getTotalActiveWeight()
    {
        $result = $this->selectSum('weight')
            ->where('is_active', 1)
            ->first();

        return (float) ($result->weight ?? 0);
    }

    /**
     * Flip is_active on/off for a perspective
     *
     * @param int $id
     * @param int|null $userId
     * @return bool
     */
    public function toggleActive($id, $userId = null)
    {
        $perspective = $this->find($id);

        if (!$perspective) {
            return false;
        }

        $perspective->is_active = $perspective->is_active ? 0 : 1;

        if ($userId !== null) {
            $perspective->updated_by = $userId;
        }

        return $this->save($perspective);
    }

    /**
     * Persist a new sort order given an ordered array of IDs
     * (e.g. from a drag-and-drop reorder in the UI)
     *
     * @param array $orderedIds IDs in the desired sequence
     * @return bool
     */
    public function reorder(array $orderedIds)
    {
        $this->db->transStart();

        foreach ($orderedIds as $index => $id) {
            $this->update($id, ['sort_order' => $index]);
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }
}