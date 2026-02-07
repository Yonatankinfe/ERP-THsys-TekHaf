<!-- Views/goods_receiving/modals/convert_to_grv_modal.php -->
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">

  
  <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">  	
    <div class="modal-content">

        <form id="convert-to-grv-form"
              hx-post="<?= url_to('grv-create-from-po') ?>"
              hx-swap="none">
          <?= csrf_field() ?>
      
      <div class="modal-header border-0">
        <h5 class="modal-title">
          <i class="bi bi-file-earmark-plus"></i> <?= $title ?>
        </h5>
        <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
      </div>
      
      <div class="modal-body">
        <!-- PR Summary -->
        <div class="alert alert-info">
          <strong><?= lang('Purchasing.labelGRVNumber') ?>:</strong> <?= $referenceNumber ?><br>
          <strong><?= lang('Purchasing.labelOrderNumber') ?>:</strong> <?= $po->reference_number ?><br>
          <strong>Items:</strong> <?= count($items) ?><br>
          
        </div>


          
          <input type="hidden" id="purchase_order_id" name="purchase_order_id" value="<?= $po->id ?>">

          <div class="row mt-3">               
          <div class="col-md-7">
                                  
              <div class="mb-2 row">
                  <label for="supplier_name" class="col-md-4 form-label"><?= lang('Purchasing.labelSupplierName') ?></label>
                  <div class="col-md-8">
                 
                  <input type="text" class="form-control ui-autocomplete-input" id="supplier_name" name="supplier_name" value="<?= $supplier->name ?>" readonly>     
                  <input type="hidden" class="form-control" id="supplier_id" name="supplier_id" value="<?= $po->supplier_id ?>" readonly>         
                  </div>
              </div>

              <div class="mb-2 row">
                  <label for="supplier_tin" class="col-md-4 form-label"><?= lang('Purchasing.labelTin') ?></label>
                  <div class="col-md-8">
                  <input type="text" class="form-control" id="supplier_tin" name="supplier_tin" value="<?= $supplier->tin ?>" readonly>
                  </div>
              </div>
              
              <div class="mb-3 row">
                  <label for="supplier_phone" class="col-md-4 form-label"><?= lang('Purchasing.labelMobilePhone') ?></label>
                  <div class="col-md-8">
                  <input type="text" class="form-control" id="supplier_phone" name="supplier_phone" value="<?= $supplier->phone ?>" readonly>
                  </div>
              </div>
          </div>

          <div class="col-md-5">
          <div class="form-floating mb-3">
          <input type="text" class="form-control flatpickr-input" id="receipt_date" name="receipt_date" placeholder="Date" value="<?= $today ?>" readonly="readonly">
          <label for="receipt_date"><?= lang('Purchasing.labelDate') ?></label>
          </div>

          <div class="form-floating mb-3">
          <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="GRV number" value="<?= $referenceNumber ?>" readonly>
          <label for="reference_number"><?= lang('Purchasing.labelGRVNumber') ?></label>
          </div>
          </div>
          </div>

          <!-- Items Preview -->
          <div class="mb-3">
            <label class="form-label"><?= lang('Purchasing.itemsToBeReceived') ?></label>

            <table class="table table-bordered table-hover table-sm">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Item</th>
                  <th><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></th>
                  <th><?= lang('Purchasing.labelQtyOrdered') ?></th>
                  <th><?= lang('Purchasing.labelQtyReceived') ?></th>    
                  <th><?= lang('Purchasing.labelUnitPrice') ?></th>
                  <th><?= lang('Purchasing.labelLineTotal') ?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $index => $item): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= mb_strtoupper(esc($item->item_code)) ?> - <?= mb_strtoupper(esc($item->item_description)) ?></td>
                    <td><?= mb_strtoupper(esc($item->unit_of_measure)) ?></td>
                    <td><?= esc($item->ordered_qty) ?></td>
                    <td><?= esc($item->ordered_qty) ?></td>
                    <td><?= number_format(esc($item->unit_price), 2) ?></td>
                    <td><?= number_format(esc($item->line_total_amount), 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

            <tfoot>
              <tr>
                <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></strong></td>
                <td><?= formatDecimal($po->sub_total_amount) ?></td>
              </tr>
              <tr>
                <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></strong></td>
                <td><?= formatDecimal($po->tax_amount) ?></td>
              </tr>
              <tr>
                <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></strong></td>
                <td><?= formatDecimal($po->grand_total_amount) ?></td>
              </tr>
            </tfoot>

            </table>
          </div>

        
      </div>


    <div class="modal-footer border-top-0">
    
    <button type="submit" class="btn btn-primary px-4 rounded-pill btn-lg">
      <i class="bi bi-check-circle"></i> Create GRV
    </button>

    <button type="button" class="btn btn-light px-4 rounded-pill btn-lg" onclick="closeModal()"><?= lang('Purchasing.cancel') ?></button>
    </div>
  </form>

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