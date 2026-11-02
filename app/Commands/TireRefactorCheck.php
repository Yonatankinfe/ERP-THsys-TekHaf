<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Temporary verification of the Tire module refactor. */
final class TireRefactorCheck extends BaseCommand
{
    protected $group       = 'Tire';
    protected $name        = 'tire:refactor-check';
    protected $description = 'Renders every Tire partial and checks constants/CSS.';

    public function run(array $params)
    {
        $request = new \CodeIgniter\HTTP\IncomingRequest(
            config('App'),
            service('uri'),
            'php://input',
            new \CodeIgniter\HTTP\UserAgent()
        );
        \Config\Services::injectMock('request', $request);

        $policy    = service('tirePolicyService');
        $positions = service('tirePositionService');
        $locations = service('tireServiceLocationService');
        $brands    = service('tireBrandService');
        $cats      = service('tireBrandCategoryService');
        $specs     = service('tireSpecificationService');

        $parameter = $policy->all()[0] ?? null;
        $position  = $positions->all()[0] ?? null;
        $location  = $locations->all()[0] ?? null;
        $brand     = $brands->all()[0] ?? null;
        $category  = $cats->all()[0] ?? null;
        $spec      = $specs->all()[0] ?? null;

        $renders = [
            '_table' => ['parameters' => $policy->all(), 'canEdit' => true, 'canDelete' => true],
            '_form_modal' => ['parameter' => null, 'units' => $policy->unitsForSelect()],
            '_show_modal' => ['parameter' => $parameter],
            '_delete_modal' => ['parameter' => $parameter],
            '_position_table' => ['positions' => $positions->all(), 'canEdit' => true, 'canDelete' => true],
            '_position_form_modal' => ['position' => null],
            '_position_show_modal' => ['position' => $position],
            '_position_delete_modal' => ['position' => $position],
            '_service_locations_table' => ['serviceLocations' => $locations->all(), 'canEdit' => true, 'canDelete' => true],
            '_service_location_form_modal' => ['serviceLocation' => null],
            '_service_location_show_modal' => ['serviceLocation' => $location],
            '_service_location_delete_modal' => ['serviceLocation' => $location],
            '_brands_table' => ['brands' => $brands->all(), 'canEdit' => true, 'canDelete' => true],
            '_brand_form_modal' => ['brand' => null, 'categories' => $cats->forSelect()],
            '_brand_show_modal' => ['brand' => $brand],
            '_brand_delete_modal' => ['brand' => $brand],
            '_brand_categories_table' => ['categories' => $cats->all(), 'canEdit' => true, 'canDelete' => true],
            '_brand_category_form_modal' => ['category' => null, 'policyDefaults' => $cats->policyDefaultsForBasis('premium')],
            '_brand_category_show_modal' => ['category' => $category],
            '_brand_category_delete_modal' => ['category' => $category],
            '_specifications_table' => ['specifications' => $specs->all(), 'canEdit' => true, 'canDelete' => true],
            '_specification_form_modal' => [
                'specification'  => null,
                'brands'         => $brands->forSelect(),
                'items'          => $specs->itemOptions(),
                'policyDefaults' => $specs->policyDefaults(),
            ],
            '_specification_show_modal' => ['specification' => $spec],
            '_specification_delete_modal' => ['specification' => $spec],
        ];

        $failed = 0;
        foreach ($renders as $view => $data) {
            try {
                $html = view(\App\Modules\Tire\Constants\TireViews::PARTIALS . $view, $data);
                CLI::write(sprintf('  %-32s %6d bytes', $view, strlen($html)));
            } catch (\Throwable $e) {
                $failed++;
                CLI::write('  ' . $view . ' FAILED: ' . $e->getMessage());
            }
        }

        $cssDir = APPPATH . 'Modules/Tire/Views/settings/assets/css/';
        foreach (['policy.css', 'policy-components.css', 'policy-specifications.css'] as $file) {
            $lines = count(file($cssDir . $file, FILE_IGNORE_NEW_LINES));
            CLI::write(sprintf('  %-32s %4d lines%s', $file, $lines, $lines > 700 ? ' TOO LONG' : ''));
        }

        CLI::write('constants: ' . \App\Modules\Tire\Constants\TireAxleTypes::AXLE_TYPES[0]
            . ' / ' . \App\Modules\Tire\Constants\TirePositionTypes::SIDES[0]
            . ' / ' . \App\Modules\Tire\Constants\TireSpecificationTypes::TUBE_TYPES[0]
            . ' / ' . \App\Modules\Tire\Constants\TirePolicyBases::CUSTOM);
        CLI::write('views: ' . \App\Modules\Tire\Constants\TireViews::PARTIALS . '_table');
        CLI::write('failed renders: ' . $failed);
        CLI::write($failed === 0 ? 'OK' : 'FAILED');
    }
}
