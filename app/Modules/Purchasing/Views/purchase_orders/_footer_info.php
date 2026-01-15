<br>
<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelItemCategory') ?><?= lang('Purchasing.colon') ?></strong> <?= esc(remove_underscore($record->item_type, false)) ?></div>


<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelTerms') ?><?= lang('Purchasing.colon') ?></strong> <?= !empty($record->terms) ? esc($record->terms) : 'N/A' ?></div>
