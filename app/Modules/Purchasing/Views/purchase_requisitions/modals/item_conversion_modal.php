<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">


<div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="modalLabel">
          <i class="fas fa-cube me-1"></i> Convert free text item to master item
        </h5>
        
        <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
      </div>
      
      <div class="modal-body">
        <!-- Current Free Text Item Info -->
        <x-admin-box>
            <h5 class="alert-heading">Current free text entry</h5>
            <table class="table table-sm table-borderless mb-0">
              <tr>
                <td class="fw-bold" style="width: 150px;">Description:</td>
                <td><?= esc($pr_item->description) ?></td>
              </tr>
              <tr>
                <td class="fw-bold">Code:</td>
                <td><?= esc($pr_item->code) ?: '<span class="text-muted">Not specified</span>' ?></td>
              </tr>
              <tr>
                <td class="fw-bold">UOM:</td>
                <td><?= esc($pr_item->unit_of_measure) ?></td>
              </tr>
              <tr>
                <td class="fw-bold">Quantity:</td>
                <td><?= number_format($pr_item->quantity, 2) ?></td>
              </tr>
            </table>
        </x-admin-box>

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs" id="conversionTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="suggested-tab" data-bs-toggle="tab" data-bs-target="#suggested" type="button">
              <i class="bi bi-lightbulb"></i> Suggested matches (<?= count($similar_items) ?>)
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="search-tab" data-bs-toggle="tab" data-bs-target="#search" type="button">
              <i class="bi bi-search"></i> Search existing items
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="create-tab" data-bs-toggle="tab" data-bs-target="#create" type="button">
              <i class="bi bi-plus-circle"></i> Create new master item
            </button>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content mt-3" id="conversionTabsContent">
          
          <!-- TAB 1: Suggested Matches -->
          <div class="tab-pane fade show active" id="suggested" role="tabpanel">
            <?php if (count($similar_items) > 0): ?>
              <p class="text-muted">These items are similar to your entry. Click to link:</p>
              
              <div class="list-group">
                <?php foreach ($similar_items as $item): ?>

                <button 
                  type="button"
                  class="list-group-item list-group-item-action link-item-btn position-relative"
                  data-pr-item-id="<?= $pr_item->id ?>"
                  data-item-id="<?= $item['id'] ?>"
                  hx-post="<?= url_to('item-conversion-link-existing') ?>"
                  hx-target="#pr-item-row-<?= $pr_item->id ?>"
                  hx-swap="outerHTML"
                  hx-disabled-elt="this"
                  hx-indicator=".btn-spinner-<?= $item['id'] ?>">       

      <!-- Loading overlay (shown during request) -->
      <div class="btn-spinner-<?= $item['id'] ?> position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-white bg-opacity-75" style="display: none !important;">
        <div class="spinner-border spinner-border-sm text-primary" role="status">
          <span class="visually-hidden">Linking...</span>
        </div>
        <span class="ms-2">Linking...</span>
      </div>                               
                    
                    <div class="d-flex justify-content-between align-items-start">
                      <div class="flex-grow-1">
                        <h6 class="mb-1"><?= esc($item['item_name']) ?></h6>
                        <p class="mb-1 text-muted small">
                          <span class="badge bg-secondary rounded-pill px-2 py-1 me-1"><?= esc($item['item_code']) ?></span>
                          <span class="badge bg-info rounded-pill px-2 py-1"><?= esc($item['uom']) ?></span>
                          <?php if (!empty($item['category_name'])): ?>
                            <span class="badge bg-light text-dark rounded-pill px-2 py-1"><?= esc($item['category_name']) ?></span>
                          <?php endif; ?>
                        </p>
                        <?php if (!empty($item['specifications'])): ?>
                          <small class="text-muted"><?= esc($item['specifications']) ?></small>
                        <?php endif; ?>
                      </div>
                      <div class="ms-3 d-flex align-items-center">
                        <!-- Match badge (shown by default) -->
                        <span class="badge bg-success rounded-pill fs-6 match-badge">
                          <?= round($item['similarity'], 1) ?>% match
                        </span>
                        
                        <!-- Loading spinner (shown during request) -->
                        <div class="spinner-border spinner-border-sm text-primary htmx-indicator" role="status" style="display: none;">
                          <span class="visually-hidden">Linking...</span>
                        </div>
                        
                        <!-- Success checkmark (shown after success) -->
                        <span class="success-check" style="display: none;">
                          <i class="bi bi-check-circle-fill text-success fs-4"></i>
                        </span>
                      </div>
                    </div>
                  </button>
                <?php endforeach; ?>
              </div>

            <?php else: ?>
              <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> No similar items found in the master database.
                <br>Try searching manually or create a new master item.
              </div>
            <?php endif; ?>
          </div>

          <!-- TAB 2: Search Existing Items -->
          <div class="tab-pane fade" id="search" role="tabpanel">
            <div class="mb-3">
              <label class="form-label">Search Master Items</label>
              <input 
                type="text" 
                class="form-control" 
                placeholder="Type to search..."
                hx-get="<?= url_to('item-conversion-search') ?>"
                hx-trigger="keyup changed delay:500ms"
                hx-target="#search-results"
                hx-indicator="#search-spinner"
                hx-vals='js:{"pr_item_id": <?= $pr_item->id ?>}'
                name="q">                
              
              <div id="search-spinner" class="htmx-indicator mt-2">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                  <span class="visually-hidden">Searching...</span>
                </div>
                <span class="ms-2 text-muted">Searching...</span>
              </div>
            </div>

            <div id="search-results">
              <p class="text-muted text-center py-4">
                <i class="bi bi-search"></i> Start typing to search items
              </p>
            </div>
          </div>

          <!-- TAB 3: Create New Item -->
          <div class="tab-pane fade" id="create" role="tabpanel">
            <form id="create-new-item-form"
                  class="create-item-form"
                  data-pr-item-id="<?= $pr_item->id ?>"
                  hx-post="<?= url_to('item-conversion-create-new') ?>"
                  hx-target="#pr-item-row-<?= $pr_item->id ?>"
                  hx-swap="outerHTML"
                  hx-on::after-request="handleItemLinkSuccess(event)">
              
              <input type="hidden" name="pr_item_id" value="<?= $pr_item->id ?>">

              <div class="row">
                <div class="col-md-8 mb-3">
                  <label class="form-label">Item name *</label>
                  <input 
                    type="text" 
                    name="item_name" 
                    class="form-control" 
                    value="<?= esc($pr_item->description) ?>"
                    required>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Code</label>
                  <input 
                    type="text" 
                    name="item_code" 
                    class="form-control" 
                    placeholder="Auto-generated if empty"
                    value="<?= esc($pr_item->code) ?>">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Unit of Measure *</label>
                  <select name="uom" class="form-select" required>
                    <option value="PCS" <?= $pr_item->unit_of_measure == 'PCS' ? 'selected' : '' ?>>PCS - Pieces</option>
                    <option value="BOX" <?= $pr_item->unit_of_measure == 'BOX' ? 'selected' : '' ?>>BOX - Box</option>
                    <option value="SET" <?= $pr_item->unit_of_measure == 'SET' ? 'selected' : '' ?>>SET - Set</option>
                    <option value="MTR" <?= $pr_item->unit_of_measure == 'MTR' ? 'selected' : '' ?>>MTR - Meter</option>
                    <option value="KG" <?= $pr_item->unit_of_measure == 'KG' ? 'selected' : '' ?>>KG - Kilogram</option>
                    <option value="LTR" <?= $pr_item->unit_of_measure == 'LTR' ? 'selected' : '' ?>>LTR - Liter</option>
                    <option value="PKT" <?= $pr_item->unit_of_measure == 'PKT' ? 'selected' : '' ?>>PKT - Packet</option>
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Category</label>
                  <select name="category_id" class="form-select">
                    <option value="">-- Select Category --</option>
                    <option value="1">Office Supplies</option>
                    <option value="2">IT Equipment</option>
                    <option value="3">Furniture</option>
                    <option value="4">Maintenance</option>
                    <option value="5">Raw Materials</option>
                    <option value="6">Consumables</option>
                  </select>
                </div>
              </div>

              <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> This will create a new master item that can be reused in future requisitions.
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">
                  <i class="bi bi-check-circle"></i> Create Master Item & Link
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-secondary px-4 rounded-pill" onclick="closeModal()"><?= lang('Purchasing.cancel') ?></button>
      </div>
    </div>
  </div>
