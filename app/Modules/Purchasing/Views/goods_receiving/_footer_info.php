<?php
// app/Modules/Purchasing/Views/goods_receiving/_footer_info.php

/**
 * @var object $grv The GRV object
 */
?>

<?php if (!empty($grv->terms) || !empty($grv->memos) || !empty($grv->notes) || !empty($grv->inspection_notes)): ?>
    <div class="row mt-4">
        <?php if (!empty($grv->terms)): ?>
            <div class="col-md-6 mb-3">
                <h6><?= lang('Purchasing.terms') ?></h6>
                <p><?= nl2br(esc($grv->terms)) ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($grv->memos)): ?>
            <div class="col-md-6 mb-3">
                <h6><?= lang('Purchasing.memos') ?></h6>
                <p><?= nl2br(esc($grv->memos)) ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($grv->notes)): ?>
            <div class="col-12 mb-3">
                <h6><?= lang('Purchasing.notes') ?></h6>
                <p><?= nl2br(esc($grv->notes)) ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($grv->inspection_notes)): ?>
            <div class="col-12">
                <h6><?= lang('Purchasing.inspectionNotes') ?></h6>
                <p><?= nl2br(esc($grv->inspection_notes)) ?></p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>