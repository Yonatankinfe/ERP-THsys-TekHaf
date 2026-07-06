<script src="https://unpkg.com/lucide@latest"></script>
<div id="education-card-container" hx-swap-oob="true">

    <div class="col d-flex justify-content-between align-items-center pb-3">
        <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 pb-2"><?= lang('Hr.education') ?></h3>
    </div>




    <?php if (!empty($educationHistory)): ?>
        <?php foreach ($educationHistory as $education): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="graduation-cap"></i>
                </div>
                <div class="col">
                    <h4 class="fs-6 fw-bold mb-1"><?= esc(ucwords(str_replace('_', ' ', $education->degree_name))) ?></h4>
                    <p class="text-muted mb-1"><?= esc($education->field_of_study) ?></p>
                    <p class="text-muted mb-1"><?= esc($education->institution) ?></p>
                    <small class="text-muted">
                        <?= $education->start_date ? date('M Y', strtotime($education->start_date)) : lang('Hr.unknown') ?>
                        -
                        <?= $education->end_date ? date('M Y', strtotime($education->end_date)) : lang('Hr.present') ?>
                        <?= isset($education->cgpa) ? ' | ' . lang('Hr.cgpaPrefix') . ' ' . esc($education->cgpa) : '' ?>
                    </small>
                </div>
                </div>
                <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                <div class="col p-2">
                    <button class="btn btn-sm btn-outline-primary rounded-pill"
                        hx-get="<?= $adminLink . 'edit_employee_education/'. esc($education->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                    </button>

                    <button class="btn btn-sm btn-outline-danger rounded-pill"
                        hx-get="<?= $adminLink . 'remove_employee_education/' . esc($education->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                    </button>
                </div>
                <?php endif; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted"><?= lang('Hr.noEducationHistoryAvailable') ?></div>
    <?php endif; ?>

    <?php if (!empty($hash_id)): ?>
        <button
            class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
            hx-get="<?= site_url(ADMIN_AREA . '/hr/employees/addEducationEmployee/' . esc($hash_id)) ?>"
            hx-target="#modals-container"
            hx-trigger="click"
            hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <i data-lucide="plus" class="me-2" style="width:16px;"></i>
            <?= lang('Hr.addEducation') ?>
        </button>
    <?php endif; ?>
</div>
<script>
  lucide.createIcons();
</script>