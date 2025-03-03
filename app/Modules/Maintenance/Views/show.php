<?php
use CodeIgniter\I18n\Time;
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>

<?php $this->endSection() ?>


<x-page-head>
<div class="row">
<div class="col">    
<a href="<?= url_to('maintenancerequest-list') ?>" class="back">&larr; <?= lang('Maintenance.maintenanceRequestTitle') ?></a>
<h2>Maintenance request: <?= esc($request->order_number) ?></h2>
</div>

<?php if (auth()->user()->can('maintenancerequest.edit')): ?>
<div class="col-auto">

<button type="button" class="btn btn-primary me-1" data-bs-toggle="modal" data-bs-target="#addActivityModal"><?= lang('Maintenance.addActivity') ?> </button>

<a href="<?= url_to('maintenancerequest-edit', $request->hash_id) ?>" class="btn btn-primary text-decoration-none"><?= lang('Maintenance.editMaintenanceRequest') ?></a>    
</div>
<?php endif ?>

</div>    

</x-page-head>


<div class="row mb-5">
<div class="col-12 col-sm-12 col-md-8 mb-3">
<div class="card mb-4 border rounded-3 shadow-sm h-100">
<div class="card-body" style="min-height: 200px;">
<div class="row">
<div class="col-md-7">
<h5>Request details</h5>

<div class="mb-1">
Vehicle plate number: <?= $vehicle->plate_number ?>
</div>

<div class="mb-1">
Request date: <?= esc($request->requested_date) ?> (<?= $request->requested_date !== null ? custom_humanize($request->requested_date) : '' ?>)
</div>

<div class="mb-1">
Description: <?= esc($request->problem_description) ?>
</div>

<div class="mb-1">
Requested by: Biniam Debessay
</div>

<div class="mb-1">
Status: <?= getMaintenanceRequestStatusBadge(esc($request->status)) ?>
</div>

<p class="mb-0 mt-3"><strong>History</strong></p>


<div class="text-secondary">Created at: <?=  date('H:i - d-M-y', strtotime($request->created_at)) ?> (<?= $request->created_at !== null ? $request->created_at->humanize() : '' ?>)</div> 
<div class="text-secondary">Last edited: <?=  date('H:i - d-M-y', strtotime($request->updated_at)) ?> (<?= $request->updated_at !== null ? $request->updated_at->humanize() : '' ?>)</div> 

</div>
<div class="col-md-5">
<h5>Mechanic details</h5>

<div class="mb-1">
<b><?= $mechanic->first_name ?? 'Unassigned' ?> <?= $mechanic->last_name ?? '' ?></b>
</div>

</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-sm-12 col-md-4 mb-3">
<div class="card mb-4 border rounded-3 shadow-sm h-100">
<div class="card-body">
<h5><?= lang('Vehicles.vehicleDetails') ?></h5>

<div class="mb-1">
<?= lang('Vehicles.plateNumber') ?>: <?= $vehicle->plate_number ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.brand') ?>: <?= standardize_name($vehicle->brand) ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.vehicleType') ?>: <?= standardize_name($vehicle->vehicle_type) ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.chassisNumber') ?>: <?= $vehicle->chassis_number ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.engineNumber') ?>: <?= $vehicle->engine_number ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.status') ?>: <?= standardize_name($vehicle->status) ?>
</div>

</div>
</div>
</div>

</div>









    <h4>Maintenance activities</h4>

    

    <table class="table table-lg table-strip3d table-hover">
        <thead>
            <tr>
                <th>Type</th>
                <th>Date</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Oil Change</td>
                <td>2024-07-27</td>
                <td>Replaced oil and filter</td>
                <td>Completed</td>
                <td>
                    <button class="btn btn-sm btn-secondary">Edit</button>
                    <button class="btn btn-sm btn-secondary">Delete</button>
                </td>
            </tr>
            </tbody>
    </table>

    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-labelledby="addActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="addActivityModalLabel">New maintenance activity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>

                        <p> </p>
                        <p> </p>
       
                        </form>
                </div>
                <div class="modal-footer border-top-0">
                    
                    <button type="button" class="btn btn-primary">Save activity</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


<div id="modals-container"></div>
<br/>

<?php $this->endSection() ?>