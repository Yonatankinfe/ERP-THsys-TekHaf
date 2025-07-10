<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/parts') ?>"
        class="back">&larr;
        <?= lang('Parts.partTitle') ?></a>
    <h2><?= ! is_null($part->id) ? lang('Parts.editPart') : lang('Parts.newPart') ?>
    </h2>
</x-page-head>

<?php if (isset($part) && $part->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Parts.partWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($part->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'parts', $part->id) ?>"><?= lang('Parts.restorePart')?></a>
</div>
<?php endif; ?>


    <form autocomplete="off" method="post" action="<?= $adminLink . 'save' ?>">

        <?= csrf_field() ?>


        <x-admin-box>

        <?php if (! is_null($part->id)) : ?>
        <input type="hidden" name="id" value="<?= $part->id ?>">
        <?php endif; ?>

        <div class="row">
        <div class="col-md-10"> 

     
                <div class="mb-3 row">
                <!-- Part number -->
                <label for="part_number" class="col-md-2 form-label"><?= lang('Parts.partNumber') ?></label>
                    <div class="col-md-10">
                    <input type="text" hx-target="#part_number_error"
                        hx-post="<?= $adminLink . 'validateField/part_number' ?>"
                        id="part_number" name="part_number" class="form-control" autocomplete="off"
                        value="<?= old('part_number', $part->part_number ?? '') ?>">
                    
                    <p id="part_number_error" class="text-danger">
                        <?php if (has_error('part_number')) {
                            echo error('part_number');
                        } ?>
                    </p>
                    </div>
                </div>
            
                <!-- Part name -->
                    <div class="mb-3 row">

                    <label for="part_name"
                        class="col-md-2 form-label"><?= lang('Parts.partName') ?></label>
                    <div class="col-md-10">
                    <input type="text" hx-target="#title_error"
                        hx-post="<?= $adminLink . 'validateField/part_name' ?>"
                        id="part_name" name="part_name" class="form-control" autocomplete="off"
                        value="<?= old('part_name', $part->part_name ?? '') ?>">
                    
                    <p id="title_error" class="text-danger">
                        <?php if (has_error('part_name')) {
                            echo error('part_name');
                        } ?>
                    </p>
                    </div>
                    
                    </div>

            </div>
            </div>
</x-admin-box>


<x-admin-box>
            <div class="row">

                <div class="form-group col-md-10">
                <label for="unit_price" class="form-label"><?= lang('Parts.unitPrice') ?></label>

                <input type="text" id="unit_price" name="unit_price" hx-target="#unit_price_error"
                        hx-post="<?= $adminLink . 'validateField/unit_price' ?>"
                        class="form-control" value="<?= old('unit_price', $part->unit_price ?? '') ?>">
                    <p id="unit_price_error" class="text-danger">
                        <?php if (has_error('unit_price')) {
                            echo error('unit_price');
                        } ?>
                    </p>
                </div>


                <!-- Description -->
                <div class="form-group col-md-10">
                    <label for="description" class="form-label"><?= lang('Parts.description') ?></label>
                    <textarea id="description" name="description" hx-target="#description_error"
                        hx-post="<?= $adminLink . 'validateField/description' ?>"
                        class="form-control" rows="2"
                        autocomplete="description"><?= old('description', $part->description ?? '') ?></textarea>
                    <p id="description_error" class="text-danger">
                        <?php if (has_error('description')) {
                            echo error('description');
                        } ?>
                    </p>
                </div>
            </div>

            <div class="row d-none">
                                <!-- URL slug -->
                <?php if (! is_null($part->id)) : ?>
                <div class="form-group col-md-10">
                    <label for="slug"
                        class="form-label"><?= lang('Parts.urlSlug') ?></label>
                    <input autocomplete="off" type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/slug' ?>"
                        name="slug" class="form-control" autocomplete="off"
                        value="<?= old('slug', $part->slug ?? '') ?>">
                    <p id="slug_error" class="text-danger">
                        <?php if (has_error('slug')) {
                            echo error('slug');
                        } ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>


        <x-button-container>
            <x-button><?= lang('Parts.savePart') ?></x-button>
        </x-button-container>            

</x-admin-box>
       



</form>



<?php $this->endSection() ?>