</div>

<script>
function getRowNumber(prItemId) {
    const row = document.querySelector(`#pr-item-row-${prItemId}`);
    return row ? row.getAttribute('data-row-number') : '1';
}

// Add parameters before request
document.body.addEventListener('htmx:configRequest', function(evt) {
    const el = evt.detail.elt;
    
    if (el.classList.contains('link-item-btn')) {
        evt.detail.parameters.pr_item_id = el.getAttribute('data-pr-item-id');
        evt.detail.parameters.item_id = el.getAttribute('data-item-id');
        evt.detail.parameters.row_number = getRowNumber(el.getAttribute('data-pr-item-id'));
        
        // DON'T modify button - just disable to prevent double-click
        el.disabled = true;
    }
    
    if (el.classList.contains('create-item-form')) {
        evt.detail.parameters.row_number = getRowNumber(el.getAttribute('data-pr-item-id'));
    }
});

// After successful swap: Close modal immediately
document.body.addEventListener('htmx:afterSwap', function(evt) {
    const el = evt.detail.elt;
    
    // Check if this was a link button or create form
    const triggerEl = evt.detail.requestConfig?.elt;
    
    if (triggerEl && (triggerEl.classList.contains('link-item-btn') || triggerEl.classList.contains('create-item-form'))) {
        //console.log('✓ Item linked successfully!');
        
        // Close modal immediately
        if (typeof closeModal === 'function') {
            closeModal();
        }
        
        // Show alert after modal closes
       /* setTimeout(() => {
            alert('✓ Item linked successfully!');
        }, 300);
        */
    }
});

// On error: Re-enable button and show error
document.body.addEventListener('htmx:responseError', function(evt) {
    const el = evt.detail.elt;
    if (el.classList.contains('link-item-btn')) {
        el.disabled = false;
    }
    alert('❌ Failed to link item. Server error.');
});

document.body.addEventListener('htmx:sendError', function(evt) {
    const el = evt.detail.elt;
    if (el.classList.contains('link-item-btn')) {
        el.disabled = false;
    }
    alert('❌ Network error. Please check your connection.');
});
</script>