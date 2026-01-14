<!-- Views/purchase_orders/modals/convert_to_po_modal.php -->
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">

  
  <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">  	
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title">
          <i class="bi bi-file-earmark-plus"></i> Convert PR to Purchase Order
        </h5>
        <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
      </div>
      
      <div class="modal-body">
        <!-- PR Summary -->
        <div class="alert alert-info">
          <strong>PR Number:</strong> <?= $pr->reference_number ?><br>
          <strong>Items:</strong> <?= count($pr_items) ?><br>
          <strong>Requested by:</strong> <?= $requestor->first_name ?> <?= $requestor->last_name ?>
        </div>

        <form id="convert-to-po-form"
              hx-post="<?= url_to('po-create-from-pr') ?>"
              hx-swap="none" novalidate>
          <?= csrf_field() ?>
          
          <input type="hidden" id="purchase_requisition_id" name="purchase_requisition_id" value="<?= $pr->id ?>">

          <!-- Supplier Selection -->
          <div class="mb-3">
            <label class="form-label required">Select supplier</label>
            <select id="supplier_id" name="supplier_id" class="form-select" required>
              <option value="">-- Select supplier --</option>
              <?php foreach ($suppliers as $supplier): ?>
                <option value="<?= $supplier->id ?>">
                  <?= mb_strtoupper(esc($supplier->name)) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Expected Delivery Date -->
          <div class="mb-3">
            <label class="form-label required">Expected delivery date</label>
            <input type="text" id="expected_delivery_date" name="expected_delivery_date" class="form-control" readonly required>
          </div>

          <!-- Items Preview -->
          <div class="mb-3">
            <label class="form-label">Items to be ordered:</label>
            <table class="table table-sm table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Item</th>
                  <th>Qty</th>
                  <th>UOM</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pr_items as $index => $item): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= mb_strtoupper(esc($item->description)) ?></td>
                    <td><?= $item->quantity ?></td>
                    <td><?= mb_strtoupper($item->unit_of_measure) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="bi bi-check-circle"></i> Create Purchase Order
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<?php
$expectedDeliveryDate = date('Y-m-d', strtotime("+180 days"));
$today = date('Y-m-d', strtotime("today"));
?>


<script>

flatpickr("#expected_delivery_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $today ?>",
    maxDate: "<?= $expectedDeliveryDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>