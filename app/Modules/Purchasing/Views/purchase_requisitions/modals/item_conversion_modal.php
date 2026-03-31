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
          
          <!-- CRITICAL: Error container for validation messages -->
          <div id="create-form-errors"></div>
          
        <form id="create-new-item-form"
              class="create-item-form"
              data-pr-item-id="<?= $pr_item->id ?>"
              hx-post="<?= url_to('item-conversion-create-new') ?>"
              hx-swap="none"
              hx-indicator="#create-indicator"
              novalidate>
            
            <input type="hidden" name="pr_item_id" value="<?= $pr_item->id ?>">

            <div class="d-grid">

              <div id="create-indicator" class="htmx-indicator mt-2">
                <div class="spinner-border spinner-border-sm text-success" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
                <span class="ms-2">Creating item...</span>
              </div>
            </div>            

            <div class="row">
              <div class="col-md-8 mb-3">
                <label class="form-label required">Item name</label>
                <input 
                  type="text" 
                  name="item_name" 
                  class="form-control" 
                  value="<?= esc($pr_item->description) ?>"
                  required
                  minlength="3"
                  maxlength="255">
                <div class="form-text">Minimum 3 characters</div>
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label required">Item code</label>
                <input 
                  type="text" 
                  name="item_code" 
                  class="form-control" 
                  placeholder="Auto-generated if empty"
                  value="<?= esc($pr_item->code) ?>">
                <div class="form-text">Leave empty to auto-generate</div>
              </div>
            </div>

            <div class="row">

              <div class="col-md-4 mb-3">
                <label class="form-label required">Item class</label>
                  <select id="item_class" name="item_class" class="form-select">
                  <option value="stock_item">Stock item</option>
                  <option value="non_stock_item">Non-stock item</option>
                  <option value="description_only">Description only</option>
                  </select>
              </div>


              <div class="col-md-4 mb-3">
                <label class="form-label required">Unit of Measure</label>
                <select name="stocking_unit_measurement" class="form-select" required>
                  <option value="">-- Select UOM --</option>
                  <option value="Pcs" <?= $pr_item->unit_of_measure == 'Pcs' ? 'selected' : '' ?>>PCS - Pieces</option>
                  <option value="Box" <?= $pr_item->unit_of_measure == 'Box' ? 'selected' : '' ?>>BOX - Box</option>
                  <option value="Set" <?= $pr_item->unit_of_measure == 'Set' ? 'selected' : '' ?>>SET - Set</option>
                  <option value="Mtr" <?= $pr_item->unit_of_measure == 'Mtr' ? 'selected' : '' ?>>MTR - Meter</option>
                  <option value="Kg" <?= $pr_item->unit_of_measure == 'Kg' ? 'selected' : '' ?>>KG - Kilogram</option>
                  <option value="Reem" <?= $pr_item->unit_of_measure == 'Reem' ? 'selected' : '' ?>>REEM - Reem</option>
                  <option value="Ltr" <?= $pr_item->unit_of_measure == 'Ltr' ? 'selected' : '' ?>>LTR - Liter</option>
                  <option value="Pkt" <?= $pr_item->unit_of_measure == 'Pkt' ? 'selected' : '' ?>>PKT - Packet</option>
                  <option value="Each" <?= $pr_item->unit_of_measure == 'Each' ? 'selected' : '' ?>>EACH - Each</option>
                  <option value="Bag" <?= $pr_item->unit_of_measure == 'Bag' ? 'selected' : '' ?>>BAG - Bag</option>
                  <option value="Bottle" <?= $pr_item->unit_of_measure == 'Bottle' ? 'selected' : '' ?>>BOTTLE - Bottle</option>
                  <option value="Hour" <?= $pr_item->unit_of_measure == 'Hour' ? 'selected' : '' ?>>HOUR - Hour</option>

              </select>
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label required">Category</label>

              <select name="category_type" id="category_type" class="form-select" required>
                <option value="">-- Select Category --</option>
                <option value="consumables">Consumables</option>
                <option value="export">Export</option>
                <option value="furniture">Furniture</option>
                <option value="implements">Implements</option>
                <option value="it_equipment">IT Equipment</option>
                <option value="maintenance">Maintenance</option>
                <option value="office_supplies">Office Supplies</option>
                <option value="raw_materials">Raw Materials</option>
                <option value="spareparts">Spare parts</option>
                <option value="thresher">Thresher</option>
                <option value="tractors">Tractors</option>
                <option value="transport">Transport</option>
                <option value="tyre">Tyre</option>
                <option value="other">Other</option>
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
    
    // Clear previous errors
    const errorContainer = document.getElementById('create-form-errors');
    if (errorContainer) {
        errorContainer.innerHTML = '';
    }
    
    if (el.classList.contains('link-item-btn')) {
        evt.detail.parameters.pr_item_id = el.getAttribute('data-pr-item-id');
        evt.detail.parameters.item_id = el.getAttribute('data-item-id');
        evt.detail.parameters.row_number = getRowNumber(el.getAttribute('data-pr-item-id'));
        el.disabled = true;
    }
    
    if (el.classList.contains('create-item-form')) {
        evt.detail.parameters.row_number = getRowNumber(el.getAttribute('data-pr-item-id'));
    }
});



