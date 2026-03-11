<?php

namespace App\Modules\Payroll;

use App\Modules\Payroll\Models\PayrollModel;
use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;
use Bonfire\Widgets\Types\Charts\ChartsItem;
use Bonfire\Widgets\Types\Stats\StatsItem;

class Module extends BaseModule
{
    public function initAdmin()
    {
        $sidebar = service('menus');

        $payrollCollection = $sidebar
            ->menu('sidebar')
            ->createCollection('payroll', 'Payroll')
            ->setFontAwesomeIcon('fas fa-money-check-alt')
            ->setCollapsible()
            ->setWeight(1);

        $payrollCollection->addItem(
            new MenuItem([
                'title' => lang('PayrollPeriods.payrollPeriodsTitle'),
                'url' => ADMIN_AREA . '/payroll/periods',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Payroll Reports',
                'url' => ADMIN_AREA . '/payroll/reports',
                'permission' => 'payroll.view',
            ]),
        );
        /*
        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Work Entries',
                'url' => ADMIN_AREA . '/payroll/work-entries',
                'permission' => 'payroll.view',
            ]),
        );
        */

       /* $sidebar
            ->menu('sidebar')
            ->collection('content')
            ->addItem(
                new MenuItem([
                    'title' => 'Work Entries',
                    'url' => ADMIN_AREA . '/payroll/work-entries',
                    'fontAwesomeIcon' => 'fas fa-calendar-check',
                    'permission' => 'payroll.list',
                ]),
            );
            */

        // Work Entries
        $workEntries    = new MenuItem([
            'title'           => 'Work Entries',
            'namedRoute'      => 'payroll-work-entries-list',
            'fontAwesomeIcon' => 'fas fa-calendar-check',
            'permission'      => 'payroll.list',
        ]);        
        $sidebar->menu('sidebar')->collection('content')->addItem($workEntries);           


        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Banks',
                'url' => ADMIN_AREA . '/payroll/banks',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Vehicles',
                'url' => ADMIN_AREA . '/payroll/vehicles',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Medical Excess',
                'url' => ADMIN_AREA . '/payroll/medical-excess',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Income Tax Rules',
                'url' => ADMIN_AREA . '/payroll/income-tax-rules',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Loans',
                'url' => ADMIN_AREA . '/loans',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Benefit Types',
                'url' => ADMIN_AREA . '/payroll/benefit-types',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Deduction Types',
                'url' => ADMIN_AREA . '/payroll/deduction-types',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Provident Fund Plans',
                'url' => ADMIN_AREA . '/payroll/provident-fund-plans',
                'permission' => 'payroll.view',
            ]),
        );

        $payrollCollection->addItem(
            new MenuItem([
                'title' => 'Pension Rules',
                'url' => ADMIN_AREA . '/payroll/pension-rules',
                'permission' => 'payroll.view',
            ]),
        );

        $widgets = service('widgets');

        $statsItem = new StatsItem([
            'bgColor' => 'bg-green',
            'title' => lang('Payroll.payrollTitle'),
            'id' => 'payrollCount2347',
            'url' => ADMIN_AREA . '/payroll',
            'faIcon' => 'fas fa-money-check-alt',
        ]);
        $statsItem->addValue('payroll');
        $widgets->widget('stats')->collection('stats')->addItem($statsItem);
    }
}