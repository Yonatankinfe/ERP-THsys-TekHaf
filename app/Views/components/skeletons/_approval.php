<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Approval & Document Review Pattern
 *
 * Provides a realistic loading placeholder for HTMX-driven document approvals,
 * quotes/proforma review modals, sales invoices, purchase order verifications,
 * and return-to-draft workflows across THSys financial and operational modules.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_approval', [
 *       'rows'       => 5,
 *       'hasParties' => true,
 *       'hasTotals'  => true,
 *       'hasActions' => true,
 *       'label'      => lang('FinancialDocuments.loading'),
 *   ]) ?>
 *
 * @var int|null    $rows       Number of line item rows to render in document table (default 5)
 * @var bool|null   $hasParties Whether to show Sender/Receiver party summary card (default true)
 * @var int|null    $metaCount  Number of metadata tags to show (default 3)
 * @var bool|null   $hasTotals  Whether to show subtotal / tax / total summary (default true)
 * @var bool|null   $hasActions Whether to show bottom approval action buttons (default true)
 * @var string|null $label      Screen reader accessibility status message
 * @var string|null $class      Additional CSS classes for outer container
 */

$rows       = isset($rows) ? (int) $rows : 5;
$hasParties = $hasParties ?? true;
$metaCount  = isset($metaCount) ? (int) $metaCount : 3;
$hasTotals  = $hasTotals ?? true;
$hasActions = $hasActions ?? true;
$class      = $class ?? '';
$label      = $label ?? (function_exists('lang') ? lang('FinancialDocuments.loading') : null) ?? 'Loading approval document...';
?>
<div class="erp-skeleton erp-skeleton-approval <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <!-- Screen Reader Status -->
    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <!-- 1. Parties & Metadata Card -->
        <?php if ($hasParties): ?>
            <div class="erp-skeleton-approval__summary">
                <div class="erp-skeleton-approval__parties">
                    <!-- Party From / Issued By -->
                    <div class="erp-skeleton-approval__party">
                        <span class="erp-skeleton-approval__circle erp-skeleton__shimmer"></span>
                        <div class="erp-skeleton-approval__party-info">
                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 70px;"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 140px;"></span>
                        </div>
                    </div>

                    <!-- Direction Arrow -->
                    <span class="erp-skeleton-approval__arrow erp-skeleton__shimmer"></span>

                    <!-- Party To / Bill To -->
                    <div class="erp-skeleton-approval__party erp-skeleton-approval__party--right">
                        <span class="erp-skeleton-approval__circle erp-skeleton__shimmer"></span>
                        <div class="erp-skeleton-approval__party-info">
                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 60px;"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 160px;"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 100px;"></span>
                        </div>
                    </div>
                </div>

                <!-- Document Metadata (Date, Reference, Status, Terms) -->
                <div class="erp-skeleton-approval__metadata">
                    <?php for ($m = 0; $m < $metaCount; $m++): ?>
                        <div class="erp-skeleton-approval__meta-item">
                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 65px;"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: <?= 55 + (($m % 2) * 20) ?>%;"></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- 2. Items Section Heading -->
        <div class="erp-skeleton-approval__section-heading">
            <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 120px;"></span>
            <span class="erp-skeleton-approval__count erp-skeleton__shimmer"></span>
        </div>

        <!-- 3. Document Items Table -->
        <div class="erp-skeleton-approval__table">
            <!-- Table Header -->
            <div class="erp-skeleton-approval__table-head">
                <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 16px;"></span>
                <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 90px;"></span>
                <span class="erp-skeleton__line erp-skeleton__line--xs text-end ms-auto" style="width: 40px;"></span>
                <span class="erp-skeleton__line erp-skeleton__line--xs text-end ms-auto" style="width: 65px;"></span>
                <span class="erp-skeleton__line erp-skeleton__line--xs text-end ms-auto" style="width: 75px;"></span>
            </div>

            <!-- Table Rows -->
            <?php for ($r = 0; $r < $rows; $r++): ?>
                <div class="erp-skeleton-approval__table-row">
                    <!-- # Index -->
                    <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 16px;"></span>

                    <!-- Description (Title + Code) -->
                    <div class="d-flex flex-column gap-1">
                        <span class="erp-skeleton__line erp-skeleton__line--md" style="width: <?= 60 + (($r % 3) * 15) ?>%;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: <?= 30 + (($r % 2) * 10) ?>%;"></span>
                    </div>

                    <!-- Quantity -->
                    <span class="erp-skeleton__line erp-skeleton__line--sm text-end ms-auto" style="width: 32px;"></span>

                    <!-- Unit Cost -->
                    <span class="erp-skeleton__line erp-skeleton__line--sm text-end ms-auto" style="width: 65px;"></span>

                    <!-- Line Total -->
                    <span class="erp-skeleton__line erp-skeleton__line--md text-end ms-auto" style="width: 80px;"></span>
                </div>
            <?php endfor; ?>

            <!-- 4. Document Totals -->
            <?php if ($hasTotals): ?>
                <div class="erp-skeleton-approval__totals">
                    <div class="erp-skeleton-approval__totals-row">
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 60px;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--sm ms-auto" style="width: 85px;"></span>
                    </div>
                    <div class="erp-skeleton-approval__totals-row">
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 50px;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--sm ms-auto" style="width: 75px;"></span>
                    </div>
                    <div class="erp-skeleton-approval__totals-row pt-2 border-top">
                        <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 75px;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--lg ms-auto" style="width: 110px;"></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- 5. Optional Action Buttons (Reject / Approve) -->
        <?php if ($hasActions): ?>
            <div class="erp-skeleton-approval__footer">
                <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 100px;"></span>
                <div class="d-flex align-items-center gap-2">
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 110px;"></span>
                    <span class="erp-skeleton__btn" style="width: 130px;"></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
