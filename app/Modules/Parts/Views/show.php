<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>

<div class="row">
<div class="col">
    <a href="<?= site_url(ADMIN_AREA . '/parts') ?>"
        class="back">&larr;
        <?= lang('Parts.partTitle') ?></a>
    <h2 class="text-uppercase"><?= old('title', $part->part_name ?? '') ?> | <?= old('part_number', $part->part_number ?? '') ?></h2>

</div>    

<?php if (auth()->user()->can('parts.edit')): ?>
<div class="col-auto">
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1" href="<?= url_to('part-edit', $part->id) ?>"><?= lang('Bonfire.edit') ?></a>
</div>
<?php endif ?>
</div>

</x-page-head>

<x-admin-box>

<div class="row">
<div class="col-md-10"> 

<div class="mb-3 row">
<label for="part_number" class="col-sm-2 form-label"><?= lang('Parts.partCode') ?></label>
<div class="col-sm-10">
<input type="text" id="part_number" name="part_number" class="form-control bg-light" disabled autocomplete="off" value="<?= old('part_number', $part->part_number ?? '') ?>">
</div>
</div>

<div class="mb-3 row">
<label for="part_name" class="col-sm-2 form-label"><?= lang('Parts.partName') ?></label>
<div class="col-sm-10">
<input type="text" 
name="part_name" class="form-control bg-light" disabled autocomplete="off"
value="<?= old('part_name', $part->part_name ?? '') ?>">
</div>
</div>

</div>

</div>

</x-admin-box>


<ul class="nav nav-tabs nav-fill" id="partTabs" role="tablist" style="margin-bottom: -2px;">
<li class="nav-item" role="presentation">
<a href="#tabs-general" class="nav-link active text-decoration-none" data-bs-toggle="tab" aria-selected="true" role="tab">
<?= lang('Parts.labelGeneral') ?>
</a>



</li>

<li class="nav-item" role="presentation">
    <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#parthistory" type="button" role="tab" aria-controls="parthistory" aria-selected="false"
            hx-get="<?= url_to('part-history', $part->id) ?>" hx-trigger="click once" hx-target="#parthistory" hx-swap="innerHTML">
        <?= lang('Parts.labelHistory') ?> 
    </button>
</li>

</ul>


<div class="bg-white p-2 p-sm-4 mb-4 border rounded-1 shadow-sm">
<div class="tab-content mt-4" id="partTabsContent">

        <div class="tab-pane active show" id="tabs-general" role="tabpanel">

            <div class="row">

                <div class="form-group col-md-10">
                <label for="unit_price" class="form-label"><?= lang('Parts.unitPrice') ?></label>
                <input type="text" id="unit_price" name="unit_price"
                        class="form-control bg-light" disabled value="<?= old('unit_price', $part->unit_price ?? '') ?>">                   
                </div>

            </div>


                <div class="row mt-3">
                    <div class="col-md-10">
                        
                        <div class="row">
                        <div class="form-group col-12">
                        <label for="description" class="form-label"><?= lang('Parts.description') ?></label>
                        <textarea id="description" name="description"
                        class="form-control bg-light" disabled rows="5"
                        autocomplete="description"><?= old('description', $part->description ?? '') ?></textarea>                    
                        </div>
                        </div>

                    </div>
                </div>

        </div>

        <div class="tab-pane" id="parthistory" role="tabpanel" aria-labelledby="history-tab">
                <div class="tab-pane-loading"><?= lang('Parts.loading') ?></div>
        </div>
</div>    

</div>



<?php $this->endSection() ?>
