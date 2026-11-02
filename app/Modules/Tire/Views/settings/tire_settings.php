<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<style>
<?= file_get_contents(APPPATH . 'Modules/Tire/Views/settings/assets/css/policy.css') ?>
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
$activeTab = $visibleTabs[0] ?? '';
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
            <?= view('App\Modules\Tire\Views\settings\partials\_table', [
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
                <?= view('App\Modules\Tire\Views\settings\partials\_position_table', [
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
                <?= view('App\\Modules\\Tire\\Views\\settings\\partials\\_service_locations_table', [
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
            <?= view('App\Modules\Tire\Views\settings\partials\_brand_categories_table', [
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
            <?= view('App\Modules\Tire\Views\settings\partials\_brands_table', [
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
            <?= view('App\Modules\Tire\Views\settings\partials\_specifications_table', [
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
<script>
const tireCsrfTokenName = <?= json_encode(csrf_token(), JSON_THROW_ON_ERROR) ?>;

function initTirePolicyTable() {
    const table = $('#tire-policy-table');
    if (!table.length || typeof $.fn.DataTable === 'undefined') return;
    if ($.fn.DataTable.isDataTable(table[0])) return;

    const dataTable = table.DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        columnDefs: [{ orderable: false, targets: [3, 4] }],
        drawCallback: function () {
            // DataTables can detach/reinsert rows when paging. Re-process them so
            // HTMX binds the action links on every page of the table.
            if (window.htmx) htmx.process(this.api().table().body());
        },
    });

    const search = document.getElementById('tire-policy-search');
    const clearSearch = document.getElementById('tire-policy-search-clear');
    if (search) {
        $(search).off('input.tirePolicy').on('input.tirePolicy', function () {
            dataTable.search(this.value).draw();
        });
        if (search.value) dataTable.search(search.value).draw();
    }
    if (search && clearSearch) {
        $(clearSearch).off('click.tirePolicy').on('click.tirePolicy', function () {
            search.value = '';
            dataTable.search('').draw();
            search.focus();
        });
    }
}

function initTirePositionTable() {
    const table = $('#tire-position-table');
    if (!table.length || typeof $.fn.DataTable === 'undefined') return;
    if ($.fn.DataTable.isDataTable(table[0])) return;

    const dataTable = table.DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        columnDefs: [{ orderable: false, targets: [5, 6] }],
        drawCallback: function () {
            if (window.htmx) htmx.process(this.api().table().body());
        },
    });

    const search = document.getElementById('tire-position-search');
    const clearSearch = document.getElementById('tire-position-search-clear');
    if (search) {
        $(search).off('input.tirePosition').on('input.tirePosition', function () {
            dataTable.search(this.value).draw();
        });
        if (search.value) dataTable.search(search.value).draw();
    }
    if (search && clearSearch) {
        $(clearSearch).off('click.tirePosition').on('click.tirePosition', function () {
            search.value = '';
            dataTable.search('').draw();
            search.focus();
        });
    }
}

function initTireMasterDataTable(tableId, searchId, namespace, actionColumns) {
    const table = $('#' + tableId);
    if (!table.length || typeof $.fn.DataTable === 'undefined') return;
    if ($.fn.DataTable.isDataTable(table[0])) return;

    const dataTable = table.DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        columnDefs: [{ orderable: false, targets: actionColumns }],
        drawCallback: function () {
            if (window.htmx) htmx.process(this.api().table().body());
        },
    });

    const search = document.getElementById(searchId);
    if (search) {
        $(search).off('input.' + namespace).on('input.' + namespace, function () {
            dataTable.search(this.value).draw();
        });
        if (search.value) dataTable.search(search.value).draw();
    }
}

function initTireBrandCategoryTable() {
    initTireMasterDataTable('tire-brand-category-table', 'tire-brand-category-search', 'tireBrandCategory', [4, 5]);
}

function initTireBrandTable() {
    initTireMasterDataTable('tire-brand-table', 'tire-brand-search', 'tireBrand', [4, 5]);
}

function initTireSpecificationTable() {
    initTireMasterDataTable('tire-specification-table', 'tire-specification-search', 'tireSpecification', [5]);
}

function initTireServiceLocationTable() {
    initTireMasterDataTable('tire-service-location-table', 'tire-service-location-search', 'tireServiceLocation', [4]);
}

function initTireBrandCategoryModal(scope) {
    const root = scope || document;
    const basisSelect = root.querySelector('#brand_category_basis');
    const defaultsPanel = root.querySelector('#brand-category-policy-defaults');
    const customPanel = root.querySelector('#brand-category-custom-limits');
    if (!basisSelect || !defaultsPanel || !customPanel) return;

    if (typeof TomSelect !== 'undefined' && !basisSelect.tomselect) {
        new TomSelect(basisSelect, {
            create: false,
            maxItems: 1,
            dropdownClass: 'ts-dropdown tire-policy-select-dropdown',
        });
    }

    let defaults = {};
    try {
        defaults = JSON.parse(defaultsPanel.dataset.categoryPolicyDefaults || '{}');
    } catch (error) {
        defaults = {};
    }

    const update = function () {
        const basis = basisSelect.value;
        const isCustom = basis === 'custom';
        defaultsPanel.classList.toggle('d-none', isCustom);
        customPanel.classList.toggle('d-none', !isCustom);
        customPanel.querySelectorAll('input').forEach(function (input) {
            input.disabled = !isCustom;
            input.required = isCustom;
        });

        const policy = defaults[basis] || {};
        const formatLimit = function (value) {
            return value === null || value === undefined || value === ''
                ? '—'
                : Number(value).toLocaleString() + ' km';
        };
        const selected = basisSelect.options[basisSelect.selectedIndex];
        defaultsPanel.querySelector('[data-default-label]').textContent = selected?.textContent?.trim() || '';
        defaultsPanel.querySelector('[data-default-truck]').textContent = formatLimit(policy.truck_limit_km);
        defaultsPanel.querySelector('[data-default-total]').textContent = formatLimit(policy.total_life_km);
        const missing = policy.truck_limit_km === null || policy.truck_limit_km === undefined
            || policy.total_life_km === null || policy.total_life_km === undefined;
        defaultsPanel.querySelector('[data-default-missing]').classList.toggle('d-none', !missing);
    };

    basisSelect.onchange = update;
    update();
}

function initTireBrandModal(scope) {
    const root = scope || document;
    const categorySelect = root.querySelector('#brand_category_hash_id');
    if (!categorySelect) return;

    if (typeof TomSelect !== 'undefined' && !categorySelect.tomselect) {
        new TomSelect(categorySelect, {
            create: false,
            maxItems: 1,
            allowEmptyOption: true,
            placeholder: <?= json_encode(lang('Tire.chooseBrandCategory'), JSON_THROW_ON_ERROR) ?>,
            dropdownClass: 'ts-dropdown tire-policy-select-dropdown',
        });
    }

    const preview = root.querySelector('#brand-category-limits-preview');
    const truckInput = root.querySelector('#brand_truck_limit');
    const totalInput = root.querySelector('#brand_total_life');
    const update = function () {
        const option = categorySelect.options[categorySelect.selectedIndex];
        const truck = option?.dataset.truckLimit || '';
        const total = option?.dataset.totalLife || '';
        if (preview) {
            preview.querySelector('[data-brand-category-source]').textContent = option?.dataset.policyBasis === 'custom'
                ? preview.dataset.categoryDefaultLabel
                : preview.dataset.policyDefaultLabel;
            preview.querySelector('[data-brand-category-name]').textContent = option?.value ? option.textContent.trim() : '—';
            preview.querySelector('[data-brand-category-truck]').textContent = truck ? Number(truck).toLocaleString() + ' km' : '—';
            preview.querySelector('[data-brand-category-total]').textContent = total ? Number(total).toLocaleString() + ' km' : '—';
        }
        if (truckInput) truckInput.placeholder = truck;
        if (totalInput) totalInput.placeholder = total;
    };

    categorySelect.onchange = update;
    update();
}

function initTireSpecificationModal(scope) {
    const root = scope || document;
    const brandSelect = root.querySelector('#specification_brand_hash_id');
    if (!brandSelect) return;

    if (typeof TomSelect !== 'undefined') {
        if (!brandSelect.tomselect) {
            new TomSelect(brandSelect, {
                create: false,
                maxItems: 1,
                allowEmptyOption: true,
                placeholder: <?= json_encode(lang('Tire.chooseBrand'), JSON_THROW_ON_ERROR) ?>,
                dropdownClass: 'ts-dropdown tire-policy-select-dropdown',
            });
        }

        const itemSelect = root.querySelector('#specification_item_id');
        if (itemSelect && !itemSelect.tomselect) {
            new TomSelect(itemSelect, {
                create: false,
                maxItems: 1,
                allowEmptyOption: true,
                placeholder: <?= json_encode(lang('Tire.chooseItem'), JSON_THROW_ON_ERROR) ?>,
                dropdownClass: 'ts-dropdown tire-policy-select-dropdown',
            });
        }
    }

    const preview = root.querySelector('.tire-specification-live-preview');
    const tubeSelect = root.querySelector('#specification_tube_type');
    const overrideToggle = root.querySelector('#specification_policy_override_toggle');
    const overridePanel = root.querySelector('#specification_policy_overrides');
    const overrideState = root.querySelector('#show_policy_overrides');

    if (preview) {
        const previewName = preview.querySelector('[data-type-preview-name]');
        const previewDetails = preview.querySelector('[data-type-preview-details]');
        const sizeInput = root.querySelector('#specification_tire_size');
        const plyInput = root.querySelector('#specification_ply_rating');
        const patternInput = root.querySelector('#specification_pattern');
        const emptyText = <?= json_encode(lang('Tire.specificationPreviewEmpty'), JSON_THROW_ON_ERROR) ?>;

        const updatePreview = function () {
            const brandOption = brandSelect.options[brandSelect.selectedIndex];
            const brandName = brandOption?.dataset.brandName || '';
            const details = [
                brandName,
                sizeInput?.value.trim(),
                plyInput?.value ? plyInput.value.trim() + ' PR' : '',
                patternInput?.value.trim(),
            ].filter(Boolean);
            previewName.textContent = details.length ? details.join(' ') : emptyText;
            previewName.classList.toggle('is-empty', details.length === 0);

            const selectedAxles = Array.from(root.querySelectorAll('[name="suitable_axle_types[]"]:checked'))
                .map(function (checkbox) {
                    return checkbox.closest('.tire-specification-axle-choice')?.querySelector('.tire-specification-axle-choice__name')?.textContent.trim() || '';
                })
                .filter(Boolean);
            const tubeDescription = tubeSelect?.options[tubeSelect.selectedIndex]?.textContent.trim() || '';
            previewDetails.textContent = details.length || selectedAxles.length
                ? [tubeDescription, ...selectedAxles].filter(Boolean).join(' · ')
                : '';
        };

        [brandSelect, tubeSelect].forEach(function (field) {
            if (field) field.onchange = updatePreview;
        });
        [sizeInput, plyInput, patternInput].forEach(function (field) {
            if (field) field.oninput = updatePreview;
        });
        root.querySelectorAll('[name="suitable_axle_types[]"]').forEach(function (checkbox) {
            checkbox.onchange = updatePreview;
        });

        updatePreview();
    }

    if (overrideToggle && overridePanel) {
        const applyOverrideVisibility = function (show) {
            overridePanel.classList.toggle('d-none', !show);
            overridePanel.setAttribute('aria-hidden', show ? 'false' : 'true');
            overrideToggle.setAttribute('aria-expanded', show ? 'true' : 'false');
            if (overrideState) overrideState.value = show ? '1' : '0';
            const icon = overrideToggle.querySelector('i');
            const label = overrideToggle.querySelector('span');
            if (icon) icon.className = 'fas ' + (show ? 'fa-minus' : 'fa-sliders-h') + ' me-1';
            if (label) {
                label.textContent = show
                    ? overrideToggle.dataset.hideLabel
                    : overrideToggle.dataset.showLabel;
            }
        };

        overrideToggle.onclick = function () {
            applyOverrideVisibility(overrideToggle.getAttribute('aria-expanded') !== 'true');
        };
    }
}

function initTirePolicyModal(scope) {
    const root = scope || document;
    const numberRadio = root.querySelector('#value-type-number');
    const textRadio = root.querySelector('#value-type-text');
    if (numberRadio && textRadio) {
        const numberField = root.querySelector('#tire-numeric-value-field');
        const textField = root.querySelector('#tire-text-value-field');
        const numberInput = root.querySelector('#value_number');
        const textInput = root.querySelector('#value_text');
        const unitInput = root.querySelector('#unit_id');
        const selected = root.querySelector('input[name="value_type"]:checked')?.value;
        const useNumber = selected === 'number';

        numberField.classList.toggle('d-none', !useNumber);
        textField.classList.toggle('d-none', useNumber);
        numberInput.disabled = !useNumber;
        numberInput.required = useNumber;
        textInput.disabled = useNumber;
        textInput.required = !useNumber;
        unitInput.required = useNumber;

        if (typeof TomSelect !== 'undefined') {
            if (!unitInput.tomselect) {
                new TomSelect(unitInput, {
                    create: false,
                    placeholder: '<?= esc(lang('Tire.selectUnit')) ?>',
                    allowEmptyOption: true,
                    maxItems: 1,
                    plugins: ['clear_button'],
                    dropdownParent: 'body',
                    dropdownClass: 'ts-dropdown tire-policy-select-dropdown',
                });
            }

            if (useNumber) {
                unitInput.tomselect.enable();
            } else {
                unitInput.tomselect.disable();
            }
        } else {
            unitInput.disabled = !useNumber;
        }
    }

    const effectiveDate = root.querySelector('#effective_date');
    if (effectiveDate && typeof flatpickr !== 'undefined' && !effectiveDate._flatpickr) {
        flatpickr(effectiveDate, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'M j, Y',
            altInputClass: 'form-control rounded-3 tire-policy-date-input',
            allowInput: true,
        });
    }
}

function setTirePolicyModalBusy(form, busy) {
    if (!form) return;

    const modal = form.closest('#modal') || form;
    const spinner = form.querySelector('.tire-settings-submit-spinner');
    const saveIcon = form.querySelector('.tire-settings-save-icon');

    if (busy) {
        if (form.dataset.tirePolicyBusy === 'true') return;
        form.dataset.tirePolicyBusy = 'true';
        modal.setAttribute('aria-busy', 'true');
        modal.querySelectorAll('input, textarea, select, button').forEach(function (control) {
            control.dataset.tirePolicyDisabledBeforeRequest = control.disabled ? 'true' : 'false';
            control.disabled = true;
        });
        modal.querySelectorAll('select').forEach(function (select) {
            if (select.tomselect) select.tomselect.disable();
        });
        if (spinner) spinner.classList.remove('d-none');
        if (saveIcon) saveIcon.classList.add('d-none');
        return;
    }

    if (form.dataset.tirePolicyBusy !== 'true') return;
    modal.querySelectorAll('[data-tire-policy-disabled-before-request]').forEach(function (control) {
        control.disabled = control.dataset.tirePolicyDisabledBeforeRequest === 'true';
        delete control.dataset.tirePolicyDisabledBeforeRequest;
    });
    modal.querySelectorAll('select').forEach(function (select) {
        if (!select.tomselect) return;
        if (select.disabled) select.tomselect.disable();
        else select.tomselect.enable();
    });
    if (spinner) spinner.classList.add('d-none');
    if (saveIcon) saveIcon.classList.remove('d-none');
    modal.removeAttribute('aria-busy');
    delete form.dataset.tirePolicyBusy;
}

function tirePolicyRequestForm(event) {
    const target = event.target;
    if (target instanceof HTMLFormElement && target.matches('.tire-settings-submit-form')) return target;
    return event.detail?.elt?.closest?.('form.tire-settings-submit-form') || null;
}

document.body.addEventListener('htmx:beforeRequest', function (event) {
    setTirePolicyModalBusy(tirePolicyRequestForm(event), true);
});

document.body.addEventListener('htmx:afterRequest', function (event) {
    const refreshedToken = event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN');
    if (refreshedToken) {
        document.getElementsByName(tireCsrfTokenName).forEach(function (tokenField) {
            tokenField.value = refreshedToken;
        });
    }

    const status = Number(event.detail?.xhr?.status || 0);
    if (!event.detail?.successful || status === 0 || status >= 400) {
        setTirePolicyModalBusy(tirePolicyRequestForm(event), false);
    }
});

['htmx:sendError', 'htmx:responseError', 'htmx:timeout', 'htmx:sendAbort'].forEach(function (eventName) {
    document.body.addEventListener(eventName, function (event) {
        setTirePolicyModalBusy(tirePolicyRequestForm(event), false);
    });
});

document.body.addEventListener('change', function (event) {
    if (event.target.matches('input[name="value_type"]')) {
        initTirePolicyModal(event.target.closest('#modal'));
    }
});

document.body.addEventListener('htmx:beforeSwap', function (event) {
    const target = event.detail.target;

    if (event.detail.xhr.status === 422 && target
        && ['modal-response', 'tire-policy-feedback', 'tire-position-feedback', 'tire-service-location-feedback', 'tire-brand-feedback', 'tire-brand-category-feedback', 'tire-specification-feedback'].includes(target.id)) {
        event.detail.shouldSwap = true;
    }

    const tableIdByList = {
        'tire-policy-list': 'tire-policy-table',
        'tire-position-list': 'tire-position-table',
        'tire-service-location-list': 'tire-service-location-table',
        'tire-brand-list': 'tire-brand-table',
        'tire-brand-category-list': 'tire-brand-category-table',
        'tire-specification-list': 'tire-specification-table',
    };
    const tableId = tableIdByList[target?.id] || null;
    if (tableId && typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#' + tableId)) {
        $('#' + tableId).DataTable().destroy();
    }
});

function revealTireSettingsModal() {
    const modal = document.querySelector('#modals-container #modal');
    const backdrop = document.querySelector('#modals-container #modal-backdrop');
    if (!modal) return;

    // Allow the inserted markup to paint in its hidden state before triggering
    // Bootstrap's fade transition. This also covers modals loaded from table actions.
    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            if (!modal.isConnected) return;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            backdrop?.classList.add('show');
            if (backdrop) backdrop.setAttribute('aria-hidden', 'false');
        });
    });
}

document.body.addEventListener('htmx:afterSwap', function (event) {
    const target = event.detail?.target || event.target;
    if (target?.id === 'modals-container' || target?.closest?.('#modals-container')) {
        initTirePolicyModal(target);
        initTireBrandCategoryModal(target);
        initTireBrandModal(target);
        initTireSpecificationModal(target);
        revealTireSettingsModal();
    }
});

document.body.addEventListener('htmx:afterSettle', function (event) {
    if (event.detail.target?.id === 'tire-policy-list') initTirePolicyTable();
    if (event.detail.target?.id === 'tire-position-list') initTirePositionTable();
    if (event.detail.target?.id === 'tire-service-location-list') initTireServiceLocationTable();
    if (event.detail.target?.id === 'tire-brand-list') initTireBrandTable();
    if (event.detail.target?.id === 'tire-brand-category-list') initTireBrandCategoryTable();
    if (event.detail.target?.id === 'tire-specification-list') initTireSpecificationTable();
    if (event.detail.target?.id === 'modals-container') {
        initTirePolicyModal(event.detail.target);
        initTireBrandCategoryModal(event.detail.target);
        initTireBrandModal(event.detail.target);
        initTireSpecificationModal(event.detail.target);
        revealTireSettingsModal();
    }
});

initTirePolicyTable();
if ($('#tire-position-table').is(':visible')) initTirePositionTable();
if ($('#tire-service-location-table').is(':visible')) initTireServiceLocationTable();
if ($('#tire-brand-category-table').is(':visible')) initTireBrandCategoryTable();
if ($('#tire-brand-table').is(':visible')) initTireBrandTable();
if ($('#tire-specification-table').is(':visible')) initTireSpecificationTable();
document.getElementById('tireSettingsTabs')?.addEventListener('shown.bs.tab', function (event) {
    requestAnimationFrame(function () {
        if (event.target?.id === 'tire-policy-tab') initTirePolicyTable();
        if (event.target?.id === 'tire-positions-tab') initTirePositionTable();
        if (event.target?.id === 'tire-service-locations-tab') initTireServiceLocationTable();
        if (event.target?.id === 'tire-brand-categories-tab') initTireBrandCategoryTable();
        if (event.target?.id === 'tire-brands-tab') initTireBrandTable();
        if (event.target?.id === 'tire-specifications-tab') initTireSpecificationTable();
    });
});
</script>
<?php $this->endSection() ?>
