<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/inventory/warehouse-locations') ?>"
class="back">&larr;
<?= lang('RawMaterials.warehouseLocationsTitle') ?></a>
<h2><?= old('name', $location->name ?? '') ?></h2>

</div>
<?php if (auth()->user()->can('warehouselocations.edit')): ?>
<div class="col-auto">
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1" href="<?= url_to('warehouselocation-edit', $location->hash_id) ?>"><?= lang('RawMaterials.edit') ?></a>

</div>
<?php endif ?>
</div>

</x-page-head>

    <!-- Main Content -->

    <x-admin-box>
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-12">
                <div class="row">

                            <div class="col-md-8">                                
                                
                                <div class="row mt-4">
                                    <div class="col-sm-6">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bi bi-tag text-primary me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted"><?= lang('RawMaterials.labelLocationName') ?></small>
                                                <div class="fw-bold"><?= $location->name ?></div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bi bi-grid text-primary me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted"><?= lang('RawMaterials.labelZoneIdentifier') ?></small>
                                                <div class="fw-bold"><?= $location->zone_identifier ?></div>
                                            </div>
                                        </div>                                        
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bi bi-box-seam text-primary me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted"><?= lang('RawMaterials.labelCapacity') ?></small>
                                                <div class="fw-bold"><?= $location->capacity ?></div>
                                            </div>
                                        </div>                                        
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bi bi-geo-alt text-primary me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted"><?= lang('RawMaterials.labelLocationType') ?></small>
                                                <div class="fw-bold"><?= $location->location_type ?></div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bi bi-clipboard-data text-primary me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted"><?= lang('RawMaterials.labelCurrentOccupancy') ?></small>
                                                <div class="fw-bold"><?= $location->current_occupancy ?></div>
                                            </div>
                                        </div>                                        

                                    </div>
                                </div>
                                
                            <p class="card-text mt-3"><?= $location->description ?></p>                                

                            <p class="mb-0 mt-5"><strong><?= lang('Clients.labelHistory') ?></strong></p>
            
                            <div class="text-secondary"><?= lang('Clients.labelAddedToClients') ?>: 
                            <?=  date('H:i - d-M-y', strtotime($location->created_at)) ?> 
                            (<?= $location->created_at !== null ? $location->created_at->humanize() : '' ?>)
                            </div> 

                            <div class="text-secondary"><?= lang('Clients.labelLastEdited') ?>: 
                            <?=  date('H:i - d-M-y', strtotime($location->updated_at)) ?> 
                            (<?= $location->updated_at !== null ? $location->updated_at->humanize() : '' ?>)
                            </div>

                            </div>
                        </div>             
                    
            </div>           

        </div>
    
</x-admin-box>
 
<?php $this->endSection() ?>