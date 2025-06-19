<?php 
use CodeIgniter\I18n\Time;
$this->extend('master') ?>
<?php $this->section('main') ?>


<?php $this->section('styles') ?>

<?php $this->endSection() ?>


<x-page-head>
<div class="row">
<div class="col">    
<a href="<?= site_url(ADMIN_AREA . '/tractors') ?>" class="back">&larr; Tractors</a>
<h2>Show tractor</h2>
</div>

<?php if (auth()->user()->can('vehicleidentification.edit')): ?>
<div class="col-auto">
<a href="<?= url_to('vehicleidentification-edit', $vehicle->hash_id) ?>" class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1"><?= lang('VehiclesIdentification.edit') ?></a>    
</div>
<?php endif ?>

</div>    

</x-page-head>


<x-admin-box>

 <fieldset class="first">
                <legend></legend>

                <div class="row">
                    <div id="avatar-place" class="col-12 col-sm-3 d-flex align-items-top pt-3">
                        <!-- Avatar preview and edit links -->
                        <?= $this->include('App\Modules\VehiclesIdentification\Views\_avatar') ?>
                    </div>
                    <div class="col">
                        <div class="row mb-3">
                            <!-- Email Address -->
                            <div class="form-group col-12 col-sm-12">
                                <label for="item_id" class="form-label">Item name</label>
                           
                        <input type="text" name="item_id" class="form-control" value="<?= old('itemName', $itemName ?? '') ?>" disabled>
                            </div>
                         

                        </div>

                        <div class="row">
                            <!-- First Name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="chassis_number" class="form-label"><?= lang('VehiclesIdentification.chassis_number') ?></label>
                                <input type="text" name="chassis_number" class="form-control" autocomplete="chassis_number" value="<?= old('chassis_number', $vehicle->chassis_number ?? '') ?>" readonly>
                               
                            </div>
                            <!-- Last Name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="engine_number" class="form-label"><?= lang('VehiclesIdentification.engine_number') ?></label>
                                <input type="text" name="engine_number" class="form-control" autocomplete="engine_number" value="<?= old('engine_number', $vehicle->engine_number ?? '') ?>" readonly>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>





</x-admin-box>

<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">
<li class="nav-item">
<a href="#tabs-general" class="nav-link active" data-bs-toggle="tab">
General
</a>
</li>

<li class="nav-item">
<a href="#tabs-notes" class="nav-link" data-bs-toggle="tab">
Notes
</a>
</li>
</ul>


<x-admin-box>

<div class="tab-content">
<div class="tab-pane active show" id="tabs-general">

 <div class="row">

<span x-data="{underMerchandise: '<?= $vehicle->under_merchandise ?>'}">


<div class="col-md-12">
<!-- Under Merchandise -->
<div class="mb-3">
<label for="under_merchandise" class="form-label"><?= lang('VehiclesIdentification.under_merchandise') ?></label>
<select class="form-select" id="under_merchandise" name="under_merchandise" x-model="underMerchandise" disabled>

<option value="0" <?php if (isset($vehicle) && $vehicle->under_merchandise == 0) : ?>
selected <?php endif ?>>No</option>
<option value="1" <?php if (isset($vehicle) && $vehicle->under_merchandise == 1) : ?>
selected <?php endif ?>>Yes</option>

</select>
</div>
</div>


            <div x-show="underMerchandise === '1'" x-cloak>

                <div class="row">

             <div class="col-md-6 mb-3">
                <label for="bank_id" class="form-label"><?= lang('VehiclesIdentification.bank_name') ?></label>
                <input type="text" name="bank_id" class="form-control" value="<?= mb_strtoupper(mb_strtolower($bankName)) ?>" disabled>
                
    

             </div>

                <!-- Merchandise amount -->
              

            <div class="col-md-6 mb-3">
            <label for="merchandise_date" class="form-label"><?= lang('VehiclesIdentification.merchandise_date') ?></label>
            <input type="text" class="form-control" id="merchandise_date" name="merchandise_date" value="<?= old('merchandise_date', $vehicle->merchandise_date ?? '') ?>" disabled>
            </div>


            <div class="col-md-6 mb-3">
            <?php
                $maturityDate = old('maturity_date', $vehicle->maturity_date ?? '');
                $humanizedMaturityDate = old('maturity_date', custom_humanize($vehicle->maturity_date ?? ''));
            ?>
                
            <label for="maturity_date" class="form-label"><?= lang('VehiclesIdentification.maturity_date') ?></label>
            <input disabled type="text" class="form-control" id="maturity_date" name="maturity_date" value="<?php if (!empty($maturityDate)) : ?><?= $maturityDate ?> (<?= $humanizedMaturityDate ?>)<?php else : ?><?php endif; ?>">
            </div>


              <?php $merchandiseAmount = number_format($vehicle->merchandise_amount, 2); ?>
              <div class="col-md-6 mb-3">
               <label for="merchandise_amount" class="form-label"><?= lang('VehiclesIdentification.amount') ?></label>
                <input type="text" class="form-control" id="merchandise_amount" name="merchandise_amount" value="<?= old('merchandise_amount', $merchandiseAmount ?? '') ?>" disabled>
             </div>


            </div>

         </div>

    </span>       

           

            <div class="col-md-6">
            <label for="model" class="form-label"><?= lang('VehiclesIdentification.model') ?></label>
            <input disabled type="text" class="form-control" id="model" name="model" value="<?= old('model', $vehicle->model ?? '') ?>">
            </div>

            <div class="col-md-3">
           
              <label for="year_of_manufacture" class="form-label"><?= lang('VehiclesIdentification.year_of_manufacture') ?></label>
              
                <input disabled type="text" class="form-control" id="year_of_manufacture" name="year_of_manufacture" value="<?= old('year_of_manufacture', $vehicle->year_of_manufacture ?? '') ?>">
              
            </div>

            <div class="col-md-3">
              <label for="purchase_date" class="form-label"><?= lang('VehiclesIdentification.purchase_date') ?></label>
              <input disabled type="text" class="form-control" id="purchase_date" name="purchase_date" value="<?= old('purchase_date', $vehicle->purchase_date ?? '') ?>">
            
            </div>

            

    </div>      

     <br>      

 
</div>


<div class="tab-pane" id="tabs-notes">
<div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes"
class="form-label"><?= lang('VehiclesIdentification.notes') ?></label>
<textarea disabled id="notes" name="notes" class="form-control" rows="8" autocomplete="notes"><?= old('notes', $vehicle->notes ?? '') ?></textarea>
</div>
</div>

<br>
</div>
</div>
</span>


</x-admin-box>



<div id="modals-container"></div>
<br/>

<?php $this->endSection() ?>