// Handle response after request completes
// Handle response after request completes
document.body.addEventListener('htmx:afterRequest', function(evt) {
    const el = evt.detail.elt;
    
    // Only handle create form responses
    if (!el.classList.contains('create-item-form')) {
        return;
    }
    
    const responseText = evt.detail.xhr.responseText;
    const prItemId = el.getAttribute('data-pr-item-id');
    
    // Check if response is a validation error
    if (responseText.includes('id="validation-error-response"')) {
        console.log('✗ Validation error - showing in form');
        
        const errorContainer = document.getElementById('create-form-errors');
        if (errorContainer) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = responseText;
            const errorContent = tempDiv.querySelector('#validation-error-response');
            
            if (errorContent) {
                errorContainer.innerHTML = errorContent.innerHTML;
            }
        }
        
        // Keep modal open
        return;
    }
    
    // Otherwise, it's a success response (row HTML)
    if (responseText.includes('<tr') && responseText.includes('pr-item-row-')) {
        console.log('✓ Success - updating row and closing modal');
        
        // Find and update the table row
        const row = document.getElementById(`pr-item-row-${prItemId}`);
        if (row) {
            // Extract just the <tr> from response (ignore any alerts)
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = responseText;
            const newRow = tempDiv.querySelector('tr');
            
            if (newRow) {
                row.outerHTML = newRow.outerHTML;
                
            }
        }

            if (typeof closeModal === 'function') {
            closeModal();
            }        
        
        // Show success message
        showSuccessToast('✓ Item created and linked successfully!');
    }
});

// Add a toast notification function
function showSuccessToast(message) {
    // Create toast element
    const toastHtml = `
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing toasts
    const existingToast = document.querySelector('.toast-container');
    if (existingToast) existingToast.remove();
    
    // Add new toast
    const toastContainer = document.createElement('div');
    toastContainer.className = 'toast-container';
    toastContainer.innerHTML = toastHtml;
    document.body.appendChild(toastContainer);
    
    // Show toast
    const toastEl = toastContainer.querySelector('.toast');
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
    
    // Remove after hidden
    toastEl.addEventListener('hidden.bs.toast', function() {
        toastContainer.remove();
    });
}

// Handle successful link button swaps
document.body.addEventListener('htmx:afterSwap', function(evt) {
    const target = evt.detail.target;
    
    // If table row was updated via link button, close modal
    if (target && target.id && target.id.startsWith('pr-item-row-')) {
        console.log('✓ Row updated via link button - closing modal');
        
        if (typeof closeModal === 'function') {
            closeModal();
        }
    }
});

// Error handlers
document.body.addEventListener('htmx:responseError', function(evt) {
    console.error('Response error:', evt.detail);
    alert('❌ Server error. Please try again.');
});

document.body.addEventListener('htmx:sendError', function(evt) {
    console.error('Send error:', evt.detail);
    alert('❌ Network error. Please check your connection.');
});
</script>