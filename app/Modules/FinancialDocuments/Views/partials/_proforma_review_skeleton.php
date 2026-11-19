<?php
/**
 * Proforma review skeleton.
 * Mirrors the visual structure of _proforma_review.php.
 */
$rows = $rows ?? 5;
$label = $label ?? lang('FinancialDocuments.loading');
?>

<div class="erp-modal__body modal-body erp-review-skeleton"
     aria-hidden="true">

    <!-- Issued By / Bill To card -->
    <div class="erp-review-skeleton__summary">

        <div class="erp-review-skeleton__parties">

            <!-- Issued By -->
            <div class="erp-review-skeleton__party">
                <span class="erp-review-skeleton__circle"></span>

                <div class="erp-review-skeleton__party-info">
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--label"></span>
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--name"></span>
                </div>
            </div>

            <!-- Direction arrow -->
            <span class="erp-review-skeleton__arrow"></span>

            <!-- Bill To -->
            <div class="erp-review-skeleton__party erp-review-skeleton__party--right">
                <span class="erp-review-skeleton__circle"></span>

                <div class="erp-review-skeleton__party-info">
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--label"></span>
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--name"></span>
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--phone"></span>
                </div>
            </div>

        </div>

        <!-- Proforma date / Valid until / Status -->
        <div class="erp-review-skeleton__metadata">

            <?php for ($i = 0; $i < 3; $i++): ?>
                <div class="erp-review-skeleton__meta-item">
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--label"></span>
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--date"></span>
                </div>
            <?php endfor; ?>

        </div>
    </div>

    <!-- Items heading -->
    <div class="erp-review-skeleton__section-heading">
        <span class="erp-review-skeleton__line erp-review-skeleton__line--heading"></span>
        <span class="erp-review-skeleton__count"></span>
    </div>

    <!-- Items table -->
    <div class="erp-review-skeleton__table">

        <!-- Table header -->
        <div class="erp-review-skeleton__table-head">
            <span>#</span>
            <span>Description</span>
            <span>Quantity</span>
            <span>Unit Cost</span>
            <span>Line Total</span>
        </div>

        <!-- Table rows -->
        <?php for ($i = 0; $i < (int) $rows; $i++): ?>
            <div class="erp-review-skeleton__table-row">

                <span class="erp-review-skeleton__line erp-review-skeleton__line--number"></span>

                <div class="erp-review-skeleton__description">
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--product"></span>
                    <span class="erp-review-skeleton__line erp-review-skeleton__line--code"></span>
                </div>

                <span class="erp-review-skeleton__line erp-review-skeleton__line--quantity"></span>

                <span class="erp-review-skeleton__line erp-review-skeleton__line--amount"></span>

                <span class="erp-review-skeleton__line erp-review-skeleton__line--amount"></span>

            </div>
        <?php endfor; ?>

    </div>

    <span class="visually-hidden"><?= esc($label) ?></span>

</div>