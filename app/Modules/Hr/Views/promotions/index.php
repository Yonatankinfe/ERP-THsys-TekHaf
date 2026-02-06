<?php 
// Use a similar layout concept to Jobs list: left filter sidebar, right job cards.
$openedJobs = is_array($jobs) ? count($jobs) : 0;
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= esc($site_title) ?></h2>
        </div>
    </div>
</x-page-head>

<div class="row">
    <!-- Filter Sidebar -->
    <div class="col-12 col-md-3 d-block" id="promotion-filter-box">
        <style>
            @media (min-width: 768px) {
                #promotion-filter-box {
                    position: fixed;
                    height: 100vh;
                    overflow-y: auto;
                }
            }

            @media (max-width: 767.98px) {
                #promotion-filter-box {
                    position: static;
                }
            }
        </style>
        <x-admin-box>
            <form id="promotionSearchForm" method="get"
                  hx-get="<?= url_to('promotions-index') ?>"
                  hx-target="#promotion-cards"
                  hx-trigger="submit"
                  hx-swap="innerHTML">

                <div class="row d-flex align-items-center gap-2 p-2">
                    <div class="col-12 col-md-7">
                        <p class="mb-0 fs-5 fw-semibold"><?= esc($openedJobs) ?> <?= lang('Promotions.internalVacancies') ?></p>
                    </div>
                    <div class="row-12 row-md-3 ms-auto">
                        <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill">
                            <?= lang('Hr.find') ?>
                        </button>
                    </div>
                </div>

                <div class="accordion" id="promotionFilterAccordion">
                    <!-- Category Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="promotionCategoryHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#promotionCategoryCollapse" aria-expanded="false" aria-controls="promotionCategoryCollapse">
                                <?= lang('Hr.category') ?>
                            </button>
                        </h2>
                        <div id="promotionCategoryCollapse" class="accordion-collapse collapse" aria-labelledby="promotionCategoryHeading" data-bs-parent="#promotionFilterAccordion">
                            <div class="accordion-body">
                                <select class="form-select" name="category" id="promotion-category">
                                    <option value="" <?= empty($selectedCategory) ? 'selected' : '' ?>><?= lang('Promotions.all') ?></option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= esc($cat->title) ?>" <?= ($selectedCategory === $cat->title) ? 'selected' : '' ?>>
                                            <?= esc($cat->title) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Department Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="promotionDepartmentHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#promotionDepartmentCollapse" aria-expanded="false" aria-controls="promotionDepartmentCollapse">
                                <?= lang('Hr.department') ?>
                            </button>
                        </h2>
                        <div id="promotionDepartmentCollapse" class="accordion-collapse collapse" aria-labelledby="promotionDepartmentHeading" data-bs-parent="#promotionFilterAccordion">
                            <div class="accordion-body">
                                <select class="form-select" name="department" id="promotion-department">
                                    <option value="" <?= empty($selectedDepartment) ? 'selected' : '' ?>><?= lang('Promotions.all') ?></option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= esc($dept->id) ?>" <?= ($selectedDepartment == $dept->id) ? 'selected' : '' ?>>
                                            <?= esc($dept->title) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </x-admin-box>
    </div>

    <!-- Promotions Cards -->
    <div class="col-12 col-md-8 offset-md-4">
        <x-admin-box>
            <div class="form-floating">
                <input type="search"
                       class="form-control"
                       placeholder="<?= lang('Hr.searchPlaceholder') ?>"
                       id="promotionSearch"
                       name="search"
                       value="<?= esc($searchQuery) ?>"
                       hx-get="<?= url_to('promotions-index') ?>"
                       hx-trigger="keyup changed delay:500ms"
                       hx-target="#promotion-cards"
                       hx-swap="innerHTML"
                       hx-include="#promotionSearchForm"
                       hx-push-url="false">
                <div class="htmx-indicator"><?= lang('Hr.loading') ?></div>
                <label for="promotionSearch" class="fs-6"><?= lang('Hr.searchLabel') ?></label>
            </div>
        </x-admin-box>

        <div id="promotion-cards">
            <?php echo view('App\Modules\Hr\Views\jobs\_job_card', [
                'jobs' => $jobs ?? [],
                'learnMoreRoute' => 'promotions-show',
            ]); ?>
        </div>
    </div>
</div>

<?php $this->endSection() ?>
