<br>
<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelItemCategory') ?><?= lang('Purchasing.colon') ?></strong> <?= esc(remove_underscore($order->item_type, false)) ?></div>


<div class="mb-1 text-uppercase"><strong><?= lang('Purchasing.labelTerms') ?><?= lang('Purchasing.colon') ?></strong> <?= !empty($order->terms) ? esc($order->terms) : 'N/A' ?></div>
