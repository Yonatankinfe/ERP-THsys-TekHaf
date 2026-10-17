<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/employee-tasks.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php $plans = (array) ($plans ?? []); ?>
<main class="bsc-employee-work">
    <section class="ew-hero">
        <div class="ew-hero-copy">
            <div class="ew-eyebrow"><span class="ew-eyebrow-dot"></span> BSC SUPERVISOR REVIEW</div>
            <h1>Submitted task plans</h1>
            <p>Review the breakdown and schedule submitted by your direct reports.</p>
        </div>
        <div class="ew-hero-action">
            <a href="<?= esc($bscHomeUrl ?? site_url(ADMIN_AREA . '/bsc/')) ?>" class="ew-quiet-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> BSC overview</a>
            <span class="ew-hero-note"><i class="fas fa-inbox" aria-hidden="true"></i> <?= count($plans) ?> submitted <?= count($plans) === 1 ? 'plan' : 'plans' ?></span>
        </div>
    </section>

    <section class="ew-assigned-section" aria-label="Submitted employee plans">
        <?php if ($plans === []): ?>
            <article class="ew-assignment ew-inbox-empty">
                <span class="ew-empty-icon"><i class="fas fa-inbox" aria-hidden="true"></i></span>
                <h2>No submitted plans yet</h2>
                <p>Plans submitted by your direct reports will appear here.</p>
                <a href="<?= esc($bscHomeUrl ?? site_url(ADMIN_AREA . '/bsc/')) ?>" class="ew-outline-btn">Return to BSC</a>
            </article>
        <?php else: ?>
            <div class="ew-section-title"><div><span class="ew-kicker">AWAITING YOUR REVIEW</span><h2>Team submissions</h2><p>Each submitted version is read-only and remains in the version history.</p></div><span class="ew-section-count"><?= count($plans) ?> plans</span></div>
            <div class="ew-assigned-list">
                <?php foreach ($plans as $plan): ?>
                    <article class="ew-assignment ew-supervisor-plan">
                        <div class="ew-assignment-head">
                            <div class="ew-assignment-title">
                                <span class="ew-wbs-code"><?= esc((string) ($plan['wbsCode'] ?: 'WBS')) ?></span>
                                <div class="ew-assignment-copy">
                                    <h3><?= esc((string) ($plan['taskDescription'] ?: 'Assigned task')) ?></h3>
                                    <p><?= esc((string) ($plan['measurementName'] ?? '')) ?><?= ! empty($plan['departmentName']) ? ' · ' . esc((string) $plan['departmentName']) : '' ?></p>
                                </div>
                            </div>
                            <span class="ew-status-badge is-submitted"><?= esc((string) $plan['label']) ?> · Submitted</span>
                        </div>
                        <div class="ew-inbox-employee">
                            <span class="ew-inbox-avatar"><i class="fas fa-user" aria-hidden="true"></i></span>
                            <span><strong><?= esc((string) ($plan['employeeName'] ?: 'Employee')) ?></strong><small><?= esc((string) ($plan['jobTitle'] ?? '')) ?><?= ! empty($plan['employeeCode']) ? ' · ' . esc((string) $plan['employeeCode']) : '' ?></small></span>
                            <span class="ew-inbox-submitted"><i class="far fa-clock" aria-hidden="true"></i> Submitted <?= esc((string) $plan['submittedAt']) ?></span>
                        </div>
                        <div class="ew-assignment-meta"><span><i class="fas fa-sitemap" aria-hidden="true"></i> <?= esc((string) ($plan['level'] ?? '')) ?></span><span><i class="fas fa-list-check" aria-hidden="true"></i> <?= count((array) $plan['tasks']) ?> breakdown tasks</span></div>
                        <div class="ew-task-tree ew-readonly-tree">
                            <?php foreach ((array) $plan['tasks'] as $task): ?>
                                <div class="ew-task-row" data-depth="<?= (int) ($task['depth'] ?? 1) ?>">
                                    <span class="ew-task-marker"><i class="fas <?= (int) ($task['depth'] ?? 1) > 1 ? 'fa-turn-down' : 'fa-list-check' ?>" aria-hidden="true"></i></span>
                                    <span class="ew-task-main"><strong><?= esc((string) $task['title']) ?></strong><small><?= esc((string) $task['plannedStart']) ?> – <?= esc((string) $task['plannedEnd']) ?> · <?= number_format((float) $task['estimatedHours'], 2) ?> planned hours · <?= number_format((float) $task['progressPct'], 0) ?>% complete<?= ! empty($task['reason']) ? ' · ' . esc((string) $task['reason']) : '' ?></small></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="ew-plan-footer"><div class="ew-plan-note is-locked"><i class="fas fa-lock" aria-hidden="true"></i> Submitted versions are locked.</div></div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<?php $this->endSection() ?>
