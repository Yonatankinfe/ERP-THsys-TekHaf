<?php
/**
 * Batch "Add measurements" modal — Department KPI cascade.
 *
 * Loaded by htmx into #modals-container. Rows are cloned client-side from
 * the template and re-indexed by dept-kpi-modals.js, so the head can add
 * MANY measurements and save them all in one go. Nothing refreshes: the
 * server returns the refreshed list as an hx-swap-oob fragment.
 *
 * Expected variables:
 *   $storeUrl, $kpiId, $kpiName, $deptLabel, $periods, $units
 */
 $storeUrl  = (string) ($storeUrl ?? '');
 $kpiId     = (int) ($kpiId ?? 0);
 $kpiName   = (string) ($kpiName ?? '');
 $deptLabel = (string) ($deptLabel ?? '');
 $periods   = (array) ($periods ?? []);
 $units     = (array) ($units ?? []);
?>
<div class="modal fade dkm-modal" id="dkMeasurementsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header dkm-header">
                <div class="dkm-header-left">
                    <span class="dkm-header-ic"><i class="fas fa-gauge-high"></i></span>
                    <div class="min-w-0">
                        <h5 class="modal-title">Add department measurements</h5>
                        <div class="dkm-header-sub">
                            <strong><?= esc($kpiName) ?></strong><?= $deptLabel !== '' ? ' · ' . esc($deptLabel) : '' ?>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="dkm-form" hx-post="<?= esc($storeUrl) ?>"
                  hx-target="#dkModalResponse" hx-swap="innerHTML"
                  hx-indicator="#dkSpinner">
                <?= csrf_field() ?>
                <input type="hidden" name="kpi_id" value="<?= $kpiId ?>">

                <div class="modal-body">
                    <div id="dkModalResponse" class="dkm-response"></div>

                    <div class="dkm-rows" data-dk-rows><!-- first row injected by JS --></div>

                    <button type="button" class="dkm-add-row" data-dk-add-row>
                        <i class="fas fa-plus"></i> Add another measurement
                    </button>
                </div>

                <div class="modal-footer dkm-footer">
                    <span class="dkm-count-hint" data-dk-count></span>
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="dkm-save-btn" data-dk-save>
                        <i class="fas fa-floppy-disk"></i><span>Save measurement</span>
                    </button>
                </div>
            </form>

            <!-- Blank row blueprint — cloned and re-indexed by the shared JS. -->
            <template data-dk-row-template>
                <div class="dkm-row" data-dk-row>
                    <div class="dkm-row-head">
                        <span class="dkm-row-badge" data-dk-row-num>1</span>
                        <span class="dkm-row-title" data-dk-row-title>Measurement</span>
                        <button type="button" class="dkm-row-remove" data-dk-row-remove
                                aria-label="Remove this measurement" title="Remove">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </div>

                    <div class="dkm-grid">
                        <div class="dkm-field dkm-col-name">
                            <label>Measurement name *</label>
                            <input type="text" name="measurements[0][name]" maxlength="191" required
                                   placeholder="e.g. Payroll turnaround time" autocomplete="off">
                        </div>
                        <div class="dkm-field dkm-col-desc">
                            <label>Description</label>
                            <input type="text" name="measurements[0][description]" maxlength="500"
                                   placeholder="Optional details or formula notes" autocomplete="off">
                        </div>
                        <div class="dkm-field">
                            <label>Unit</label>
                            <select name="measurements[0][unit]">
                                <?php foreach ($units as $u): ?>
                                    <option value="<?= esc((string) ($u['value'] ?? '')) ?>"><?= esc((string) ($u['label'] ?? '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="dkm-field">
                            <label>Weight (%) *</label>
                            <input type="number" name="measurements[0][weight]" value="100"
                                   min="0" max="100" step="0.01" required>
                        </div>
                        <div class="dkm-field">
                            <label>Polarity</label>
                            <select name="measurements[0][polarity]">
                                <option value="higher_better">↑ Higher is better</option>
                                <option value="lower_better">↓ Lower is better</option>
                            </select>
                        </div>
                        <div class="dkm-field">
                            <label>Frequency</label>
                            <select name="measurements[0][frequency]" data-dk-frequency>
                                <option value="quarterly">Quarterly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                    </div>

                    <?php if ($periods !== []): ?>
                        <div class="dkm-targets" data-dk-targets>
                            <div class="dkm-targets-title"><i class="fas fa-calendar-week"></i> Quarterly commitments</div>
                            <div class="dkm-targets-row">
                                <?php foreach ($periods as $p): ?>
                                    <label class="dkm-target-box">
                                        <span><?= esc((string) ($p['name'] ?? '')) ?></span>
                                        <input type="number" step="0.01"
                                               name="measurements[0][targets][<?= (int) $p['id'] ?>]" placeholder="—">
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    (function () {
        var el = document.getElementById('dkMeasurementsModal');
        if (!el) { return; }
        window.dkOpenModal && window.dkOpenModal(el);
        window.dkModalInit && window.dkModalInit(el);
    })();
</script>