<?php

namespace App\Modules\Qpmmetrics\Models;

use CodeIgniter\Model;

class QpmmeasurementsModel extends Model
{
    protected $table = "qpm_measurements";
    protected $primaryKey = "id";

    protected $returnType = \App\Modules\Qpmmetrics\Entities\Qpmmetric::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $qpmitemCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        "title",
        "measurement_date",
        "target_value",
        "actual_value",
        "measurement_unit",
        "deleted_at",
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deleted_at = "deleted_at";

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            "id" => [
                "rules" => "permit_empty|numeric",
            ],
            "title" => [
                "label" => lang("Qpmmetrics.title"),
                "rules" => "required",
            ],
            "target_value" => [
                "label" => lang("Qpmmetrics.target_value"),
                "rules" => "required",
            ],
            "actual_value" => [
                "label" => lang("Qpmmetrics.actual_value"),
                "rules" => "required",
            ],
        ];
    }

    /**
     * @param false|integer $metricId
     *
     * @return array|null
     */
    public function getMeasurementsByMetricId($metricId = 0)
    {
        $query = $this->db->query(
            "(SELECT qpm_measurements.id AS id, qpm_measurements.title AS title, departments.title AS dept_name, qpm_measurements.target_value AS target_value, qpm_measurements.actual_value AS actual_value, qpm_measurements.measurement_unit AS measurement_unit, qpm_measurements.updated_at AS updated_at, qpm_measurements.created_at AS created_at, CONCAT_WS(' ', users.first_name, users.last_name) AS evaluated_by FROM qpm_measurements INNER JOIN departments ON qpm_measurements.department_id = departments.id LEFT JOIN users ON qpm_measurements.user_id = users.id WHERE qpm_measurements.qpm_metric_id = $metricId ORDER BY qpm_measurements.user_id ASC )"
        );

        return $query->getResultArray();
    }
}
