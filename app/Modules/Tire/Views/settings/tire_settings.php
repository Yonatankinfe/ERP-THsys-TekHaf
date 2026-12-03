<?php

use App\Modules\Tire\Constants\TirePolicyBases;
use App\Modules\Tire\Constants\TireViews;

$this->extend('master') ?>

<?php $this->section('main') ?>

<?php
$tireStyleSheets = [
    'policy.css',
    'policy-components.css',
    'policy-specifications.css',
];
$tirePartialViews = TireViews::PARTIALS;
?>
<style>
<?php foreach ($tireStyleSheets as $styleSheet): ?>
<?= file_get_contents(APPPATH . 'Modules/Tire/Views/settings/assets/css/' . $styleSheet) ?>
<?php endforeach; ?>
</style>

<?php
$canViewPolicy    = $canViewPolicy ?? true;
$canViewPositions = $canViewPositions ?? false;
$canViewServiceLocations = $canViewServiceLocations ?? false;
$canEditServiceLocations = $canEditServiceLocations ?? false;
$canDeleteServiceLocations = $canDeleteServiceLocations ?? false;
$canViewBrandCategories = $canViewBrandCategories ?? false;
$canViewBrands = $canViewBrands ?? false;
$canViewSpecifications = $canViewSpecifications ?? false;
$visibleTabs = [];
if ($canViewPolicy) {
    $visibleTabs[] = 'policy';
}
if ($canViewPositions) {
    $visibleTabs[] = 'positions';
}
if ($canViewServiceLocations) {
    $visibleTabs[] = 'service-locations';
}
if ($canViewBrandCategories) {
    $visibleTabs[] = 'brand-categories';
}
if ($canViewBrands) {
    $visibleTabs[] = 'brands';
}
if ($canViewSpecifications) {
    $visibleTabs[] = 'specifications';
}
$activeTab = isset($activeTab) && in_array($activeTab, $visibleTabs, true)
    ? $activeTab
    : ($visibleTabs[0] ?? '');
?>
<div class="tire-policy-page">
<x-page-head>
    <h2><?= lang('Tire.tireTitle') ?></h2>
</x-page-head>

