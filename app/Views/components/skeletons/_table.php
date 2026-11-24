<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Table Pattern
 *
 * Provides a realistic loading placeholder for HTMX-driven DataTables,
 * paginated lists, tabbed customer tables, and searchable data grids.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_table', [
 *       'cols'          => 7,
 *       'rows'          => 5,
 *       'hasSelection'  => false,
 *       'hasActions'    => true,
 *       'identityType'  => 'simple', // 'simple' or 'avatar'
 *       'density'       => 'compact', // 'compact' or 'standard'
 *       'hasToolbar'    => true,
 *       'hasHeader'     => true,
 *       'hasPagination' => true,
 *       'card'          => false,
 *       'label'         => lang('Clients.loading'),
 *   ]) ?>
 *
 * @var int|null    $cols          Total columns to render (default 5)
 * @var int|null    $rows          Number of skeleton rows to render (default 5, clamped 1-100)
 * @var bool|null   $hasSelection  Whether to render selection checkbox column (default false)
 * @var bool|null   $hasActions    Whether to render action buttons column (default true)
 * @var string|null $identityType  Identity column style: 'simple' or 'avatar' (default 'simple')
 * @var bool|null   $hasAvatar     Shorthand boolean: true sets identityType to 'avatar'
 * @var string|null $density       Row height and spacing: 'standard' or 'compact' (default 'standard')
 * @var bool|null   $compact       Shorthand boolean: true sets density to 'compact'
 * @var bool|null   $hasToolbar    Whether to show search & filter toolbar (default true)
 * @var bool|null   $hasHeader     Whether to show table header row (default true)
 * @var bool|null   $hasPagination Whether to show pagination bar (default true)
 * @var bool|null   $card          Whether to wrap in an ERP card container (default false)
 * @var bool|null   $bordered      Whether table wrap has border when card is false (default true)
 * @var string|null $label         Screen reader accessibility status message
 * @var string|null $class         Additional CSS classes for outer container
 */

$rows          = max(1, min(100, (int) ($rows ?? 5)));
$hasToolbar    = $hasToolbar ?? true;
$hasHeader     = $hasHeader ?? true;
$hasPagination = $hasPagination ?? true;
$card          = $card ?? false;
$bordered      = $bordered ?? true;
$class         = $class ?? '';
$label         = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading table data...';

// Configuration: Selection, Actions, Identity, Density
$showSelection = (bool) ($hasSelection ?? false);
$showActions   = (bool) ($hasActions ?? true);
$isAvatarId    = ($identityType ?? ($hasAvatar ?? false ? 'avatar' : 'simple')) === 'avatar';
$isCompact     = ($density ?? ($compact ?? false ? 'compact' : 'standard')) === 'compact';

