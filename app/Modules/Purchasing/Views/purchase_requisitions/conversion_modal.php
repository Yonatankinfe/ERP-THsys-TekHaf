<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div id="modal" class="modal fade" style="display:block;">
    
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title"><?= lang('Purchasing.labelConvertToCatalogItem') ?></h4>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            
            <div class="modal-body">
                <!-- Current Item Info -->
                <div class="alert alert-info">
                    <strong><?= lang('Purchasing.labelOriginalPRItem') ?><?= lang('Purchasing.colon') ?></strong><br>
                    <em>"<?= esc($pr_item->description ?? '') ?>"</em><br>
                    <small>From PR: #<?= esc($pr_item->reference_number ?? '') ?></small>
                </div>

                <!-- Form using HTMX for submission -->
                <form id="conversionForm"
                      hx-post="/item-conversion/convert/<?= $pr_item->id ?>"
                      hx-target="#conversion-result"
                      hx-indicator="#conversion-spinner">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required" for="item_code"><?= lang('Purchasing.labelItemCode') ?></label>
                                <input type="text" 
                                       id="item_code" 
                                       name="item_code"
                                       class="form-control" 
                                       required>

                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required" for="item_name"><?= lang('Purchasing.labelItemName') ?></label>
                                <input type="text" 
                                       id="item_name"
                                       name="item_name"
                                       class="form-control" 
                                       value="<?= esc($pr_item->description) ?>"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Extended Fields -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                            <label class="form-label required" for="type"><?= lang('Purchasing.labelItemClass') ?></label>
							<select id="type" name="type" class="form-select">
							<option value="stock_item">Stock item</option>
							<option value="non_stock_item">Non-stock item</option>
							<option value="description_only">Description only</option>
							</select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label required" for="category_type"><?= lang('Purchasing.labelCategory') ?></label>
								<select class="form-select" id="category_type" name="category_type">
								<option value="spareparts"><?= lang('Purchasing.labelSelect') ?></option>
								<option value="spareparts">Spare parts</option>
								<option value="tractors">Tractors</option>
								<option value="implements">Implements</option>
								<option value="transport">Transport</option>
								<option value="thresher">Thresher</option>
								<option value="tyre">Tyre</option>
								<option value="export">Export</option>
								<option value="other">Other</option>
								</select>
                            </div>
                        </div>                        
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                            <label class="form-label required" for="stocking_unit_measurement"><?= lang('Purchasing.labelStockingMeasurement') ?></label>
							<select class="form-select" id="stocking_unit_measurement" name="stocking_unit_measurement">
								<option value="Each">Each</option>
								<option value="Bag">Bag</option>
								<option value="Bottle">Bottle</option>
								<option value="Hour">Hour</option>
							</select>
                            </div>
                        </div>
                        

                    </div>

                    <div id="conversion-result"></div>
                </form>
            </div>

            <div class="modal-footer border-top-0">
               
                <button type="submit" 
                        form="conversionForm"
                        class="btn btn-primary px-4 rounded-pill">                    
                    <?= lang('Purchasing.labelConvertToCatalogItem') ?>
                </button>

                <button type="button" 
                        class="btn btn-light px-4 rounded-pill" 
                        data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Purchasing.cancel') ?></button>                
            </div>
        </div>
    </div>
</div>