<x-admin-box>
    <ul class="nav nav-underline mb-4" id="tireSettingsTabs" role="tablist">
        <?php if ($canViewPolicy): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'policy' ? 'active ' : '' ?>fw-medium text-dark" id="tire-policy-tab" data-bs-toggle="tab"
                data-bs-target="#tire-policy-pane" type="button" role="tab"
                aria-controls="tire-policy-pane" aria-selected="<?= $activeTab === 'policy' ? 'true' : 'false' ?>">
                <i class="fas fa-sliders-h me-2 text-primary"></i>
                <?= lang('Tire.policyTab') ?>
            </button>
        </li>
        <?php endif; ?>
        <?php if ($canViewPositions): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeTab === 'positions' ? 'active ' : '' ?>fw-medium text-dark" id="tire-positions-tab" data-bs-toggle="tab"
                    data-bs-target="#tire-positions-pane" type="button" role="tab"
                    aria-controls="tire-positions-pane" aria-selected="<?= $activeTab === 'positions' ? 'true' : 'false' ?>">
                    <i class="fas fa-grip-lines-vertical me-2 text-primary"></i>
                    <?= lang('Tire.positionsTab') ?>
                </button>
            </li>
        <?php endif; ?>
        <?php if ($canViewServiceLocations): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeTab === 'service-locations' ? 'active ' : '' ?>fw-medium text-dark" id="tire-service-locations-tab" data-bs-toggle="tab"
                    data-bs-target="#tire-service-locations-pane" type="button" role="tab"
                    aria-controls="tire-service-locations-pane" aria-selected="<?= $activeTab === 'service-locations' ? 'true' : 'false' ?>">
                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                    <?= lang('Tire.serviceLocationsTab') ?>
                </button>
            </li>
        <?php endif; ?>
        <?php if ($canViewBrandCategories): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'brand-categories' ? 'active ' : '' ?>fw-medium text-dark" id="tire-brand-categories-tab" data-bs-toggle="tab"
                data-bs-target="#tire-brand-categories-pane" type="button" role="tab"
                aria-controls="tire-brand-categories-pane" aria-selected="<?= $activeTab === 'brand-categories' ? 'true' : 'false' ?>">
                <i class="fas fa-layer-group me-2 text-primary"></i>
                <?= lang('Tire.brandCategoriesTab') ?>
            </button>
        </li>
        <?php endif; ?>
        <?php if ($canViewBrands): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'brands' ? 'active ' : '' ?>fw-medium text-dark" id="tire-brands-tab" data-bs-toggle="tab"
                data-bs-target="#tire-brands-pane" type="button" role="tab"
                aria-controls="tire-brands-pane" aria-selected="<?= $activeTab === 'brands' ? 'true' : 'false' ?>">
                <i class="fas fa-tag me-2 text-primary"></i>
                <?= lang('Tire.brandsTab') ?>
            </button>
        </li>
        <?php endif; ?>
        <?php if ($canViewSpecifications): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $activeTab === 'specifications' ? 'active ' : '' ?>fw-medium text-dark" id="tire-specifications-tab" data-bs-toggle="tab"
                data-bs-target="#tire-specifications-pane" type="button" role="tab"
                aria-controls="tire-specifications-pane" aria-selected="<?= $activeTab === 'specifications' ? 'true' : 'false' ?>">
                <i class="fas fa-dharmachakra me-2 text-primary"></i>
                <?= lang('Tire.specificationsTab') ?>
            </button>
        </li>
        <?php endif; ?>
    </ul>
    <div class="tab-content" id="tireSettingsTabContent">
        <?php if ($canViewPolicy): ?>
        <div class="tab-pane fade <?= $activeTab === 'policy' ? 'show active' : '' ?>" id="tire-policy-pane" role="tabpanel"
            aria-labelledby="tire-policy-tab" tabindex="0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="d-flex align-items-center gap-2 tire-policy-search-wrap">
                    <label class="tire-policy-search-field" for="tire-policy-search">
                        <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                        <input type="search" id="tire-policy-search" class="form-control"
                            placeholder="<?= esc(lang('Tire.searchParameters')) ?>" autocomplete="off">
                    </label>
                    
                </div>
                <?php if ($canEdit): ?>
                    <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                        hx-get="<?= url_to('tire-policy-add') ?>"
                        hx-target="#modals-container" hx-swap="innerHTML">
                        <i class="fas fa-plus me-2"></i><?= lang('Tire.addParameter') ?>
                    </button>
                <?php endif; ?>
            </div>

            <div id="tire-policy-feedback" aria-live="polite"></div>
            <?= view($tirePartialViews . '_table', [
                'parameters' => $parameters,
                'canEdit'    => $canEdit,
                'canDelete'  => $canDelete,
            ]) ?>
        </div>
        <?php endif; ?>
        <?php if ($canViewPositions): ?>
            <div class="tab-pane fade <?= $activeTab === 'positions' ? 'show active' : '' ?>" id="tire-positions-pane" role="tabpanel"
                aria-labelledby="tire-positions-tab" tabindex="0">
               
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <div class="tire-policy-search-wrap">
                        <label class="tire-policy-search-field" for="tire-position-search">
                            <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                            <input type="search" id="tire-position-search" class="form-control"
                                placeholder="<?= esc(lang('Tire.searchPositions')) ?>" autocomplete="off">
                            
                        </label>
                    </div>
                    <?php if ($canEditPositions): ?>
                        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                            hx-get="<?= url_to('tire-position-add') ?>"
                            hx-target="#modals-container" hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-plus me-2"></i><?= lang('Tire.addPosition') ?>
                        </button>
                    <?php endif; ?>
                </div>

                <div id="tire-position-feedback" aria-live="polite"></div>
                <?= view($tirePartialViews . '_position_table', [
                    'positions' => $positions ?? [],
                    'canEdit'   => $canEditPositions,
                    'canDelete' => $canDeletePositions,
                ]) ?>
            </div>
        <?php endif; ?>
        <?php if ($canViewServiceLocations): ?>
            <div class="tab-pane fade <?= $activeTab === 'service-locations' ? 'show active' : '' ?>" id="tire-service-locations-pane" role="tabpanel"
                aria-labelledby="tire-service-locations-tab" tabindex="0">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <div class="tire-policy-search-wrap">
                        <label class="tire-policy-search-field" for="tire-service-location-search">
                            <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                            <input type="search" id="tire-service-location-search" class="form-control"
                                placeholder="<?= esc(lang('Tire.searchServiceLocations')) ?>" autocomplete="off">
                        </label>
                    </div>
                    <?php if ($canEditServiceLocations): ?>
                        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                            hx-get="<?= url_to('tire-service-location-add') ?>"
                            hx-target="#modals-container" hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-plus me-2"></i><?= lang('Tire.addServiceLocation') ?>
                        </button>
                    <?php endif; ?>
                </div>
                <div id="tire-service-location-feedback" aria-live="polite"></div>
                <?= view($tirePartialViews . '_service_locations_table', [
                    'serviceLocations' => $serviceLocations ?? [],
                    'canEdit' => $canEditServiceLocations,
                    'canDelete' => $canDeleteServiceLocations,
                ]) ?>
            </div>
        <?php endif; ?>
        <?php if ($canViewBrandCategories): ?>
        <div class="tab-pane fade <?= $activeTab === 'brand-categories' ? 'show active' : '' ?>" id="tire-brand-categories-pane" role="tabpanel"
            aria-labelledby="tire-brand-categories-tab" tabindex="0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="tire-policy-search-wrap">
                    <label class="tire-policy-search-field" for="tire-brand-category-search">
                        <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                        <input type="search" id="tire-brand-category-search" class="form-control"
                            placeholder="<?= esc(lang('Tire.searchBrandCategories')) ?>" autocomplete="off">
                    </label>
                </div>
                <?php if ($canEditBrandCategories): ?>
                    <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                        hx-get="<?= url_to('tire-brand-category-add') ?>"
                        hx-target="#modals-container" hx-swap="innerHTML">
                        <i class="fas fa-plus me-2"></i><?= lang('Tire.addBrandCategory') ?>
                    </button>
                <?php endif; ?>
            </div>
            <div id="tire-brand-category-feedback" aria-live="polite"></div>
            <?= view($tirePartialViews . '_brand_categories_table', [
                'categories' => $brandCategories ?? [],
                'canEdit'    => $canEditBrandCategories,
                'canDelete'  => $canDeleteBrandCategories,
            ]) ?>
        </div>
        <?php endif; ?>
        <?php if ($canViewBrands): ?>
        <div class="tab-pane fade <?= $activeTab === 'brands' ? 'show active' : '' ?>" id="tire-brands-pane" role="tabpanel"
            aria-labelledby="tire-brands-tab" tabindex="0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="tire-policy-search-wrap">
                    <label class="tire-policy-search-field" for="tire-brand-search">
                        <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                        <input type="search" id="tire-brand-search" class="form-control"
                            placeholder="<?= esc(lang('Tire.searchBrands')) ?>" autocomplete="off">
                    </label>
                </div>
                <?php if ($canEditBrands): ?>
                    <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                        hx-get="<?= url_to('tire-brand-add') ?>"
                        hx-target="#modals-container" hx-swap="innerHTML">
                        <i class="fas fa-plus me-2"></i><?= lang('Tire.addBrand') ?>
                    </button>
                <?php endif; ?>
            </div>
            <div id="tire-brand-feedback" aria-live="polite"></div>
            <?= view($tirePartialViews . '_brands_table', [
                'brands'    => $brands ?? [],
                'canEdit'   => $canEditBrands,
                'canDelete' => $canDeleteBrands,
            ]) ?>
        </div>
        <?php endif; ?>
        <?php if ($canViewSpecifications): ?>
        <div class="tab-pane fade <?= $activeTab === 'specifications' ? 'show active' : '' ?>" id="tire-specifications-pane" role="tabpanel"
            aria-labelledby="tire-specifications-tab" tabindex="0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="tire-policy-search-wrap">
                    <label class="tire-policy-search-field" for="tire-specification-search">
                        <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                        <input type="search" id="tire-specification-search" class="form-control"
                            placeholder="<?= esc(lang('Tire.searchSpecifications')) ?>" autocomplete="off">
                    </label>
                </div>
                <?php if ($canEditSpecifications): ?>
                    <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                        hx-get="<?= url_to('tire-specification-add') ?>"
                        hx-target="#modals-container" hx-swap="innerHTML">
                        <i class="fas fa-plus me-2"></i><?= lang('Tire.addSpecification') ?>
                    </button>
                <?php endif; ?>
            </div>
            <div id="tire-specification-feedback" aria-live="polite"></div>
                <?= view($tirePartialViews . '_specifications_table', [
                'specifications' => $specifications ?? [],
                'canEdit'   => $canEditSpecifications,
                'canDelete' => $canDeleteSpecifications,
            ]) ?>
        </div>
        <?php endif; ?>
    </div>
</x-admin-box>

<div id="modals-container"></div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<?php include __DIR__ . '/_tire_settings_scripts.php'; ?>
<?php $this->endSection() ?>
