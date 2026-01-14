<tr class="hover-reveal-row" 
      id="pr-item-row-<?= $pr_item->id ?>"
      data-row-number="<?= $serialNumber ?>">
  <td><?= $serialNumber ?></td>
  <td><?= esc(mb_strtoupper($pr_item->code)) ?></td>
  <td>
    <?= esc(mb_strtoupper($pr_item->description)) ?>
    <?php if ($pr_item->is_matched): ?>
      <span class="badge bg-success ms-2">
        <i class="bi bi-check-circle"></i> Linked
      </span>
    <?php endif; ?>
  </td>
  <td><?= esc(mb_strtoupper($pr_item->unit_of_measure)) ?></td>
  <td><?= esc(number_format($pr_item->quantity, 0)) ?></td>
  <td><?= esc($pr_item->notes) ?></td>
  <td>
    <?php if (!$pr_item->item_id): ?>
      <button 
        hx-get="<?= url_to('item-conversion-show-modal', intval($pr_item->id)) ?>"
        hx-target="#modals-container"
        hx-trigger="click"
        hx-swap="innerHTML"
        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
        class="btn btn-outline-primary btn-sm rounded-pill hover-button">
        <i class="bi bi-link-45deg"></i> Link Item
      </button>
    <?php else: ?>
      <span class="text-success">
        <i class="bi bi-check-circle-fill"></i> Linked
      </span>
    <?php endif; ?>
  </td>
</tr>