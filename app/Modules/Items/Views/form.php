<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/items') ?>"
        class="back">&larr;
        <?= lang('Items.itemTitle') ?></a>
    <h2><?= ! is_null($item->id) ? lang('Items.editItem') : lang('Items.newItem') ?>
    </h2>
</x-page-head>

<?php if (isset($item) && $item->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Items.itemWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($item->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'items', $item->id) ?>"><?= lang('Items.restoreItem')?></a>
</div>
<?php endif; ?>



<x-admin-box>

<div class="mb-3 row">
<div class="col-md-10"> 
      <div class="mb-3 row">
    <label for="staticEmail" class="col-sm-2 form-label">Code</label>
    <div class="col-sm-10">
      <input type="text" onblur="this.value=this.value.toUpperCase()" placeholder="" autofocus="true" autocomplete="off" required="true" class="form-control ac_input" name="x_item_code" id="x_item_code" maxlength="20" value="">
    </div>
  </div>
  <div class="mb-3 row">
    <label for="inputPassword" class="col-sm-2 form-label">Description</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="inputPassword">
    </div>
  </div>
</div>
<div class="col-md-2">
    <div class="checkbox mb-3">
<label class="be-checkbox custom-control custom-checkbox">
<table class="phpmakerlist"><tbody><tr><td><input class="control-input" type="checkbox" name="x_IsInactive[]" value="1"> <span class="control-label">Inactive</span></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table>
</label>
</div>
</div>
</div>

</x-admin-box>



<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">
<li class="nav-item">
<a href="#tabs-home-7" class="nav-link active" data-bs-toggle="tab"><!-- Download SVG icon from http://tabler-icons.io/i/home -->

General
</a>
</li>
<li class="nav-item">
<a href="#tabs-profile-7" class="nav-link" data-bs-toggle="tab"><!-- Download SVG icon from http://tabler-icons.io/i/user -->

Additional
</a>
</li>
<li class="nav-item">
<a href="#tabs-activity-7" class="nav-link" data-bs-toggle="tab"><!-- Download SVG icon from http://tabler-icons.io/i/activity -->

Notes
</a>
</li>
</ul>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">

        <?= csrf_field() ?>

        <?php if (! is_null($item->id)) : ?>
        <input type="hidden" id="id" name="id" value="<?= $item->id ?>">
        <?php endif; ?>


         <?php if (! is_null($item->id)) : ?>
                <div class="form-group d-none">
                    <label for="slug"
                        class="form-label"><?= lang('Items.urlSlug') ?></label>
                    <input type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/slug' ?>"
                        id="slug" name="slug" class="form-control form-control-sm" autocomplete="slug"
                        value="<?= old('slug', $item->slug ?? '') ?>">
                    <p id="slug_error" class="text-danger">
                        <?php if (has_error('slug')) {
                            echo error('slug');
                        } ?>
                    </p>
                </div>
                <?php endif; ?>


        <fieldset class="first">                           

                  
                  
                    <div class="tab-content">
                      <div class="tab-pane active show" id="tabs-home-7">
                                              
                        <div class="row mt-3">

                        <div class="col-lg-6">
                        <label for="code" class="form-label"><?= lang('Items.itemCode') ?></label>
                        <input type="text" hx-target="#code_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/code' ?>"
                        id="code" name="code" class="form-control" autocomplete="code"
                        value="<?= old('code', $item->code ?? '') ?>">
                        <div id="code_error" class="text-danger">
                        <?php if (has_error('code')) {
                        echo error('code');
                        } ?>
                        </div>

                        </div>

                        <div class="col-lg-6">
                        <label for="title" class="form-label"><?= lang('Items.title') ?></label>
                        <input placeholder="" type="text" hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        id="title" name="title" class="form-control" autocomplete="title"
                        value="<?= old('title', $item->title ?? '') ?>">
                        <div id="title_error" class="text-danger">
                        <?php if (has_error('title')) {
                        echo error('title');
                        } ?>
                        </div>

                        </div>            
   


                 <div class="form-group col-12 col-lg-12">
                    <label for="description"
                        class="form-label"><?= lang('Items.itemDescription') ?></label>
                    <textarea id="description" name="description" hx-target="#description_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/description' ?>"
                        class="form-control" rows="2"
                        autocomplete="description"><?= old('description', $item->description ?? '') ?></textarea>
                    <div id="description_error" class="text-danger">
                        <?php if (has_error('description')) {
                            echo error('description');
                        } ?>
                    </div>
                </div>

             
            </div>

         


             <div class="row  g-3">

                <div class="form-group col-12 col-lg-6">
                <label for="price"
                class="form-label"><?= lang('Items.itemPrice') ?></label>
                <input type="text" hx-target="#price_error" hx-trigger="keyup changed delay:500ms"
                hx-post="<?= $adminLink . 'validateField/price' ?>"
                id="price" name="price" class="form-control" autocomplete="price"
                value="<?= old('price', $item->price ?? '') ?>">
                <div id="price_error" class="text-danger">
                <?php if (has_error('price')) {
                echo error('price');
                } ?>
                </div>

                </div>


                <div class="form-group col-12 col-lg-6">
                <label for="quantity"
                class="form-label"><?= lang('Items.itemQuantity') ?></label>
                <input type="text" hx-target="#quantity_error"
                hx-post="<?= $adminLink . 'validateField/quantity' ?>"
                id="quantity" name="quantity" class="form-control" autocomplete="quantity"
                value="<?= old('quantity', $item->quantity ?? '') ?>" readonly>

                <div id="quantity_error" class="text-danger">
                <?php if (has_error('quantity')) {
                echo error('quantity');
                } ?>
                </div>

                </div>



            </div>


            <div class="row mb-3 g-3">

                 <div class="col-12 col-lg-4">
                    <label for="part_number"
                    class="form-label"><?= lang('Items.itemPartNumber') ?></label>
                    <input type="text" 
                    id="part_number" name="part_number" class="form-control" autocomplete="part_number"
                    value="<?= old('partnumber', $item->part_number ?? '') ?>">
                     
                   
                    </div>



                      <div class="col-12 col-lg-4">
                    <label for="type"
                    class="form-label"><?= lang('Items.itemType') ?></label>
                   

                     <select id="type" name="type" class="form-select">

                        <?php foreach ($itemTypes as $key => $value) : ?>
                            <?= $key ?> <?= $value ?>
                        <option value="<?= $key ?>" <?php if (isset($item) && $item->type == $key) : ?>
                            selected <?php endif ?>>
                            <?= $value ?>
                        </option>
                        <?php endforeach ?>
                        </select>
                   
                    </div>

                    <div class="col-12 col-lg-4">
                    <label for="stocking_unit_measurement"
                    class="form-label"><?= lang('Items.itemStockingUnitMeasurement') ?></label>
                    

                    <select class="form-select" id="stocking_unit_measurement" name="stocking_unit_measurement" class="form-select">
                        <?php foreach ($itemStockingUnitMeasurements as $key => $value) : ?>
                        <option value="<?= $key ?>" <?php if (isset($item) && $item->stocking_unit_measurement == $key) : ?>
                            selected <?php endif ?>>
                            <?= $value ?>
                        </option>
                        <?php endforeach ?>

                    </select>
                   
                    </div>

                  
            </div>

           <div class="row mb-3 g-3">

              <div class="col-12 col-lg-4">
                    <label for="location"
                    class="form-label"><?= lang('Items.itemLocation') ?></label>
                    <input type="text" 
                    id="location" name="location" class="form-control" autocomplete="location"
                    value="<?= old('location', $item->location ?? '') ?>">

                    <div id="location_error" class="text-danger">
                    <?php if (has_error('location')) {
                    echo error('location');
                    } ?>
                    </div>
                   
                    </div>          

                

                    <div class="col-12 col-lg-4">
                    <label for="minimum_stock"
                        class="form-label"><?= lang('Items.itemMinimumStock') ?></label>
                    <input type="text"
                        id="minimum_stock" name="minimum_stock" class="form-control" autocomplete="minimum_stock"
                        value="<?= old('minimum_stock', $item->minimum_stock ?? '') ?>">
                    
                    </div>


                <div class="form-group col-12 col-lg-4">
                <label for="reorder_quantity"
                class="form-label"><?= lang('Items.itemReOrderQuantity') ?></label>
                <input type="text" 
                id="reorder_quantity" name="reorder_quantity" class="form-control" autocomplete="reorder_quantity"
                value="<?= old('reorder_quantity', $item->reorder_quantity ?? '') ?>">

                </div>     



   


            </div>


            

                      </div>
                      <div class="tab-pane" id="tabs-profile-7">
                        <p>&nbsp;</p>
                        <div>
                        </div>
                      </div>
                      <div class="tab-pane" id="tabs-activity-7">
                        
                        <div class="row">
                        <div class="form-group col-12 col-lg-12">
                        <label for="notes"
                        class="form-label"><?= lang('Items.itemNotes') ?></label>
                        <textarea id="notes" name="notes" class="form-control" rows="8"
                        autocomplete="notes"><?= old('notes', $item->notes ?? '') ?></textarea>

                        </div>
                        </div>
                      </div>
                    </div>                 
                

           
        </fieldset>

        <!-- Items Meta Fields -->
        <?= view_cell('\App\Modules\Items\Libraries\ItemCells::metaFormFields', ['item' => $item]) ?>

        <x-button-container>
            <x-button><?= lang('Items.saveItem') ?></x-button>
        </x-button-container>

    </form>



</x-admin-box>

 
    <br/>
            
    
<?php $this->endSection() ?>