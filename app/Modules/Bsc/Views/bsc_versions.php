<?php $this->extend('master') ?>

<?php $this->section('styles') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/new.css') ?>
</style>

<?php $this->endSection() ?>

<?php $this->section('main') ?>

<?php
$statusDraft = \App\Modules\Bsc\Constants\ScorecardStatus::DRAFT;

$scorecard = $scorecard ?? [];
$versions  = $versions ?? [];
$current   = $current ?? [];
$isDraft   = (string) ($scorecard['status'] ?? $statusDraft) === $statusDraft;

$fmtDate = static function (string $value): string {
    if ($value === '') {
        return 'â€”';
    }

    $ts = strtotime($value);

    return $ts === false ? $value : date('d M Y, H:i', $ts);
};
?>

<div class="bsc-md">

<x-page-head>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <a href="<?= esc($adminLink ?? '#') ?>" class="bsc-icon-btn" aria-label="<?= esc(lang('Bsc.back')) ?>">
                <i class="fas fa-arrow-left fa-20"></i>
            </a>
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="bsc-headline mb-0 text-truncate"><?= esc(lang('Bsc.versionHistory')) ?></h2>
                    <span class="bsc-chip py-0" style="height:24px;font-size:.6875rem;">
                        <?= esc($current['label'] ?? 'v1.0') ?>
                    </span>
                    <span class="bsc-chip <?= $isDraft ? 'warn' : 'ok' ?> py-0" style="height:24px;font-size:.6875rem;">
                        <?= esc($isDraft ? lang('Bsc.draft') : lang('Bsc.published')) ?>
                    </span>
                </div>
                <div class="bsc-body-sm">
                    <?= esc($scorecard['title'] ?? 'â€”') ?> Â· <?= esc($scorecard['owner'] ?? 'â€”') ?>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a class="bsc-outlined-btn" href="<?= esc($showLink ?? '#') ?>">
                <i class="fas fa-eye fa-16"></i> <?= esc(lang('Bsc.viewScorecard')) ?>
            </a>
            <?php if ($isDraft): ?>
                <a class="bsc-outlined-btn" href="<?= esc($editLink ?? '#') ?>">
                    <i class="fas fa-pencil fa-16"></i> <?= esc(lang('Bsc.editScorecard')) ?>
                </a>
                <button type="button" class="bsc-filled-btn"
                        hx-get="<?= esc(site_url(ADMIN_AREA . '/bsc/versions/' . (string) $currentHash . '/create-modal')) ?>"
                        hx-target="#modals-container"
                        hx-swap="innerHTML">
                    <i class="fas fa-layer-group fa-16"></i> <?= esc(lang('Bsc.saveAsNewVersion')) ?>
                </button>
            <?php else: ?>
                <span class="bsc-chip ok py-0 d-inline-flex align-items-center" style="height:32px;font-size:.75rem;">
                    <i class="fas fa-lock fa-12 me-1"></i> <?= esc(lang('Bsc.locked') ?? 'Locked') ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</x-page-head>

<div class="bsc-surface mb-4">
    <div class="bsc-body-sm">
        <i class="fas fa-circle-info fa-14 me-1"></i>
        <?= esc(lang('Bsc.versionHistoryIntro')) ?>
    </div>
</div>

<?php if ($versions === []): ?>
    <div class="bsc-surface">
        <div class="text-center py-5">
            <i class="fas fa-inbox" style="font-size:26px;color:#ced4da;"></i>
            <p class="text-muted small mt-2 mb-0"><?= esc(lang('Bsc.noVersionsYet')) ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="bsc-surface">
        <div class="bsc-surface-head">
            <div class="bsc-surface-icon" style="background:#eaddff;color:#6750a4;">
                <i class="fas fa-code-branch fa-20"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
                <h5 class="bsc-panel-title mb-0"><?= esc(lang('Bsc.versionHistory')) ?></h5>
                <div class="bsc-body-sm"><?= count($versions) ?> <?= esc(lang('Bsc.version')) ?></div>
            </div>
        </div>

        <ol class="bsc-ver-list">
            <?php foreach ($versions as $version): ?>
                <?php
                $isCurrent = (bool) $version['isCurrent'];
                $hasReason = (string) $version['changeReason'] !== '';
                $rowLabel  = (string) $version['label'];
                $newLabel  = (string) ($current['nextLabel'] ?? 'v1.0');
                $isDraftV  = (string) $version['status'] === $statusDraft;
                ?>
                <li class="bsc-ver<?= $isCurrent ? ' is-current' : '' ?>">
                    <span class="bsc-ver-marker" aria-hidden="true">
                        <i class="fas <?= $isCurrent ? 'fa-check' : 'fa-clock-rotate-left' ?> fa-12"></i>
                    </span>

                    <div class="bsc-ver-body">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="bsc-ver-label"><?= esc($rowLabel) ?></span>

                            <?php if ($isCurrent): ?>
                                <span class="bsc-ver-badge is-current"><?= esc(lang('Bsc.currentVersion')) ?></span>
                            <?php endif; ?>

                            <span class="bsc-ver-status <?= $isDraftV ? 'is-draft' : 'is-live' ?>">
                                <?= esc($isDraftV ? lang('Bsc.draft') : lang('Bsc.published')) ?>
                            </span>
                        </div>

                        <div class="bsc-body-sm mt-1">
                            <?= esc(lang('Bsc.versionCreatedOn')) ?> <?= esc($fmtDate((string) $version['createdAt'])) ?>
                        </div>

                        <?php if ($hasReason): ?>
                            <div class="bsc-ver-reason">
                                <i class="fas fa-quote-left fa-12"></i>
                                <span><?= esc((string) $version['changeReason']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="bsc-ver-actions">
                        <?php if ($isCurrent): ?>
                            <?php if ($isDraftV): ?>
                                <a class="bsc-outlined-btn" href="<?= esc($editLink ?? '#') ?>">
                                    <i class="fas fa-pencil fa-14"></i> <?= esc(lang('Bsc.edit')) ?>
                                </a>
                            <?php else: ?>
                                <span class="bsc-chip ok py-0 d-inline-flex align-items-center" style="height:28px;font-size:.75rem;">
                                    <i class="fas fa-lock fa-12 me-1"></i> <?= esc(lang('Bsc.locked') ?? 'Locked') ?>
                                </span>
                            <?php endif; ?>
                        <?php elseif ($isDraft && $version['canRestore']): ?>
                            <?php /* The dialog is served over htmx and swapped into
                                     #modals-container, matching every other modal
                                     in the project; the theme's closeModal() ends it. */ ?>
                            <button type="button" class="bsc-outlined-btn"
                                    hx-get="<?= esc(site_url(ADMIN_AREA . '/bsc/versions/' . (string) $currentHash . '/restore-modal/' . (string) $version['hashId'])) ?>"
                                    hx-target="#modals-container"
                                    hx-swap="innerHTML">
                                <i class="fas fa-rotate-left fa-14"></i>
                                <?= esc(lang('Bsc.restoreThisVersion')) ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
<?php endif; ?>


</div>

<?php $this->endSection() ?>
