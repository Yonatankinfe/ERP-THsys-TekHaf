


<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class SuccessionRulesModel extends Model
{
    protected $table          = 'succession_rules';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id', 'from_position_id', 'to_position_id', 'rule_name',
        'minimum_years_in_position', 'minimum_performance_rating', 
        'description', 'is_active', 'created_by'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'from_position_id' => 'required|integer',
        'to_position_id' => 'required|integer',
        'rule_name' => 'required|string|min_length[2]|max_length[255]',
        'minimum_years_in_position' => 'permit_empty|integer|greater_than_equal_to[0]',
        'minimum_performance_rating' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[5]'
    ];

    protected $validationMessages = [
        'from_position_id' => [
            'required' => 'Source position is required',
            'integer' => 'Source position must be a valid ID'
        ],
        'to_position_id' => [
            'required' => 'Target position is required',
            'integer' => 'Target position must be a valid ID'
        ],
        'rule_name' => [
            'required' => 'Rule name is required',
            'min_length' => 'Rule name must be at least 2 characters long'
        ]
    ];

    protected $beforeInsert = ['generateHashId'];

    protected function generateHashId(array $data)
    {
        if (!isset($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(9));
        }
        return $data;
    }

    /**
     * Get all active succession rules with position details
     */
    public function getActiveRulesWithPositions()
    {
        return $this->select('succession_rules.*, 
                            from_pos.title as from_position_title,
                            to_pos.title as to_position_title')
                    ->join('positions as from_pos', 'from_pos.id = succession_rules.from_position_id')
                    ->join('positions as to_pos', 'to_pos.id = succession_rules.to_position_id')
                    ->where('succession_rules.is_active', 1)
                    ->where('from_pos.is_active', 1)
                    ->where('to_pos.is_active', 1)
                    ->orderBy('succession_rules.rule_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get succession rule by hash ID
     */
    public function getByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get succession rules by hash ID with position details
     */
    public function getByHashIdWithPositions($hashId)
    {
        return $this->select('succession_rules.*, 
                            from_pos.title as from_position_title,
                            to_pos.title as to_position_title')
                    ->join('positions as from_pos', 'from_pos.id = succession_rules.from_position_id')
                    ->join('positions as to_pos', 'to_pos.id = succession_rules.to_position_id')
                    ->where('succession_rules.hash_id', $hashId)
                    ->first();
    }

    /**
     * Check if a succession rule already exists between two positions
     */
    public function ruleExists($fromPositionId, $toPositionId, $excludeId = null)
    {
        $builder = $this->where('from_position_id', $fromPositionId)
                        ->where('to_position_id', $toPositionId);
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        return $builder->first() !== null;
    }
}