<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalLabel">
          <i class="bi bi-box-seam"></i> Convert Free Text Item to Master Item
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <!-- Current Free Text Item Info -->
        <div class="alert alert-info">
          <h6 class="alert-heading"><i class="bi bi-info-circle"></i> Current Free Text Entry</h6>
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
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs" id="conversionTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="suggested-tab" data-bs-toggle="tab" data-bs-target="#suggested" type="button">
              <i class="bi bi-lightbulb"></i> Suggested Matches (<?= count($similar_items) ?>)
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="search-tab" data-bs-toggle="tab" data-bs-target="#search" type="button">
              <i class="bi bi-search"></i> Search Existing Items
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="create-tab" data-bs-toggle="tab" data-bs-target="#create" type="button">
              <i class="bi bi-plus-circle"></i> Create New Master Item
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
                    class="list-group-item list-group-item-action"
                    hx-post="<?= url_to('item-conversion-link-existing') ?>"
                    hx-vals='{"pr_item_id": "<?= $pr_item->id ?>", "item_id": "<?= $item['id'] ?>", "row_number": "<?= $serialNumber ?? 1 ?>"}'
                    hx-target="#pr-item-row-<?= $pr_item->id ?>"
                    hx-swap="outerHTML"
                    _="on htmx:afterRequest wait 10ms then call bootstrap.Modal.getInstance(document.getElementById('modal')).hide()">
                    
                    <div class="d-flex justify-content-between align-items-start">
                      <div class="flex-grow-1">
                        <h6 class="mb-1"><?= esc($item['item_name']) ?></h6>
                        <p class="mb-1 text-muted small">
                          <span class="badge bg-secondary"><?= esc($item['item_code']) ?></span>
                          <span class="badge bg-info"><?= esc($item['uom']) ?></span>
                          <?php if (!empty($item['category_name'])): ?>
                            <span class="badge bg-light text-dark"><?= esc($item['category_name']) ?></span>
                          <?php endif; ?>
                        </p>
                        <?php if (!empty($item['specifications'])): ?>
                          <small class="text-muted"><?= esc($item['specifications']) ?></small>
                        <?php endif; ?>
                      </div>
                      <div class="ms-3">
                        <span class="badge bg-success fs-6"><?= round($item['similarity'], 1) ?>% match</span>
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
                  hx-post="<?= url_to('item-conversion-create-new') ?>"
                  hx-target="#pr-item-row-<?= $pr_item->id ?>"
                  hx-swap="outerHTML"
                  _="on htmx:afterRequest wait 10ms then call bootstrap.Modal.getInstance(document.getElementById('modal')).hide()">
              
              <input type="hidden" name="pr_item_id" value="<?= $pr_item->id ?>">
              <input type="hidden" name="row_number" value="<?= $serialNumber ?? 1 ?>">

              <div class="row">
                <div class="col-md-8 mb-3">
                  <label class="form-label">Item Name *</label>
                  <input 
                    type="text" 
                    name="item_name" 
                    class="form-control" 
                    value="<?= esc($pr_item->description) ?>"
                    required>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Item Code</label>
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
                    <!-- You can load categories dynamically here -->
                    <option value="1">Office Supplies</option>
                    <option value="2">IT Equipment</option>
                    <option value="3">Furniture</option>
                    <option value="4">Maintenance</option>
                    <option value="5">Raw Materials</option>
                    <option value="6">Consumables</option>
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Specifications</label>
                <textarea 
                  name="specifications" 
                  class="form-control" 
                  rows="3"
                  placeholder="Enter technical specifications, brand, model, etc."><?= esc($pr_item->notes) ?></textarea>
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

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>



<style>
.htmx-indicator {
  display: none;
}
.htmx-request .htmx-indicator {
  display: inline-block;
}
</style>