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
        class="list-group-item list-group-item-action link-item-btn position-relative"
        data-pr-item-id="<?= $pr_item_id ?? '' ?>"
        data-item-id="<?= $item->id ?>"
        hx-post="<?= url_to('item-conversion-link-existing') ?>"
        hx-target="#pr-item-row-<?= $pr_item_id ?? '' ?>"
        hx-swap="outerHTML"
        hx-disabled-elt="this"
        hx-indicator=".btn-spinner-<?= $item->id ?>">    
        

        <!-- Loading overlay -->
        <div class="btn-spinner-<?= $item->id ?> position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-white bg-opacity-75" style="display: none !important;">
          <div class="spinner-border spinner-border-sm text-primary" role="status">
            <span class="visually-hidden">Linking...</span>
          </div>
          <span class="ms-2">Linking...</span>
        </div>            
        
        <div class="d-flex justify-content-between">
          <div>
            <h6 class="mb-1"><?= mb_strtoupper(esc($item->title)) ?></h6>
            <p class="mb-1 text-muted small">
              <span class="badge bg-secondary"><?= esc($item->code) ?></span>
              <span class="badge bg-info"><?= esc($item->uom) ?></span>
              <?php if (!empty($item->category_type)): ?>
                <span class="badge bg-light text-dark"><?= mb_ucfirst(esc($item->category_type)) ?></span>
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