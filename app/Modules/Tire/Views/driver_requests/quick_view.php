<?php
$status = strtoupper((string) ($request->status ?? 'DRAFT'));
$hash = rawurlencode((string) $request->hash_id);
$baseUrl = site_url(ADMIN_AREA . '/tires/my-requests/' . $hash);
$priority = strtoupper((string) ($request->priority ?? 'MEDIUM'));
$tirePositionSummary = (($request->serial_no ?? '') ?: 'New tire request') . ' · ' . (($request->position_code ?? '') ?: '—');
$requestType = ucwords(strtolower(str_replace('_', ' ', (string) ($request->request_type ?? 'Tire request'))));
$inspectionResult = trim((string) ($request->inspection_result ?? ''));
$symptoms = trim((string) ($request->reported_symptoms ?? ''));
$description = trim((string) (($request->problem_description ?? '') ?: ($request->reason ?? '')));
$hasIssueDetails = $symptoms !== '' || $description !== '' || ! empty($request->photo_path);
$hasQuickViewActions = ! empty($canEdit) || ! empty($canDelete) || ! empty($canSubmit) || ! empty($canInspect);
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

            <footer class="erp-modal__foot tr-quick-view-footer">
                <div class="tr-quick-view-footer-actions">
                    <a class="erp-modal__btn erp-modal__btn--ghost tr-quick-view-show" href="<?= esc($baseUrl) ?>">Show</a>
                    <?php if ($hasQuickViewActions): ?>
                        <div class="dropup tr-quick-view-dropdown">
                            <button type="button" class="erp-modal__btn erp-modal__btn--primary dropdown-toggle" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" aria-expanded="false">
                                <i class="fas fa-sliders-h" aria-hidden="true"></i>Action
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <?php if (! empty($canEdit)): ?><li><a class="dropdown-item" href="<?= esc($baseUrl . '/edit') ?>"><i class="fas fa-pen" aria-hidden="true"></i>Edit draft</a></li><?php endif; ?>
                                <?php if (! empty($canSubmit)): ?><li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#submit-tire-request-modal" data-submit-request-url="<?= esc($baseUrl . '/submit') ?>" data-submit-request-number="<?= esc($request->request_number ?: 'Draft request') ?>" data-submit-vehicle="<?= esc(($request->plate_number ?? '') ?: 'Vehicle not recorded') ?>" data-submit-tire-position="<?= esc($tirePositionSummary) ?>" data-submit-priority="<?= esc(ucfirst(strtolower($priority))) ?>"><i class="fas fa-paper-plane" aria-hidden="true"></i>Submit request</button></li><?php endif; ?>
                                <?php if (! empty($canInspect)): ?><li><a class="dropdown-item" href="<?= esc($baseUrl) ?>"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Inspect request</a></li><?php endif; ?>
                                <?php if (! empty($canDelete)): ?>
                                    <?php if (! empty($canEdit) || ! empty($canSubmit) || ! empty($canInspect)): ?><li><hr class="dropdown-divider mx-2 my-1"></li><?php endif; ?>
                                    <li><form method="post" action="<?= esc($baseUrl . '/delete') ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i>Delete draft</button></form></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <button type="button" class="erp-modal__btn erp-modal__btn--ghost opacity-50" disabled title="No actions available for this request"><i class="fas fa-sliders-h" aria-hidden="true"></i>Action</button>
                    <?php endif; ?>
                    <button type="button" class="erp-modal__btn erp-modal__btn--ghost" onclick="closeTireRequestModal()">Cancel</button>
                </div>
            </footer>
        </div>
    </div>
</div>
<?php include __DIR__ . '/_quick_view_scripts.php'; ?>
