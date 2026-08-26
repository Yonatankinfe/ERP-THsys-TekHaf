<?php
/** @var \App\Modules\Bsc\Entities\Kpi $kpi */
/** @var array $groupedObjectives */
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
            <style>
                .ts-control { border-radius: 0.75rem !important; border-color: #dee2e6 !important; box-shadow: none !important; padding-top: 0.6rem; min-height: 48px; }
                .ts-wrapper.focus .ts-control { border-color: #86b7fe !important; box-shadow: 0 0 0 .25rem rgba(13,110,253,.25) !important; }
            </style>

            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                        <i data-lucide="pencil" style="width:24px;height:24px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.kpiEditTitle') ?><?= esc($kpi->name) ?></h5>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>

            <div id="modal-response"></div>

            <form hx-post="<?= url_to('bsc-kpi-update', $kpi->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#updateKpiBtn" hx-indicator="#kpi-edit-spinner" onsubmit="return validateEditKpi();">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label small text-muted mb-1" for="objective_id">
                                            <?= lang('Bsc.objective') ?> *
                                        </label>

                                        <select
                                            name="objective_id"
                                            id="objective_id"
                                            class="form-select"
                                            required>

                                            <option value=""><?= lang('Bsc.selectObjective') ?></option>

                                            <?php foreach ($groupedObjectives as $group): ?>
                                                <optgroup label="<?= esc($group['perspective_name']) ?>">
                                                    <?php foreach ($group['objectives'] as $obj): ?>
                                                        <option
                                                            value="<?= esc($obj->id) ?>"
                                                            <?= $kpi->objective_id == $obj->id ? 'selected' : '' ?>
                                                            data-weight="<?= esc($obj->weight ?? 0) ?>"
                                                            data-used="<?= esc($obj->used_weight ?? 0) ?>">

                                                            <?= esc($obj->name) ?>
                                                            — <?= esc(number_format((float)$obj->weight, 2)) ?>%
                                                            (used <?= esc(number_format((float)($obj->used_weight ?? 0), 2)) ?>%)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </optgroup>
                                            <?php endforeach; ?>

                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1" for="code">
                                            <?= lang('Bsc.code') ?>
                                        </label>

                                        <input
                                            type="text"
                                            name="code"
                                            id="code"
                                            class="form-control rounded-3 text-uppercase"
                                            value="<?= esc($kpi->code ?? '') ?>"
                                            maxlength="30"
                                            oninput="this.value=this.value.toUpperCase().replace(/\s/g,'')">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" name="name" id="name" class="form-control rounded-3" value="<?= esc($kpi->name) ?>" required>
                                        <label class="text-muted" for="name"><?= lang('Bsc.kpiName') ?> *</label>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1" for="unit">
                                            <?= lang('Bsc.unit') ?> *
                                        </label>

                                        <?php
                                        $units = [
                                            'birr'       => lang('Bsc.unitBirr'),
                                            'percentage' => lang('Bsc.unitPercentage'),
                                            'usd'        => lang('Bsc.unitUsd'),
                                            'count'      => lang('Bsc.unitCount'),
                                            'hours'      => lang('Bsc.unitHours'),
                                            'days'       => lang('Bsc.unitDays'),
                                            'ratio'      => lang('Bsc.unitRatio'),
                                        ];
                                        
                                        // Normalize aliases to canonical keys
                                        $aliases = [
                                            '%'        => 'percentage',
                                            'percent'  => 'percentage',
                                            'pct'      => 'percentage',
                                            'birrs'    => 'birr',
                                            'etb'      => 'birr',
                                            'hour'     => 'hours',
                                            'day'      => 'days',
                                            'counts'   => 'count',
                                        ];
                                        
                                        $currentUnit = $kpi->unit ?? '';
                                        if (isset($aliases[strtolower($currentUnit)])) {
                                            $currentUnit = $aliases[strtolower($currentUnit)];
                                        }
                                        $existsInList = array_key_exists($currentUnit, $units);
                                        ?>

                                        <select name="unit" id="unit" class="form-select" required>
                                            <option value=""><?= lang('Bsc.selectUnit') ?></option>
                                            
                                            <?php foreach ($units as $key => $label): ?>
                                                <option value="<?= esc($key) ?>" <?= $currentUnit === $key ? 'selected' : '' ?>>
                                                    <?= esc($label) ?>
                                                </option>
                                            <?php endforeach; ?>

                                            <?php if ($currentUnit && !$existsInList): ?>
                                                <option value="<?= esc($currentUnit) ?>" selected>
                                                    <?= esc($currentUnit) ?>
                                                </option>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1" for="polarity">
                                            <?= lang('Bsc.polarity') ?> *
                                        </label>

                                        <select
                                            name="polarity"
                                            id="polarity"
                                            class="form-select"
                                            required>
                                            <option value="higher_better" <?= $kpi->polarity == 'higher_better' ? 'selected' : '' ?>>
                                                <?= lang('Bsc.higherBetter') ?>
                                            </option>
                                            <option value="lower_better" <?= $kpi->polarity == 'lower_better' ? 'selected' : '' ?>>
                                                <?= lang('Bsc.lowerBetter') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small text-muted mb-1" for="frequency">
                                        <?= lang('Bsc.frequency') ?> *
                                    </label>
                                    <select name="frequency" id="frequency" class="form-select" required>
                                        <option value="daily" <?= $kpi->frequency == 'daily' ? 'selected' : '' ?>><?= lang('Bsc.daily') ?></option>
                                        <option value="weekly" <?= $kpi->frequency == 'weekly' ? 'selected' : '' ?>><?= lang('Bsc.weekly') ?></option>
                                        <option value="monthly" <?= ($kpi->frequency == 'monthly' || empty($kpi->frequency)) ? 'selected' : '' ?>><?= lang('Bsc.monthly') ?></option>
                                        <option value="quarterly" <?= $kpi->frequency == 'quarterly' ? 'selected' : '' ?>><?= lang('Bsc.quarterly') ?></option>
                                        <option value="yearly" <?= $kpi->frequency == 'yearly' ? 'selected' : '' ?>><?= lang('Bsc.yearly') ?></option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" min="0" max="100" name="weight" id="weight" class="form-control rounded-3" value="<?= esc(number_format((float)$kpi->weight, 2, '.', '')) ?>" required oninput="checkKpiWeight();">
                                        <label class="text-muted" for="weight"><?= lang('Bsc.weightPercent') ?> *</label>
                                    </div>
                                    <div id="kpi_weight_error" class="text-danger small mt-1 d-none"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" min="0" name="sort_order" class="form-control rounded-3" value="<?= esc($kpi->sort_order) ?>">
                                        <label class="text-muted" for="sort_order"><?= lang('Bsc.sortOrder') ?></label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="description" class="form-control rounded-3" style="height:80px"><?= esc($kpi->description ?? '') ?></textarea>
                                        <label class="text-muted" for="description"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= $kpi->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label text-muted" for="is_active"><?= lang('Bsc.active') ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="updateKpiBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span id="kpi-edit-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Bsc.update') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    const tsObjective = new TomSelect('#objective_id', {
        create: false,
        placeholder: '<?= lang('Bsc.selectObjective') ?>',
        allowEmptyOption: true,
        maxItems: 1,
        plugins: ['clear_button'],
        optgroupField: 'optgroup',
        onChange: function () { checkKpiWeight(); }
    });

    const tsUnit = new TomSelect('#unit', {
        create: false, // Set to false to prevent users from typing arbitrary values like "%"
        placeholder: '<?= lang('Bsc.selectUnit') ?>',
        allowEmptyOption: true,
        maxItems: 1,
        plugins: ['clear_button']
    });

    function getSelectedObjectiveData() {
        const sel = document.getElementById('objective_id');
        if (!sel || !sel.options[sel.selectedIndex]) return null;
        const opt = sel.options[sel.selectedIndex];
        return {
            weight: parseFloat(opt.getAttribute('data-weight') || 0),
            used:   parseFloat(opt.getAttribute('data-used')   || 0)
        };
    }

    function checkKpiWeight() {
        const weightInput = document.getElementById('weight');
        const errorBox    = document.getElementById('kpi_weight_error');
        if (!weightInput || !errorBox) return true;

        const data = getSelectedObjectiveData();
        if (!data) { errorBox.classList.add('d-none'); return true; }

        const w     = parseFloat(weightInput.value || 0);
        const total = data.used + w;

        if (data.weight > 0 && total > data.weight) {
            errorBox.classList.remove('d-none');
            
            const langStr = '<?= str_replace("'", "\\'", lang('Bsc.kpiWeightExceeds')) ?>';
            const msg = langStr
                .replace('{w}', w.toFixed(2))
                .replace('{used}', data.used.toFixed(2))
                .replace('{list}', '0.00')
                .replace('{total}', total.toFixed(2))
                .replace('{objWeight}', data.weight.toFixed(2));
                
            errorBox.innerHTML = '<i data-lucide="alert-triangle" style="width:14px;height:14px;vertical-align:-2px;"></i> ' + msg;
            lucide.createIcons();
            return false;
        }
        errorBox.classList.add('d-none');
        errorBox.innerHTML = '';
        return true;
    }

    function validateEditKpi() {
        const ok = checkKpiWeight();
        if (!ok) {
            document.getElementById('kpi_weight_error')
                .scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return ok;
    }

    document.addEventListener('htmx:beforeRequest', function (e) {
        const form = e.target;
        if (form.tagName === 'FORM') {
            form.querySelectorAll('input,textarea,button').forEach(el => el.disabled = true);
            tsObjective.disable();
            tsUnit.disable();
        }
    });
    document.addEventListener('htmx:afterRequest', function (e) {
        const form = e.target;
        if (form.tagName === 'FORM') {
            form.querySelectorAll('input,textarea,button').forEach(el => el.disabled = false);
            tsObjective.enable();
            tsUnit.enable();
        }
    });
</script>