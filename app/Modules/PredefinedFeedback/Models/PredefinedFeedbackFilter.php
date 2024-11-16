<?php

namespace App\Modules\PredefinedFeedback\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class PredefinedFeedbackFilter extends PredefinedFeedbackModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Pages
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            
            'created_at' => [
                'title'   => lang('PredefinedFeedback.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('PredefinedFeedback.labelDay'),
                    2   => '2 ' . lang('PredefinedFeedback.labelDays'),
                    3   => '3 ' . lang('PredefinedFeedback.labelDays'),
                    7   => '1 ' . lang('PredefinedFeedback.labelWeek'),
                    14  => '2 ' . lang('PredefinedFeedback.labelWeeks'),
                    30  => '1 ' . lang('PredefinedFeedback.labelMonth'),
                    90  => '3 ' . lang('PredefinedFeedback.labelMonths'),
                    180 => '6 ' . lang('PredefinedFeedback.labelMonths'),
                    365 => '1 ' . lang('PredefinedFeedback.labelYear'),
                    'all' => lang('PredefinedFeedback.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return ItemFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('predefined_feedback.*');

       

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('feedback_text', 'asc');
        return $this;
    }
}
