<?php 
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
$purchaseRequisitionModel = new PurchaseRequisitionModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
    <div class="col">
        <h2 class="text-2xl font-semibold">Free-text PR items review</h2>
    </div>

</div>
</x-page-head>


<x-admin-box>

<div x-data="{ filtersOpen: false }">
                <!-- Filter Toggle Button -->
                <div class="d-flex justify-content-end mb-3">
                    <button 
                        @click="filtersOpen = !filtersOpen" 
                        :class="{ 'collapsed': !filtersOpen }"
                        class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center"
                        type="button"
                    >
                        <span x-text="filtersOpen ? 'Hide Filters' : 'Show Filters'"></span>
                        <span class="ms-2">
                            <svg x-show="!filtersOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                            <svg x-show="filtersOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-up" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/>
                            </svg>
                        </span>
                    </button>
                </div>

                <!-- Filter Section -->
                <div x-show="filtersOpen" x-collapse.duration.300ms class="filter-container">
                    <div class="row mb-4 border-bottom pb-4">
                        <div class="col-md-2">
                            <label for="startDate" class="form-label">Start date:</label>
                            <input type="text" class="form-control" id="startDate" autocomplete="off">
                        </div>
                        <div class="col-md-2">
                            <label for="endDate" class="form-label">End date:</label>
                            <input type="text" class="form-control" id="endDate" autocomplete="off">
                        </div>
                        <div class="col-md-2">
                            <!-- 'low','normal','urgent','top_urgent' -->
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-control" id="priority" name="priority">
                                <option value="">All</option>
                                <option value="low">Low</option>
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="top_urgent">Top urgent</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="approvalStatus" class="form-label">Status</label>
                            <select class="form-control" id="approvalStatus" name="approvalStatus">
                                <option value="">All</option>
                                <option value="draft">Draft</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="converted_to_po">Converted to PO</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button id="applyFilters" class="btn btn-dark me-2">Apply</button>
                            <button id="clearFilters" class="btn btn-outline-dark">Clear</button>
                        </div>
                    </div>
                </div>        


<div class="table-responsive mt-4">

<table id="freeTextItemsTable" data-order='[[ 4, "desc" ]]' class="table table-sm table-hover nowrap" style="width:100%">
            <thead>
                <tr>                    
                    <th><?= lang('Purchasing.labelPRNumber') ?></th>
                    <th><?= lang('Purchasing.labelItemDescription') ?></th>
                    <th><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></th>
                    <th><?= lang('Purchasing.labelQty') ?></th>
                    <th><?= lang('Purchasing.labelCreated') ?></th>
                    <th><?= lang('Purchasing.labelStatus') ?></th>
                    <th><?= lang('Purchasing.labelAction') ?></th>
                </tr>
            </thead>

            <tbody>
        <?php if (isset($items) && count($items)): ?>
        <?php foreach ($items as $item): ?>

        <?php
            $requisition = $purchaseRequisitionModel->find($item->purchase_requisition_id);
            $itemCode = esc(mb_strtoupper($item->code));
            $itemDescription = esc(mb_strtoupper($item->description));
            $unitOfMeasure = esc(mb_strtoupper($item->unit_of_measure));
            $quantity = esc(number_format($item->quantity, 0));
            $remark = esc($item->notes);
            $created = esc($item->created_at);
        ?>

        <tr class="hover-reveal-row">
            <td><?= $requisition->reference_number ?></td>
            <td>

                <?php if ($item->item_id): ?>
                        <?= $item->code ?> - <?= $item->description ?>
                    <?php else: ?>
                        <?= $item->description ?>
                    <?php endif; ?>
            </td>
            
            <td><?= $unitOfMeasure ?></td>
            <td><?= $quantity ?></td>
            
            <td><?= $created ?></td>
            <td><?= getApprovalBadge($requisition->approval_status) ?></td>
            <td>
             <?php if (!$item->item_id): ?>
              
            <button 
              hx-get="<?= url_to('show-item-conversion-modal' , $item->id); ?>"
              hx-target="#modals-container"
              hx-swap="innerHTML"
              hx-boost="true"
              _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
              class="btn btn-outline-primary btn-sm rounded-pill hover-button">
              New item
            </button>
              
               <?php endif; ?>
          </td>


        </tr>

<?php endforeach; ?>
<?php endif; ?>        

</tbody>
</table> 
</div>   

</div>


</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>



<?php $this->section('scripts') ?>

<script>
    
$(document).ready(function() {



new DataTable('#freeTextItemsTable', {

    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    },
    autoWidth: false
});

});

</script>

<?php $this->endSection() ?>