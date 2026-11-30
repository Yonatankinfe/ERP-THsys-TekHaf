<?php
$status = strtoupper((string) ($request->status ?? 'DRAFT'));
$hash = rawurlencode((string) $request->hash_id);
$baseUrl = site_url(ADMIN_AREA . '/tires/my-requests/' . $hash);
$priority = strtoupper((string) ($request->priority ?? 'MEDIUM'));
$requestType = ucwords(strtolower(str_replace('_', ' ', (string) ($request->request_type ?? 'Tire request'))));
$inspectionResult = trim((string) ($request->inspection_result ?? ''));
$symptoms = trim((string) ($request->reported_symptoms ?? ''));
$description = trim((string) (($request->problem_description ?? '') ?: ($request->reason ?? '')));
$hasIssueDetails = $symptoms !== '' || $description !== '' || ! empty($request->photo_path);
?>
<div class="modal-backdrop fade show tr-request-modal-backdrop" id="modal-backdrop" aria-hidden="true" onclick="closeTireRequestModal()"></div>
<div class="modal fade show d-block tr-request-modal" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="tireRequestQuickViewTitle">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content tr-quick-view">
            <header class="tr-quick-view-head">
                <div class="tr-quick-view-mark"><i class="fas fa-dot-circle" aria-hidden="true"></i></div>
                <div class="tr-quick-view-title">
                    <span class="tr-eyebrow">TIRE REQUEST</span>
                    <h2 id="tireRequestQuickViewTitle"><?= esc($request->request_number ?: 'Draft request') ?></h2>
                    <p><?= esc($request->plate_number ?? 'Vehicle not recorded') ?> · <?= esc($request->request_date ?? 'No date') ?></p>
                </div>
                <div class="tr-quick-view-head-actions">
                    <span class="<?= esc(\App\Modules\Tire\Constants\TireRequestStatus::badgeClass($status)) ?> tr-quick-view-status"><?= esc(\App\Modules\Tire\Constants\TireRequestStatus::label($status)) ?></span>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeTireRequestModal()"></button>
                </div>
            </header>

            <div class="tr-quick-view-body">
                <section class="tr-quick-view-grid" aria-label="Request overview">
                    <article><small>Request type</small><strong><?= esc($requestType) ?></strong></article>
                    <article><small>Tire position</small><strong><?= esc($request->position_code ?? '—') ?></strong></article>
                    <article><small>Tire</small><strong><?= esc($request->serial_no ?: 'New tire request') ?></strong></article>
                    <article><small>Priority</small><strong><span class="tr-priority tr-priority--<?= esc(strtolower($priority)) ?>"><?= esc($priority) ?></span></strong></article>
                </section>

                <?php if ($hasIssueDetails): ?>
                    <section class="tr-quick-view-issue">
                        <span class="tr-eyebrow">REPORTED ISSUE</span>
                        <?php if ($symptoms !== ''): ?><h3><?= esc($symptoms) ?></h3><?php endif; ?>
                        <?php if ($description !== ''): ?><p><?= nl2br(esc($description)) ?></p><?php endif; ?>
                        <?php if (! empty($request->photo_path)): ?><a class="tr-quick-view-photo" href="<?= esc($baseUrl . '/photo') ?>" target="_blank" rel="noopener"><i class="fas fa-image" aria-hidden="true"></i> View attached photo</a><?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php if ($status !== 'DRAFT' && $inspectionResult !== ''): ?>
                    <section class="tr-quick-view-inspection">
                        <span class="tr-eyebrow">INSPECTION RESULT</span>
                        <strong><?= esc(ucwords(strtolower(str_replace('_', ' ', $inspectionResult)))) ?></strong>
                    </section>
                <?php endif; ?>

                <section class="tr-quick-view-activity">
                    <div class="tr-quick-view-section-heading"><div><span class="tr-eyebrow">RECENT</span><h3>Latest activity</h3></div></div>
                    <?= view('App\\Modules\\Tire\\Views\\driver_requests\\_activity', ['activities' => $activities ?? [], 'compact' => true]) ?>
                </section>
            </div>

            <footer class="tr-quick-view-footer">
                <div class="tr-quick-view-footer-actions">
                    <?php if ($canEdit): ?><a class="erp-btn erp-btn--ghost" href="<?= esc($baseUrl . '/edit') ?>">Edit draft</a><?php endif; ?>
                    <?php if ($canDelete): ?><form method="post" action="<?= esc($baseUrl . '/delete') ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="erp-btn erp-btn--danger" type="submit">Delete draft</button></form><?php endif; ?>
                    <?php if ($canSubmit): ?><form method="post" action="<?= esc($baseUrl . '/submit') ?>" onsubmit="return confirm('Submit this tire request for inspection?')"><?= csrf_field() ?><button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit request</button></form><?php endif; ?>
                    <?php if ($canInspect): ?><a class="erp-btn erp-btn--primary" href="<?= esc($baseUrl) ?>">Inspect request</a><?php endif; ?>
                    <a class="erp-btn erp-btn--ghost tr-quick-view-show" href="<?= esc($baseUrl) ?>">Show</a>
                </div>
            </footer>
        </div>
    </div>
</div>
<script>
window.closeTireRequestModal = function () {
    const container = document.getElementById('modals-container');
    const modal = container?.querySelector('#modal');
    const backdrop = container?.querySelector('#modal-backdrop');
    modal?.classList.remove('show');
    modal?.setAttribute('aria-hidden', 'true');
    backdrop?.classList.remove('show');
    document.body.classList.remove('modal-open');
    window.setTimeout(() => {
        if (container && container.querySelector('#modal') === modal) container.innerHTML = '';
    }, 300);
};
</script>
