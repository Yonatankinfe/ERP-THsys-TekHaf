<br>
<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelItemCategory') ?><?= lang('Purchasing.colon') ?></strong> <?= esc(remove_underscore($grv->item_type, false)) ?></div>

<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelMemo') ?><?= lang('Purchasing.colon') ?></strong> <?= !empty($grv->memos) ? esc($grv->memos) : 'N/A' ?></div>

<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelSupplierInvoiceNumber') ?><?= lang('Purchasing.colon') ?></strong> <?= !empty($grv->supplier_delivery_note_number) ? esc($grv->supplier_delivery_note_number) : 'N/A' ?></div>


<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelTerms') ?><?= lang('Purchasing.colon') ?></strong> <?= !empty($grv->terms) ? esc($grv->terms) : 'N/A' ?></div>
