<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Primitives Helper & Standalone Renderer
 *
 * Renders individual or grouped skeleton primitives (text lines, avatars,
 * buttons, badges, inputs, blocks) using the centralized design tokens.
 *
 * Can be rendered directly via:
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'text', 'width' => '75%']) ?>
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'avatar', 'size' => 'lg']) ?>
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'button', 'size' => 'sm']) ?>
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'badge', 'size' => 'sm']) ?>
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'rect', 'size' => 'lg']) ?>
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'input']) ?>
 *   <?= view('App\Views\components\skeletons\_primitives', ['type' => 'all']) ?>
 *
 * @var string|null $type   Primitive type: 'text'|'line', 'avatar'|'circle', 'button'|'btn', 'badge'|'chip', 'rect'|'block', 'input', 'label', 'all'
 * @var string|null $size   Size modifier: 'xs', 'sm', 'md', 'lg', 'xl', 'title', 'heading', 'display' (default 'md')
 * @var string|null $width  Safe CSS width (e.g. '60%', '120px', '2.5rem')
 * @var string|null $height Safe CSS height (e.g. '16px', '200px', '4rem')
 * @var int|null    $count  Repeat count, clamped between 1 and 50 (default 1)
 * @var string|null $class  Additional CSS class names
 * @var string|null $label  Screen reader accessibility label
 */

$type  = $type ?? 'text';
$size  = $size ?? 'md';
$count = max(1, min(50, (int) ($count ?? 1)));
$class = $class ?? '';
$label = $label ?? 'Loading...';

// Safely validate and restrict width/height to legitimate CSS dimension values
$cssUnitPattern = '/^(auto|\d+(\.\d+)?(px|%|rem|em|vh|vw))$/i';
$customStyles   = [];

if (! empty($width) && preg_match($cssUnitPattern, trim($width))) {
    $customStyles[] = 'width: ' . trim($width);
}
if (! empty($height) && preg_match($cssUnitPattern, trim($height))) {
    $customStyles[] = 'height: ' . trim($height);
}
$styleAttr = ! empty($customStyles) ? ' style="' . implode('; ', $customStyles) . ';"' : '';
?>
<?php if ($type === 'all'): ?>
    <div class="erp-skeleton erp-skeleton--card <?= esc($class) ?>" role="status" aria-busy="true" aria-live="polite">
        <span class="visually-hidden"><?= esc($label) ?></span>
        <div aria-hidden="true" class="d-flex flex-column gap-3">
            <div>
                <span class="erp-skeleton__label"></span>
                <span class="erp-skeleton__line erp-skeleton__line--title erp-skeleton__line--w-50"></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="erp-skeleton__avatar erp-skeleton__avatar--md"></span>
                <div class="flex-grow-1 d-flex flex-column gap-1">
                    <span class="erp-skeleton__line erp-skeleton__line--md erp-skeleton__line--w-75"></span>
                    <span class="erp-skeleton__line erp-skeleton__line--sm erp-skeleton__line--w-33"></span>
                </div>
                <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
                <span class="erp-skeleton__btn erp-skeleton__btn--sm"></span>
            </div>
            <span class="erp-skeleton__input"></span>
            <span class="erp-skeleton__rect erp-skeleton__rect--md"></span>
        </div>
    </div>
<?php else: ?>
    <?php for ($i = 0; $i < $count; $i++): ?>
        <?php if ($type === 'text' || $type === 'line'): ?>
            <span class="erp-skeleton__line erp-skeleton__line--<?= esc($size) ?> <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php elseif ($type === 'avatar' || $type === 'circle'): ?>
            <span class="erp-skeleton__avatar erp-skeleton__avatar--<?= esc($size) ?> <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php elseif ($type === 'button' || $type === 'btn'): ?>
            <span class="erp-skeleton__btn erp-skeleton__btn--<?= esc($size) ?> <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php elseif ($type === 'badge' || $type === 'chip'): ?>
            <span class="erp-skeleton__badge erp-skeleton__badge--<?= esc($size) ?> <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php elseif ($type === 'rect' || $type === 'block'): ?>
            <span class="erp-skeleton__rect erp-skeleton__rect--<?= esc($size) ?> <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php elseif ($type === 'input'): ?>
            <span class="erp-skeleton__input erp-skeleton__input--<?= esc($size) ?> <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php elseif ($type === 'label'): ?>
            <span class="erp-skeleton__label <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php else: ?>
            <span class="erp-skeleton__primitive <?= esc($class) ?>"<?= $styleAttr ?> aria-hidden="true"></span>
        <?php endif; ?>
    <?php endfor; ?>
<?php endif; ?>
