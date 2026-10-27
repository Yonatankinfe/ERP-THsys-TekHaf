<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<style>
<?= file_get_contents(APPPATH . 'Modules/Tire/Views/settings/assets/css/policy.css') ?>
</style>

<?php
$canViewPolicy    = $canViewPolicy ?? true;
$canViewPositions = $canViewPositions ?? false;
?>
<div class="tire-policy-page">
<x-page-head>
    <h2><?= lang('Tire.tireTitle') ?></h2>
</x-page-head>

<x-admin-box>
    <ul class="nav nav-underline mb-4" id="tireSettingsTabs" role="tablist">
        <?php if ($canViewPolicy): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-medium text-dark" id="tire-policy-tab" data-bs-toggle="tab"
                data-bs-target="#tire-policy-pane" type="button" role="tab"
                aria-controls="tire-policy-pane" aria-selected="true">
                <i class="fas fa-sliders-h me-2 text-primary"></i>
                <?= lang('Tire.policyTab') ?>
            </button>
        </li>
        <?php endif; ?>
        <?php if ($canViewPositions): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $canViewPolicy ? 'fw-medium text-dark' : 'active fw-medium text-dark' ?>" id="tire-positions-tab" data-bs-toggle="tab"
                    data-bs-target="#tire-positions-pane" type="button" role="tab"
                    aria-controls="tire-positions-pane" aria-selected="<?= $canViewPolicy ? 'false' : 'true' ?>">
                    <i class="fas fa-grip-lines-vertical me-2 text-primary"></i>
                    <?= lang('Tire.positionsTab') ?>
                </button>
            </li>
        <?php endif; ?>
    </ul>
    <div class="tab-content" id="tireSettingsTabContent">
        <?php if ($canViewPolicy): ?>
        <div class="tab-pane fade show active" id="tire-policy-pane" role="tabpanel"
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
            <div class="tab-pane fade <?= $canViewPolicy ? '' : 'show active' ?>" id="tire-positions-pane" role="tabpanel"
                aria-labelledby="tire-positions-tab" tabindex="0">
                <div class="tire-policy-heading mb-3">
                    <h3 class="h6 fw-bold mb-1"><?= lang('Tire.positionHeading') ?></h3>
                    <p class="small text-muted mb-0"><?= lang('Tire.positionIntro') ?></p>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <div class="tire-policy-search-wrap">
                        <label class="tire-policy-search-field" for="tire-position-search">
                            <span class="tire-policy-search-icon" aria-hidden="true"><i class="fas fa-search"></i></span>
                            <input type="search" id="tire-position-search" class="form-control"
                                placeholder="<?= esc(lang('Tire.searchPositions')) ?>" autocomplete="off">
                            <button type="button" id="tire-position-search-clear" class="tire-policy-search-clear">
                                <?= lang('Tire.clearSearch') ?>
                            </button>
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
    </div>
</x-admin-box>

<div id="modals-container"></div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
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
                    dropdownClass: 'ts-dropdown tire-policy-unit-dropdown',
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
        const unitSelect = modal.querySelector('#unit_id');
        if (unitSelect?.tomselect) unitSelect.tomselect.disable();
        if (spinner) spinner.classList.remove('d-none');
        if (saveIcon) saveIcon.classList.add('d-none');
        return;
    }

    if (form.dataset.tirePolicyBusy !== 'true') return;
    modal.querySelectorAll('[data-tire-policy-disabled-before-request]').forEach(function (control) {
        control.disabled = control.dataset.tirePolicyDisabledBeforeRequest === 'true';
        delete control.dataset.tirePolicyDisabledBeforeRequest;
    });
    const unitSelect = modal.querySelector('#unit_id');
    if (unitSelect?.tomselect) {
        if (unitSelect.disabled) unitSelect.tomselect.disable();
        else unitSelect.tomselect.enable();
    }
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
        && ['modal-response', 'tire-policy-feedback', 'tire-position-feedback'].includes(target.id)) {
        event.detail.shouldSwap = true;
    }

    const tableId = target?.id === 'tire-policy-list'
        ? 'tire-policy-table'
        : (target?.id === 'tire-position-list' ? 'tire-position-table' : null);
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
        revealTireSettingsModal();
    }
});

document.body.addEventListener('htmx:afterSettle', function (event) {
    if (event.detail.target?.id === 'tire-policy-list') initTirePolicyTable();
    if (event.detail.target?.id === 'tire-position-list') initTirePositionTable();
    if (event.detail.target?.id === 'modals-container') {
        initTirePolicyModal(event.detail.target);
        revealTireSettingsModal();
    }
});

initTirePolicyTable();
if ($('#tire-position-table').is(':visible')) initTirePositionTable();
document.getElementById('tireSettingsTabs')?.addEventListener('shown.bs.tab', function (event) {
    requestAnimationFrame(function () {
        if (event.target?.id === 'tire-policy-tab') initTirePolicyTable();
        if (event.target?.id === 'tire-positions-tab') initTirePositionTable();
    });
});
</script>
<?php $this->endSection() ?>
