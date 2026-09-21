<?php helper('form'); ?>

<style>
    #periodsTable { margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
    #periodsTable thead th {
        background: #fafbfc; border-bottom: 1px solid #e9ecef;
        padding: 0.95rem 1.25rem; font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.7px; color: #6c757d; white-space: nowrap;
    }
    #periodsTable tbody td { padding: 1rem 1.25rem; border-bottom: 1px solid #f1f3f5; vertical-align: middle; }
    #periodsTable tbody tr:last-child td { border-bottom: none; }
    #periodsTable tbody tr { transition: background 0.15s ease; }
    #periodsTable tbody tr:hover { background: #fcfcfd; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-1"><?= lang('Bsc.periods') ?></h5>
        <div class="text-muted small"><?= lang('Bsc.periodsHint') ?></div>
    </div>
    <button type="button"
            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2"
            hx-get="<?= url_to('bsc-period-add') ?>"
            hx-target="#modals-container"
            hx-swap="innerHTML">
        <i data-lucide="plus" style="width:16px;height:16px;"></i>
        <?= lang('Bsc.addPeriod') ?>
    </button>
</div>

<?php if (empty($periods)): ?>
    <div class="empty-state-box">
        <i data-lucide="calendar-off" style="width:36px;height:36px;color:#adb5bd;"></i>
        <p class="text-muted mb-0 mt-2"><?= lang('Bsc.noPeriods') ?></p>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 threshold-table-wrap">
        <div class="table-responsive">
            <table class="table align-middle" id="periodsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><?= lang('Bsc.period') ?></th>
                        <th><?= lang('Bsc.quarter') ?></th>
                        <th><?= lang('Bsc.startDate') ?></th>
                        <th><?= lang('Bsc.ethiopianDate') ?></th>
                        <th><?= lang('Bsc.endDate') ?></th>
                        <th><?= lang('Bsc.ethiopianDate') ?></th>
                        <th><?= lang('Bsc.duration') ?></th>
                        <th><?= lang('Bsc.status') ?></th>
                        <th class="text-end"><?= lang('Bsc.actions') ?: 'Actions' ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($periods as $period): ?>
                        <tr>
                            <td class="text-muted small"><?= $i++ ?></td>
                            <td style="max-width:240px;">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold"><?= esc($period->name) ?></span>
                                    <?php if ($period->isCurrent()): ?>
                                        <span class="badge rounded-pill bg-primary-subtle text-primary"><?= lang('Bsc.currentPeriod') ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($period->description): ?>
                                    <div class="text-muted small text-truncate"><?= esc($period->description) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="background:#f8f9fa;color:#495057;border:1px solid #e9ecef;"><?= esc($period->quarterLabel()) ?></span>
                            </td>
                            <td class="small"><?= esc($period->start_date->format('M d, Y')) ?></td>
                            <td class="small text-muted">
                                <!-- Ethiopian date rendered client-side via andegna/calendar -->
                                <span data-eth-date="<?= esc($period->start_date->toDateString()) ?>">—</span>
                            </td>
                            <td class="small"><?= esc($period->end_date->format('M d, Y')) ?></td>
                            <td class="small text-muted">
                                <span data-eth-date="<?= esc($period->end_date->toDateString()) ?>">—</span>
                            </td>
                            <td class="small"><?= (int) $period->durationDays() ?></td>
                            <td>
                                <form class="d-inline" hx-post="<?= url_to('bsc-period-toggle', $period->id) ?>" hx-swap="innerHTML">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm rounded-pill fw-semibold px-3 <?= $period->is_active ? 'btn-success' : 'btn-outline-secondary' ?>">
                                        <?= $period->is_active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn-icon" title="<?= lang('Bsc.show') ?: 'View' ?>"
                                            hx-get="<?= url_to('bsc-period-show', $period->id) ?>" hx-target="#modals-container" hx-swap="innerHTML">
                                        <i data-lucide="eye" style="width:16px;height:16px;"></i>
                                    </button>
                                    <button type="button" class="btn-icon" title="<?= lang('Bsc.edit') ?: 'Edit' ?>"
                                            hx-get="<?= url_to('bsc-period-edit', $period->id) ?>" hx-target="#modals-container" hx-swap="innerHTML">
                                        <i data-lucide="pencil" style="width:16px;height:16px;"></i>
                                    </button>
                                    <button type="button" class="btn-icon text-danger" title="<?= lang('Bsc.delete') ?>"
                                            hx-get="<?= url_to('bsc-period-delete', $period->id) ?>" hx-target="#modals-container" hx-swap="innerHTML">
                                        <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>lucide.createIcons();</script>

<!-- andegna/calendar adapter — renders the Ethiopian columns above -->
<?= view('App\Modules\Bsc\Views\setting\_ethiopian_js') ?>