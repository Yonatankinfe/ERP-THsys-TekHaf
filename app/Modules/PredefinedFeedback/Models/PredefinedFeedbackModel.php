<?php

namespace App\Modules\PredefinedFeedback\Models;

use CodeIgniter\Model;

class PredefinedFeedbackModel extends Model
{
    protected $table = 'predefined_feedback';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\PredefinedFeedback\Entities\PredefinedFeedback::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $feedbackEvent = [];
    public $feedbackEventKeys = [];

    public $predefinedFeedbackCategories = [];
    public $categoriesKeys = [];
    
    public $feedbackActive = [];
    public $feedbackActiveKeys = [];

    protected $allowedFields = [
        'hash_id',
        'event',
        'category',
        'feedback_text',
        'active',
        'position',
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

        // feedback active
        $this->feedbackActive = [
            '1' => 'Yes',
            '0' => 'No',
        ];

        $this->feedbackActiveKeys = implode(
            ',',
            array_keys($this->feedbackActive),
        );

        // feedback event
        $this->feedbackEvent = [
            'postsales' => lang('PredefinedFeedback.labelPostSales'),
            'aftersales' => lang('PredefinedFeedback.labelAfterSales'),            
            
        ];

        $this->feedbackEventKeys = implode(
            ',',
            array_keys($this->feedbackEvent),
        );

        // feedback categories
        $this->predefinedFeedbackCategories = [
            'positive' => lang('PredefinedFeedback.labelPositive'),
            'neutral' => lang('PredefinedFeedback.labelNeutral'),
            'negative' => lang('PredefinedFeedback.labelNegative'),
            'other' => lang('PredefinedFeedback.labelOther'),
        ];

        $this->categoriesKeys = implode(
            ',',
            array_keys($this->predefinedFeedbackCategories),
        );

        // validation rule
        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'feedback_text' => [
                'label' => lang('PredefinedFeedback.feedbackText'),
                'rules' => 'required|min_length[10]|max_length[250]',
            ],

            'event' => [
                'label' => lang('PredefinedFeedback.event'),
                'rules' => 'required|in_list[' . $this->feedbackEventKeys . ']',
            ],

            'category' => [
                'label' => lang('PredefinedFeedback.category'),
                'rules' => 'required|in_list[' . $this->categoriesKeys . ']',
            ],
            'active' => [
                'label' => lang('PredefinedFeedback.active'),
                'rules' =>
                    'required|in_list[' . $this->feedbackActiveKeys . ']',
            ],

            'position' => [
                'label' => lang('PredefinedFeedback.position'),
                'rules' => 'required',
            ],
        ];
    }
}
