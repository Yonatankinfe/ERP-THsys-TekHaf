<?php $this->extend('master') ?>
<?php $this->section('main') ?>


<?php $this->section('styles') ?>



<?php $this->endSection() ?>


<x-page-head>
<div class="row">
<div class="col">    
<a href="<?= site_url(ADMIN_AREA . '/tractors') ?>" class="back">&larr; Tractors</a>
<h2>Show tractor</h2>
</div>

<div class="col-auto">
<a href="<?= url_to('vehicleidentification-edit', $vehicle->hash_id) ?>" class="btn btn-primary text-decoration-none"><?= lang('Vehicles.editVehicle') ?></a>    
</div>
</div>    

</x-page-head>





<x-admin-box>



 <fieldset class="first">
                <legend></legend>

                <div class="row">
                    <div id="avatar-place" class="col-12 col-sm-3 d-flex align-items-top pt-3">
                        <!-- Avatar preview and edit links -->
                        <?= $this->include('App\Modules\Vehicles\Views\_avatar') ?>
                    </div>
                    <div class="col">
                        <div class="row mb-3">
                            <!-- Email Address -->
                            <div class="form-group col-12 col-sm-12">
                                <label for="email" class="form-label">Item name</label>
                            <select name="item_id" id="item_id" class="form-select" disabled>
                            <option value="">Choose...</option>
                            <?php foreach ($items as $item) : ?>
                            <option value="<?= $item->id ?>" <?php if (isset($vehicle) && $vehicle->item_id == $item->id) : ?>
                            selected <?php endif ?>>
                            <?= mb_strtoupper(mb_strtolower($item->title)) ?>
                            </option>
                            <?php endforeach; ?>
                            </select>

                            </div>
                         

                        </div>

                        <div class="row">
                            <!-- First Name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="chassis_number" class="form-label"><?= lang('Vehicles.chassis_number') ?></label>
                                <input type="text" name="chassis_number" class="form-control" autocomplete="chassis_number" value="<?= old('chassis_number', $vehicle->chassis_number ?? '') ?>" readonly>
                               
                            </div>
                            <!-- Last Name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="engine_number" class="form-label"><?= lang('Vehicles.engine_number') ?></label>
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

 <div class="row g-3">

<span x-data="{underMerchandise: '<?= $vehicle->under_merchandise ?>'}">


            <div class="col-md-12">
            <!-- Under Merchandise -->
            <div class="mb-3">
                <label for="under_merchandise" class="form-label"><?= lang('Vehicles.under_merchandise') ?></label>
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
             <div class="col-md-6">
                <label for="bank_id" class="form-label"><?= lang('Vehicles.bank_name') ?></label>
                
                <select name="bank_id" id="bank_id" class="form-control select2_bank_id" style="width: 100%;" disabled>
                <option value="">Choose...</option>
                <?php foreach ($banks as $bank) : ?>
                <option value="<?= $bank->id ?>" <?php if (isset($vehicle) && $vehicle->bank_id == $bank->id) : ?>
                            selected <?php endif ?>>
                            <?= mb_strtoupper(mb_strtolower($bank->name)) ?>
                        </option>
                <?php endforeach; ?>
                </select>

             </div>

                <!-- Merchandise amount -->
                <?php $merchandiseAmount = number_format($vehicle->merchandise_amount, 2); ?>
              <div class="col-md-6">
               <label for="merchandise_amount" class="form-label"><?= lang('Vehicles.merchandise_amount') ?></label>
                <input type="text" class="form-control" id="merchandise_amount" name="merchandise_amount" value="<?= old('merchandise_amount', $merchandiseAmount ?? '') ?>" disabled>

             </div>
             </div>

             </div>

    </span>       

           
            <!-- Vehicle Type -->
            <div class="mb-3 d-none">
                <label for="vehicle_type" class="form-label"><?= lang('Vehicles.vehicle_type') ?></label>
                <input type="text" class="form-control" id="vehicle_type" name="vehicle_type" value="tractor" disabled>
            </div>

           

              <!-- Color -->
            <div class="mb-3 d-none">
                <label for="color" class="form-label"><?= lang('Vehicles.color') ?>Color</label>
                <input type="text" class="form-control" id="color" name="color" value="<?= old('color', $vehicle->color ?? '') ?>" disabled>
            </div>


            <div class="col-md-6">
              <label for="model" class="form-label"><?= lang('Vehicles.model') ?></label>
              <input disabled type="text" class="form-control" id="model" name="model" value="<?= old('model', $vehicle->model ?? '') ?>">
            </div>


            <div class="col-md-3">
            <?php 
            // Generate years dynamically in descending order
            $currentYear = date('Y'); // Get the current year
            $startYear = 2020; // Define the starting year
            ?>
              <label for="year_of_manufacture" class="form-label"><?= lang('Vehicles.year_of_manufacture') ?></label>
              <select disabled class="form-select" id="year_of_manufacture" name="year_of_manufacture" required>
                    <option value="">Select year</option>
                    <?php for ($year = $currentYear; $year >= $startYear; $year--): ?>
                        <option value="<?= $year ?>" <?php if (isset($vehicle) && $vehicle->year_of_manufacture == $year) : ?>
selected <?php endif ?>><?= $year ?></option>
                    <?php endfor; ?>
                </select>
              
            </div>

            <div class="col-md-3">
              <label for="purchase_date" class="form-label"><?= lang('Vehicles.purchase_date') ?></label>
              <input disabled type="text" class="form-control" id="purchase_date" name="purchase_date" value="<?= old('purchase_date', $vehicle->purchase_date ?? '') ?>" readonly>
            
            </div>


            <div class="col-md-3 d-none">
              <label for="make" class="form-label"><?= lang('Vehicles.make') ?></label>
              <input disabled type="text" class="form-control" id="make" name="make" value="<?= old('make', $vehicle->make ?? '') ?>">
            </div>





            



            <div class="col-md-3 d-none">
              <label for="registration_number" class="form-label"><?= lang('Vehicles.registration_number') ?></label>
              <input disabled type="text" class="form-control" id="registration_number" name="registration_number" value="<?= old('registration_number', $vehicle->registration_number ?? '') ?>">
            
            </div>         


    </div>      

     <br>      

 
</div>


<div class="tab-pane" id="tabs-notes">
<div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes"
class="form-label"><?= lang('Vehicles.notes') ?></label>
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