<?php
// app/Views/item_conversion/partials/item_search_results.php
?>

<?php if (empty($items)): ?>
  <div class="alert alert-warning">
    <i class="bi bi-exclamation-circle"></i> No items found. Try different keywords or create a new master item.
  </div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($items as $item): ?>
      <button 
        type="button"
        class="list-group-item list-group-item-action"
        hx-post="<?= url_to('item-conversion-link-existing') ?>"
        hx-vals='{"pr_item_id": "<?= $pr_item->id ?? '' ?>", "item_id": "<?= $item['id'] ?>"}'
        hx-target="#pr-item-row-<?= $pr_item->id ?? '' ?>"
        hx-swap="outerHTML"
        _="on htmx:afterRequest wait 10ms then call bootstrap.Modal.getInstance(document.getElementById('modal')).hide()">
        
        <div class="d-flex justify-content-between">
          <div>
            <h6 class="mb-1"><?= esc($item['item_name']) ?></h6>
            <p class="mb-1 text-muted small">
              <span class="badge bg-secondary"><?= esc($item['item_code']) ?></span>
              <span class="badge bg-info"><?= esc($item['uom']) ?></span>
              <?php if (!empty($item['category_name'])): ?>
                <span class="badge bg-light text-dark"><?= esc($item['category_name']) ?></span>
              <?php endif; ?>
            </p>
          </div>
          <div>
            <i class="bi bi-arrow-right-circle text-primary"></i>
          </div>
        </div>
      </button>
    <?php endforeach; ?>
  </div>
<?php endif; ?>