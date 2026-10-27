<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TirePolicyParameter;
use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

/** Data access for Tire Policy parameters. */
class TirePolicyParametersModel extends Model
{
    protected $table          = 'tire_policy_parameters';
    protected $primaryKey     = 'id';
    protected $returnType     = TirePolicyParameter::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'parameter_code',
        'parameter_name',
        'value_number',
        'value_text',
        'unit_id',
        'unit_name',
        'unit_symbol',
        'effective_date',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TirePolicyParameter
    {
        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<TirePolicyParameter> */
    public function getAllOrdered(): array
    {
        return $this
            ->select(
                'tire_policy_parameters.*, '
                . 'COALESCE(bsc_units.name, tire_policy_parameters.unit_name) AS current_unit_name, '
                . 'COALESCE(bsc_units.symbol, tire_policy_parameters.unit_symbol) AS current_unit_symbol',
                false
            )
            ->join(
                'bsc_units',
                'bsc_units.id = tire_policy_parameters.unit_id AND bsc_units.deleted_at IS NULL',
                'left',
                false
            )
            ->orderBy('parameter_code', 'ASC')
            ->findAll();
    }

    public function parameterCodeExists(string $code, ?int $exceptId = null): bool
    {
        $builder = $this->db->table($this->table)
            ->select('id')
            ->where('parameter_code', $code);

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }

    public function archiveVersion(TirePolicyParameter $parameter, ?int $changedBy): bool
    {
        return $this->db->table('tire_policy_parameter_history')->insert([
            'source_parameter_id' => $parameter->id,
            'parameter_code'      => $parameter->parameter_code,
            'parameter_name'      => $parameter->parameter_name,
            'value_number'        => $parameter->value_number,
            'value_text'          => $parameter->value_text,
            'unit_id'             => $parameter->unit_id,
            'unit_name'           => $parameter->unit_name,
            'unit_symbol'         => $parameter->unit_symbol,
            'effective_date'      => $parameter->effective_date,
            'description'         => $parameter->description,
            'is_active'           => $parameter->is_active ? 1 : 0,
            'changed_by'          => $changedBy,
            'changed_at'          => Time::now()->toDateTimeString(),
        ]) !== false;
    }
}