// Column count calculation: guarantees total rendered columns strictly equals $totalCols
$minCols       = ($showSelection ? 1 : 0) + ($showActions ? 1 : 0) + 1;
$totalCols     = max($minCols, (int) ($cols ?? 5));
$dataColsCount = $totalCols - ($showSelection ? 1 : 0) - ($showActions ? 1 : 0) - 1;
?>
<div class="erp-skeleton erp-skeleton-table <?= $card ? 'erp-skeleton-table--card' : '' ?> <?= $isCompact ? 'erp-skeleton-table--compact' : '' ?> <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <!-- Screen Reader Status -->
    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <!-- Optional Search & Filter Toolbar -->
        <?php if ($hasToolbar): ?>
            <div class="erp-skeleton-table__toolbar">
                <div class="d-flex align-items-center gap-2">
                    <span class="erp-skeleton__input erp-skeleton-table__search"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 86px;"></span>
                </div>
                <div class="erp-skeleton-table__filters">
                    <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 100px;"></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Table Container (matches .erp-table-wrap, avoids nested card wrappers) -->
        <div class="erp-skeleton-table__wrap <?= ! $card && $bordered ? 'erp-skeleton-table__wrap--bordered' : '' ?>">
            <table class="erp-skeleton-table__table">
                <?php if ($hasHeader): ?>
                    <thead>
                        <tr class="erp-skeleton-table__th-row">
                            <!-- 1. Selection Column (Optional) -->
                            <?php if ($showSelection): ?>
                                <th class="erp-skeleton-table__th erp-skeleton-table__cell--selection">
                                    <span class="erp-skeleton__rect" style="width: 16px; height: 16px; border-radius: 4px; margin: 0 auto;"></span>
                                </th>
                            <?php endif; ?>

                            <!-- 2. Primary Identity Column Header -->
                            <th class="erp-skeleton-table__th" style="<?= $isAvatarId ? 'width: 28%; min-width: 180px;' : 'width: 22%; min-width: 140px;' ?>">
                                <span class="erp-skeleton__line erp-skeleton__line--sm erp-skeleton__line--w-60"></span>
                            </th>

                            <!-- 3. Dynamic Data Columns Headers -->
                            <?php for ($d = 0; $d < $dataColsCount; $d++): ?>
                                <th class="erp-skeleton-table__th">
                                    <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: <?= 40 + (($d % 4) * 15) ?>%;"></span>
                                </th>
                            <?php endfor; ?>

                            <!-- 4. Actions Column Header (Optional) -->
                            <?php if ($showActions): ?>
                                <th class="erp-skeleton-table__th erp-skeleton-table__cell--actions">
                                    <span class="erp-skeleton__line erp-skeleton__line--sm erp-skeleton__line--w-75 ms-auto"></span>
                                </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                <?php endif; ?>

                <tbody>
                    <?php for ($r = 0; $r < $rows; $r++): ?>
                        <tr class="erp-skeleton-table__tr">
                            <!-- 1. Selection Column Cell (Optional) -->
                            <?php if ($showSelection): ?>
                                <td class="erp-skeleton-table__td erp-skeleton-table__cell--selection">
                                    <span class="erp-skeleton__rect" style="width: 16px; height: 16px; border-radius: 4px; margin: 0 auto;"></span>
                                </td>
                            <?php endif; ?>

                            <!-- 2. Primary Identity Cell (Avatar or Simple Text) -->
                            <td class="erp-skeleton-table__td" style="<?= $isAvatarId ? 'width: 28%; min-width: 180px;' : 'width: 22%; min-width: 140px;' ?>">
                                <?php if ($isAvatarId): ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="erp-skeleton__avatar <?= $isCompact ? 'erp-skeleton__avatar--xs' : 'erp-skeleton__avatar--sm' ?>"></span>
                                        <div class="d-flex flex-column gap-1 flex-grow-1">
                                            <span class="erp-skeleton__line <?= $isCompact ? 'erp-skeleton__line--sm' : 'erp-skeleton__line--md' ?>" style="width: <?= 55 + (($r % 3) * 15) ?>%;"></span>
                                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: <?= 35 + (($r % 2) * 15) ?>%;"></span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="erp-skeleton__line <?= $isCompact ? 'erp-skeleton__line--sm' : 'erp-skeleton__line--md' ?>" style="width: <?= 60 + (($r % 4) * 10) ?>%;"></span>
                                <?php endif; ?>
                            </td>

                            <!-- 3. Dynamic Data Columns Cells (Guarantees exact column count) -->
                            <?php for ($d = 0; $d < $dataColsCount; $d++): ?>
                                <td class="erp-skeleton-table__td">
                                    <?php if ($d === 0): ?>
                                        <!-- Status chip or badge -->
                                        <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
                                    <?php elseif ($d === 1): ?>
                                        <!-- Date or Reference code -->
                                        <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: <?= 50 + (($r % 4) * 10) ?>%;"></span>
                                    <?php elseif ($d === $dataColsCount - 1 && $dataColsCount > 2): ?>
                                        <!-- Numeric / Amount / Right-aligned metric -->
                                        <span class="erp-skeleton__line <?= $isCompact ? 'erp-skeleton__line--sm' : 'erp-skeleton__line--md' ?>" style="width: 65%;"></span>
                                    <?php else: ?>
                                        <!-- General text field -->
                                        <span class="erp-skeleton__line <?= $isCompact ? 'erp-skeleton__line--sm' : 'erp-skeleton__line--md' ?>" style="width: <?= 45 + ((($d + $r) % 4) * 12) ?>%;"></span>
                                    <?php endif; ?>
                                </td>
                            <?php endfor; ?>

                            <!-- 4. Actions Column Cell (Optional) -->
                            <?php if ($showActions): ?>
                                <td class="erp-skeleton-table__td erp-skeleton-table__cell--actions">
                                    <div class="d-inline-flex align-items-center gap-1 justify-content-end">
                                        <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                                        <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <!-- Optional Pagination Footer -->
        <?php if ($hasPagination): ?>
            <div class="erp-skeleton-table__pagination">
                <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: 140px;"></span>
                <div class="d-flex align-items-center gap-1">
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 60px;"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 60px;"></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
