<?php

namespace App\Modules\Qpmmetrics\Models;

use CodeIgniter\Model;

class QpmmeasurementsModel extends Model
{
    protected $table = 'qpm_measurements';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Qpmmetrics\Entities\Qpmmetric::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $qpmitemCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'title',
        'measurement_date',
        'target_value',
        'actual_value',
        'measurement_unit',
        'deleted_at',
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
            'title' => [
                'label' => lang('Qpmmetrics.title'),
                'rules' => 'required',
            ],
            'target_value' => [
                'label' => lang('Qpmmetrics.target_value'),
                'rules' => 'required',
            ],
            'actual_value' => [
                'label' => lang('Qpmmetrics.actual_value'),
                'rules' => 'required|min_length[10]',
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
            "(SELECT qpm_measurements.id AS id, qpm_measurements.title AS title, 
            departments.title AS dept_name, qpm_measurements.target_value AS target_value, 
            qpm_measurements.actual_value AS actual_value, 
            qpm_measurements.measurement_unit AS measurement_unit, 
            qpm_measurements.measurement_date AS measurement_date, 
            qpm_measurements.updated_at AS updated_at, 
            qpm_measurements.created_at AS created_at, 
            CONCAT_WS(' ', users.first_name, users.last_name) AS evaluated_by 
            FROM qpm_measurements 
            INNER JOIN departments ON qpm_measurements.department_id = departments.id 
            LEFT JOIN users ON qpm_measurements.user_id = users.id 
            WHERE qpm_measurements.qpm_metric_id = $metricId 
            ORDER BY qpm_measurements.user_id ASC, qpm_measurements.id ASC )",
        );

        return $query->getResultArray();
    }

    /**
     * @param false|array
     *
     * @return array|null
     */
    public function saveMeasurements($data)
    {
        $query = $this->db->table('qpm_measurements');
        $result = $query->insert($data);

        return true;
    }

    public function countMeasurement($metricId, $itemId, $departmentId, $userId)
    {
        $query = $this->db->query("
        (SELECT COUNT(id) AS measurement_item_count
        FROM qpm_measurements
        WHERE qpm_metric_id = $metricId AND 
        qpm_item_id = $itemId AND department_id = $departmentId AND 
        user_id = $userId
        )");

        $row = $query->getRow();
        return $row->measurement_item_count;
    }


    // Department performance by measurements
    public function getDepartmentAveragePerformanceByItem($metricId = 0)
    {
        // code...
        $query = $this->db->query(
            "(
        SELECT
        departments.title AS title,
        AVG(CASE WHEN qpm_measurements.qpm_item_id = 1 THEN qpm_measurements.actual_value END) AS question_1,
        AVG(CASE WHEN qpm_measurements.qpm_item_id = 2 THEN qpm_measurements.actual_value END) AS question_2,
        AVG(CASE WHEN qpm_measurements.qpm_item_id = 3 THEN qpm_measurements.actual_value END) AS question_3,
        AVG(CASE WHEN qpm_measurements.qpm_item_id = 4 THEN qpm_measurements.actual_value END) AS question_4,
        AVG(CASE WHEN qpm_measurements.qpm_item_id = 5 THEN qpm_measurements.actual_value END) AS question_5

        FROM
        departments
        INNER JOIN qpm_measurements ON departments.id = qpm_measurements.department_id
        WHERE qpm_measurements.qpm_metric_id = $metricId
        GROUP BY
        departments.title
        )",
        );

        return $query->getResultArray();
    }

    // Total average score (value) by department
    public function getTotalAverageScoreByDepartment($metricId = 0)
    {
        $query = $this->db->query("(

        SELECT averaged_data.department_id AS department_id, d.title As department_title, SUM(averaged_data.average_metric_value) AS total_average_score
        FROM (
        SELECT department_id, qpm_item_id, AVG(qpm_measurements.actual_value) AS average_metric_value
        FROM qpm_measurements  
        WHERE qpm_metric_id = $metricId
        GROUP BY department_id, qpm_item_id
        ) AS averaged_data
        INNER JOIN departments d ON d.id = averaged_data.department_id
        GROUP BY d.title, averaged_data.department_id)
        ");

        return $query->getResultArray();

    }
}
