<?php
/**
 * Read-only measurement list for ONE corporate KPI on the department KPI
 * board. Rendered inside <div id="dk-measurements-{kpiId}"> and re-rendered
 * by the controller as an hx-swap-oob fragment after every modal save.
 *
 * Expected variables:
 *   $kpiId, $kpiName, $measurements, $periods, $isLocked,
 *   $modalUrl, $editBaseUrl, $deleteBaseUrl
 */
 $measurements  = (array) ($measurements ?? []);
 $periods       = (array) ($periods ?? []);
 $isLocked      = ! empty($isLocked);
 $modalUrl      = (string) ($modalUrl ?? '');
 $editBase      = (string) ($editBaseUrl ?? '');
 $deleteBase    = (string) ($deleteBaseUrl ?? '');

 $weightSum = 0.0;
foreach ($measurements as $m) {
    $weightSum += (float) ($m['weight'] ?? 0);
}

 $fmtW = static fn (float $w): string => rtrim(rtrim(number_format($w, 2), '0'), '.');
?>
<div class="dkm-list" data-dk-list>

    <?php if ($measurements === []): ?>
        <div class="dkm-empty">
            <i class="fas fa-diagram-project"></i>
            <p class="mb-0">No measurements yet for this KPI.</p>
            <?php if (! $isLocked): ?>
                <span class="dkm-empty-hint">Cascade it into specific department measurements below.</span>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php foreach ($measurements as $m): ?>
            <?php
            $id   = (int) ($m['id'] ?? 0);
            $tgts = (array) ($m['targets'] ?? []);
            ?>
            <div class="dkm-card">
                

                <div class="dkm-card-main">
                    <div class="dkm-name">
                        <i class="fas fa-gauge-high"></i>
                        <span class="text-truncate"><?= esc((string) ($m['name'] ?? '')) ?></span>
                    </div>
                    <?php if ((string) ($m['description'] ?? '') !== ''): ?>
                        <div class="dkm-desc text-truncate"><?= esc((string) $m['description']) ?></div>
                    <?php endif; ?>

                    <div class="dkm-meta">
                        <span class="dkm-tag is-weight"><i class="fas fa-scale-balanced"></i> <?= esc($fmtW((float) ($m['weight'] ?? 0))) ?>%</span>
                        <?php if ((string) ($m['unit_label'] ?? '') !== ''): ?>
                            <span class="dkm-tag"><i class="fas fa-ruler"></i> <?= esc((string) $m['unit_label']) ?></span>
                        <?php endif; ?>
                        <span class="dkm-tag"><?= ($m['polarity'] ?? '') === 'lower_better' ? '↓ lower' : '↑ higher' ?> is better</span>
                        <span class="dkm-tag"><i class="fas fa-calendar"></i> <?= esc(ucfirst((string) ($m['frequency'] ?? 'quarterly'))) ?></span>
                    </div>

                    <?php if ($periods !== [] && $tgts !== []): ?>
                        <div class="dkm-targets">
                            <?php foreach ($periods as $p): ?>
                                <?php $v = (string) ($tgts[(int) $p['id']] ?? ''); ?>
                                <span class="dkm-tgt">
                                    <span><?= esc((string) ($p['name'] ?? '')) ?></span>
                                    <b><?= $v !== '' ? esc($v) : '—' ?></b>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (! $isLocked && $id > 0): ?>
                    <div class="dkm-actions">
                        <button type="button" class="dkm-act" title="Edit measurement"
                                hx-get="<?= esc($editBase . '/' . $id) ?>"
                                hx-target="#modals-container" hx-swap="innerHTML"
                                hx-indicator="#dkSpinner">
                            <i class="fas fa-pen"></i>
                        </button>
                        <button type="button" class="dkm-act is-danger" title="Delete measurement"
                                hx-get="<?= esc($deleteBase . '/' . $id) ?>"
                                hx-target="#modals-container" hx-swap="innerHTML"
                                hx-indicator="#dkSpinner">
                            <i class="fas fa-trash-can"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div class="col-sm -2">
            <div class="dkm-sum <?= abs($weightSum - 100) < 0.05 ? 'ok' : 'warn' ?>">
                <i class="fas fa-scale-unbalanced"></i> Total weight <?= esc($fmtW($weightSum)) ?>%
            </div>
        </div>
    <?php endif; ?>

    <?php if (! $isLocked): ?>
        <div class="col-sm-4">
            <button type="button" class="dkm-add"
                    hx-get="<?= esc($modalUrl) ?>"
                    hx-target="#modals-container" hx-swap="innerHTML"
                    hx-indicator="#dkSpinner">
                <i class="fas fa-plus"></i> Add measurement<?= $measurements !== [] ? 's' : '' ?>
            </button>
    </div>
    <?php endif; ?>
</div>