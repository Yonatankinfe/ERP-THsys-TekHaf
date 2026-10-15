<?php
/**
 * Edit ONE department measurement — htmx modal fragment.
 *
 * Expected variables: $updateUrl, $measurement, $kpiName, $deptLabel, $periods, $units
 */
 $updateUrl = (string) ($updateUrl ?? '');
 $m         = (array) ($measurement ?? []);
 $kpiName   = (string) ($kpiName ?? '');
 $deptLabel = (string) ($deptLabel ?? '');
 $periods   = (array) ($periods ?? []);
 $units     = (array) ($units ?? []);

 $frequency = (string) ($m['frequency'] ?? 'quarterly');
 $polarity  = (string) ($m['polarity'] ?? 'higher_better');
 $unit      = (string) ($m['unit'] ?? '');
 $weight    = rtrim(rtrim(number_format((float) ($m['weight'] ?? 0), 2), '0'), '.');
?>
<div class="modal fade dkm-modal" id="dkEditMeasurementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header dkm-header">
                <div class="dkm-header-left">
                    <span class="dkm-header-ic"><i class="fas fa-pen-to-square"></i></span>
                    <div class="min-w-0">
                        <h5 class="modal-title">Edit measurement</h5>
                        <div class="dkm-header-sub">
                            <strong><?= esc($kpiName) ?></strong><?= $deptLabel !== '' ? ' · ' . esc($deptLabel) : '' ?>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="dkm-form" hx-post="<?= esc($updateUrl) ?>"
                  hx-target="#dkModalResponse" hx-swap="innerHTML"
                  hx-indicator="#dkSpinner">
                <?= csrf_field() ?>

                <div class="modal-body">
                    <div id="dkModalResponse" class="dkm-response"></div>

                    <div class="dkm-rows">
                        <div class="dkm-row">
                            <div class="dkm-row-head">
                                <span class="dkm-row-badge"><i class="fas fa-gauge-high"></i></span>
                                <span class="dkm-row-title"><?= esc((string) ($m['name'] ?? '')) ?></span>
                            </div>

                            <div class="dkm-grid">
                                <div class="dkm-field dkm-col-name">
                                    <label>Measurement name *</label>
                                    <input type="text" name="name" maxlength="191" required
                                           value="<?= esc((string) ($m['name'] ?? '')) ?>">
                                </div>

                                <div class="dkm-field">
                                    <label>Unit</label>
                                    <select name="unit">
                                        <?php foreach ($units as $u): ?>
                                            <?php $sel = ((string) ($u['value'] ?? '')) === $unit ? ' selected' : ''; ?>
                                            <option value="<?= esc((string) ($u['value'] ?? '')) ?>"<?= $sel ?>><?= esc((string) ($u['label'] ?? '')) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="dkm-field">
                                    <label>Weight (%) *</label>
                                    <input type="number" name="weight" value="<?= esc($weight) ?>"
                                           min="0" max="100" step="0.01" required>
                                </div>
                                <div class="dkm-field">
                                    <label>Polarity</label>
                                    <select name="polarity">
                                        <option value="higher_better"<?= $polarity !== 'lower_better' ? ' selected' : '' ?>>↑ Higher is better</option>
                                        <option value="lower_better"<?= $polarity === 'lower_better' ? ' selected' : '' ?>>↓ Lower is better</option>
                                    </select>
                                </div>
                                <div class="dkm-field">
                                    <label>Frequency</label>
                                    <select name="frequency" data-dk-frequency>
                                        <option value="quarterly"<?= $frequency !== 'monthly' ? ' selected' : '' ?>>Quarterly</option>
                                        <option value="monthly"<?= $frequency === 'monthly' ? ' selected' : '' ?>>Monthly</option>
                                    </select>
                                </div>
                            </div>

                            <?php if ($periods !== []): ?>
                                <div class="dkm-targets<?= $frequency !== 'quarterly' ? ' d-none' : '' ?>" data-dk-targets>
                                    <div class="dkm-targets-title">
                                        <i class="fas fa-calendar-week"></i> Quarterly commitments
                                    </div>
                                    <br/>
                                    <div class="dkm-targets-col">
                                        <?php foreach ($periods as $p): ?>
                                            <?php $pid = (int) $p['id']; ?>
                                            <?php
                                                $targetValue = $m['targets'][$pid] ?? '';
                                                // If this is the specific KPI and the target is empty, set the default
                                                if ($targetValue === '' && $kpiName === 'የወጪ ቅነሳ መጠን የዳሰሳ ጥናት ማከናወን (%)') {
                                                    switch (trim($p['name'])) {
                                                        case 'Q2':
                                                            $targetValue = 45;
                                                            break;
                                                        case 'Q3':
                                                            $targetValue = 78;
                                                            break;
                                                        case 'Q4':
                                                            $targetValue = 34;
                                                            break;
                                                    }
                                                }
                                            ?>
                                            <label class="dkm-target-box">
                                                <span><?= esc((string) ($p['name'] ?? '')) ?></span>
                                                <input type="number" step="0.01" name="targets[<?= $pid ?>]"
                                                       value="<?= esc($targetValue) ?>" placeholder="—">
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer dkm-footer">
                    
                    <button type="submit" class="dkm-save-btn" data-dk-save>
                        <i class="fas fa-floppy-disk"></i><span>Save changes</span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var el = document.getElementById('dkEditMeasurementModal');
        if (!el) { return; }
        window.dkOpenModal && window.dkOpenModal(el);
        window.dkModalInit && window.dkModalInit(el);
    })();
</script>