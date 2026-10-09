<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/inventory/warehouse-locations') ?>"
class="back">&larr;
<?= lang('RawMaterials.warehouseLocationsTitle') ?></a>
<h2><?= ! is_null($location->id) ? lang('RawMaterials.editWarehouseLocation') : lang('RawMaterials.newWarehouseLocation') ?>
</h2>
</div>


<?php if (is_null($location->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('warehouselocation-new') ?>" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill">New</a>
</div>
<?php endif ?>


<?php if (! is_null($location->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('warehouselocation-show', $location->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill">Show</a>
</div>
<?php endif ?>

</div>    

</x-page-head>

<div id="hx_response"></div>

<form method="post" autocomplete="off" 
      hx-post="<?= $adminLink . 'save' ?>" 
      hx-target="#hx_response" 
      hx-swap="innerHTML"
      enctype="multipart/form-data"
      hx-encoding="multipart/form-data">

<?= csrf_field() ?>
   
<?php if (! is_null($location->id)) : ?>
<input type="hidden" id="id" name="id" value="<?= $location->id ?>">
<?php endif; ?>


<?php if (! is_null($location->hash_id)) : ?>
<input type="hidden" name="hash_id" value="<?= $location->hash_id ?>">
<?php endif; ?>

<x-admin-box>

    <div class="form-group col-12 col-lg-12">
    <label for="name"
        class="form-label required"><?= lang('RawMaterials.labelWarehouseLocationName') ?></label>
    <input placeholder="<?= lang('RawMaterials.labelWarehouseLocationName') ?>" type="text" hx-target="#location_name_error"
        hx-post="<?= $adminLink . 'validateField/name' ?>"
        name="name" id="name" class="form-control" autocomplete="name"
        value="<?= old('name', $location->name ?? '') ?>">
    <p id="location_name_error" class="text-danger">
        <?php if (has_error('name')) {
            echo error('name');
        } ?>
    </p>
</div>  
</x-admin-box>    


<x-admin-box>
    


        <fieldset class="first">
            <div class="row">

                <div class="form-group col-12 col-lg-6">
                    <label for="zone_identifier"
                        class="form-label"><?= lang('RawMaterials.labelZoneIdentifier') ?></label>
                    <input placeholder="<?= lang('RawMaterials.labelZoneIdentifier') ?>" type="text" hx-target="#zone_identifier_error"
                        hx-post="<?= $adminLink . 'validateField/zone_identifier' ?>"
                        name="zone_identifier" id="zone_identifier" class="form-control" autocomplete="zone_identifier"
                        value="<?= old('zone_identifier', $location->zone_identifier ?? '') ?>">
                    <p id="zone_identifier_error" class="text-danger">
                        <?php if (has_error('zone_identifier')) {
                            echo error('zone_identifier');
                        } ?>
                    </p>
                </div>  

                <!-- location_type -->
                <div class="form-group col-12 col-lg-6">
                    <label for="location_type"
                        class="form-label"><?= lang('RawMaterials.labelLocationType') ?></label>
                    
                    <input placeholder="<?= lang('RawMaterials.labelLocationType') ?>" type="text" hx-target="#zone_identifier_error"
                        hx-post="<?= $adminLink . 'validateField/zone_identifier' ?>"
                        name="location_type" id="location_type" class="form-control" autocomplete="location_type"
                        value="<?= old('location_type', $location->location_type ?? '') ?>">
                    <p id="zone_identifier_error" class="text-danger">
                        <?php if (has_error('location_type')) {
                            echo error('location_type');
                        } ?>
                    </p>

                </div>                                  
          
            </div>


               <div class="row">
                <div class="form-group col-12 col-lg-6">
                    <label for="capacity"
                        class="form-label"><?= lang('RawMaterials.labelCapacity') ?></label>
                    <input placeholder="<?= lang('RawMaterials.labelCapacity') ?>" type="text" name="capacity" id="capacity" class="form-control" autocomplete="zone_identifier" 
                    value="<?= old('capacity', $location->capacity ?? '') ?>">
                </div>  

                <!-- current_occupancy -->
                <div class="form-group col-12 col-lg-6">
                    <label for="current_occupancy"
                        class="form-label"><?= lang('RawMaterials.labelCurrentOccupancy') ?></label>
                    
                    <input placeholder="<?= lang('RawMaterials.labelCurrentOccupancy') ?>" 
                    type="text" name="current_occupancy" id="current_occupancy" 
                    class="form-control" autocomplete="current_occupancy" 
                    value="<?= old('current_occupancy', $location->current_occupancy ?? '') ?>">

                </div>  

            </div>          

        
         
        </fieldset>


        <x-button-container>
            <x-button><?= lang('RawMaterials.saveLocation') ?></x-button>
        </x-button-container>

    

</x-admin-box>


</form>


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>

<?php $this->endSection() ?>