<br>
<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelItemCategory') ?><?= lang('Purchasing.colon') ?></strong> <?= esc(remove_underscore($requisition->item_type, false)) ?></div>

<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelPriority') ?><?= lang('Purchasing.colon') ?></strong> <?= esc(remove_underscore($requisition->priority)) ?></div>

<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelPurposeOfRequest') ?><?= lang('Purchasing.colon') ?></strong> <?= esc($requisition->purpose) ?></div>