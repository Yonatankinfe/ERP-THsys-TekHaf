<?php

namespace App\Modules\Branches\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class BranchesFilter extends BranchesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Branches
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Branches.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Branches.labelArticles'), 'Branch' => lang('Branches.labelBranches'), 'News' => lang('Branches.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Branches.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Branches.labelDay'),
                    2     => '2 ' . lang('Branches.labelDays'),
                    3     => '3 ' . lang('Branches.labelDays'),
                    7     => '1 ' . lang('Branches.labelWeek'),
                    14    => '2 ' . lang('Branches.labelWeeks'),
                    30    => '1 ' . lang('Branches.labelMonth'),
                    90    => '3 ' . lang('Branches.labelMonths'),
                    180   => '6 ' . lang('Branches.labelMonths'),
                    365   => '1 ' . lang('Branches.labelYear'),
                    'all' => lang('Branches.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return BranchesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('branches.*');

    

        if (
            isset($params['created_at'])
            && ! empty($params['created_at'])
            && $params['created_at'] !== 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }

        return $this;
    }
}
