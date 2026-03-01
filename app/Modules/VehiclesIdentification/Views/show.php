<?php 
use CodeIgniter\I18n\Time;
$this->extend('master') ?>
<?php $this->section('main') ?>

<!-- Page Header with improved styling -->
<x-page-head>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= site_url(ADMIN_AREA . '/tractors') ?>" 
               class="btn btn-outline-secondary btn-sm rounded-circle p-0" 
               style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="h3 mb-0 fw-semibold">Tractor Details</h1>
                    <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                        <i class="fas fa-tractor me-1"></i> <?= old('model', $vehicle->model ?? '') ?>
                    </span>
                </div>
                <p class="text-muted mb-0 mt-1">
                    <i class="fas fa-info-circle me-1"></i> Vehicle Identification • 
                    Chassis: <?= old('chassis_number', $vehicle->chassis_number ?? '') ?>
                </p>
            </div>
        </div>
        
        <?php if (auth()->user()->can('vehicleidentification.edit')): ?>
            <a href="<?= url_to('vehicleidentification-edit', $vehicle->hash_id) ?>" 
               class="btn btn-primary px-4 py-2 rounded-pill">
                <?= lang('VehiclesIdentification.edit') ?>
            </a>
        <?php endif ?>
    </div>
</x-page-head>

<!-- Quick Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-primary-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-primary text-white rounded-3">
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Year of Manufacture</h6>
                        <h4 class="mb-0 fw-bold"><?= old('year_of_manufacture', $vehicle->year_of_manufacture ?? '—') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-success-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-success text-white rounded-3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Amount</h6>
                        <h4 class="mb-0 fw-bold"><?= number_format($vehicle->merchandise_amount ?? 0, 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 <?= ($vehicle->under_merchandise ?? 0) == 1 ? 'bg-gradient-warning-soft' : 'bg-gradient-info-soft' ?> h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm <?= ($vehicle->under_merchandise ?? 0) == 1 ? 'bg-warning' : 'bg-info' ?> text-white rounded-3">
                            <i class="fas <?= ($vehicle->under_merchandise ?? 0) == 1 ? 'fa-hand-holding-usd' : 'fa-check-circle' ?>"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Under Merchandise</h6>
                        <h4 class="mb-0 fw-bold"><?= ($vehicle->under_merchandise ?? 0) == 1 ? 'Yes' : 'No' ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-info-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-info text-white rounded-3">
                            <i class="fas fa-tag"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Model</h6>
                        <h4 class="mb-0 fw-bold"><?= old('model', $vehicle->model ?? '—') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row">
            <!-- Avatar Section -->
            <div class="col-lg-3 mb-4 mb-lg-0">
                <div class="card bg-light border-0">
                    <div class="card-body text-center">
                        <?= $this->include('App\Modules\VehiclesIdentification\Views\_avatar') ?>
                        <h5 class="mt-3 mb-1 fw-semibold"><?= old('itemName', $itemName ?? '') ?></h5>
                        <p class="text-muted small mb-0">Item Name</p>
                    </div>
                </div>
            </div>
            
            <!-- Basic Information -->
            <div class="col-lg-9">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <i class="fas fa-tractor me-2 text-primary"></i>Basic Information
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.chassis_number') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-barcode text-muted"></i></span>
                                    <input type="text" class="form-control bg-white" value="<?= old('chassis_number', $vehicle->chassis_number ?? '') ?>" disabled>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.engine_number') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-engine text-muted"></i></span>
                                    <input type="text" class="form-control bg-white" value="<?= old('engine_number', $vehicle->engine_number ?? '') ?>" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern Tabs Design -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <ul class="nav nav-tabs card-header-tabs" id="tractorTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="#tabs-general" class="nav-link active" data-bs-toggle="tab" role="tab">
                    <i class="fas fa-info-circle me-2"></i>General
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#tabs-notes" class="nav-link" data-bs-toggle="tab" role="tab">
                    <i class="fas fa-sticky-note me-2"></i>Notes
                </a>
            </li>
        </ul>
    </div>
    
    <div class="card-body p-4">
        <div class="tab-content" id="tractorTabsContent">
            <!-- General Tab -->
            <div class="tab-pane fade show active" id="tabs-general" role="tabpanel">
                <div class="row" x-data="{underMerchandise: '<?= $vehicle->under_merchandise ?? '0' ?>'}">
                    <!-- Left Column -->
                    <div class="col-lg-6">
                        <!-- Merchandise Status Card -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-hand-holding-usd me-2 text-primary"></i>Merchandise Status
                                </h6>
                                
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.under_merchandise') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="fas fa-toggle-on text-muted"></i></span>
                                        <input type="text" class="form-control bg-white" value="<?= ($vehicle->under_merchandise ?? 0) == 1 ? 'Yes' : 'No' ?>" disabled>
                                    </div>
                                </div>
                                
                                <div x-show="underMerchandise === '1'" x-cloak>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.bank_name') ?></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="fas fa-university text-muted"></i></span>
                                                <input type="text" class="form-control bg-white" value="<?= mb_strtoupper(mb_strtolower($bankName ?? '')) ?>" disabled>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.merchandise_date') ?></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                                                <input type="text" class="form-control bg-white" value="<?= old('merchandise_date', $vehicle->merchandise_date ?? '') ?>" disabled>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <?php
                                                $maturityDate = old('maturity_date', $vehicle->maturity_date ?? '');
                                                $humanizedMaturityDate = old('maturity_date', custom_humanize($vehicle->maturity_date ?? ''));
                                                $maturityDisplay = !empty($maturityDate) ? $maturityDate . ' (' . $humanizedMaturityDate . ')' : '';
                                            ?>
                                            <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.maturity_date') ?></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="fas fa-clock text-muted"></i></span>
                                                <input type="text" class="form-control bg-white" value="<?= $maturityDisplay ?>" disabled>
                                            </div>
                                            <?php if (!empty($maturityDate) && strpos($humanizedMaturityDate, 'ago') !== false): ?>
                                            <div class="mt-2">
                                                <span class="badge bg-warning-soft text-warning">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Matured
                                                </span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.amount') ?></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="fas fa-dollar-sign text-muted"></i></span>
                                                <input type="text" class="form-control bg-white" value="<?= number_format($vehicle->merchandise_amount ?? 0, 2) ?>" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="col-lg-6">
                        <!-- Tractor Details Card -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-cog me-2 text-primary"></i>Tractor Details
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.model') ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-tag text-muted"></i></span>
                                            <input type="text" class="form-control bg-white" value="<?= old('model', $vehicle->model ?? '') ?>" disabled>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.year_of_manufacture') ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-calendar text-muted"></i></span>
                                            <input type="text" class="form-control bg-white" value="<?= old('year_of_manufacture', $vehicle->year_of_manufacture ?? '') ?>" disabled>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-semibold"><?= lang('VehiclesIdentification.purchase_date') ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-shopping-cart text-muted"></i></span>
                                            <input type="text" class="form-control bg-white" value="<?= old('purchase_date', $vehicle->purchase_date ?? '') ?>" disabled>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($vehicle->created_at) || !empty($vehicle->updated_at)): ?>
                                    <div class="col-12 mt-3">
                                        <hr class="my-3">
                                        <div class="row g-3">
                                            <?php if (!empty($vehicle->created_at)): ?>
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Created</small>
                                                <span class="fw-semibold"><?= date('M j, Y g:i A', strtotime($vehicle->created_at)) ?></span>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($vehicle->updated_at)): ?>
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Last Updated</small>
                                                <span class="fw-semibold"><?= date('M j, Y g:i A', strtotime($vehicle->updated_at)) ?></span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notes Tab -->
            <div class="tab-pane fade" id="tabs-notes" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-sticky-note me-2 text-primary"></i><?= lang('VehiclesIdentification.notes') ?>
                                </h6>
                                
                                <textarea class="form-control bg-white" rows="8" disabled><?= old('notes', $vehicle->notes ?? '') ?></textarea>
                                
                                <?php if (!empty($vehicle->notes)): ?>
                                <div class="alert alert-info bg-white border-0 shadow-sm mt-3">
                                    <div class="d-flex">
                                        <i class="fas fa-info-circle mt-1 me-2 text-info"></i>
                                        <div>
                                            <small class="text-muted">Additional notes about this tractor</small>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modals-container"></div>

<style>
/* Custom styles matching the previous pages */
.bg-gradient-primary-soft { background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); }
.bg-gradient-success-soft { background: linear-gradient(135deg, rgba(25, 135, 84, 0.1) 0%, rgba(25, 135, 84, 0.05) 100%); }
.bg-gradient-info-soft { background: linear-gradient(135deg, rgba(13, 202, 240, 0.1) 0%, rgba(13, 202, 240, 0.05) 100%); }
.bg-gradient-warning-soft { background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%); }
.bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
.bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
.bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
.bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }

.avatar-sm {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.card-header-tabs {
    margin-bottom: -0.75rem;
    border-bottom: 0;
}

.card-header-tabs .nav-link {
    border: none;
    color: #6c757d;
    padding: 0.75rem 1.25rem;
    font-weight: 500;
    transition: all 0.2s;
}

.card-header-tabs .nav-link:hover {
    color: #0d6efd;
    background-color: rgba(13, 110, 253, 0.05);
    border-radius: 0.5rem 0.5rem 0 0;
}

.card-header-tabs .nav-link.active {
    color: #0d6efd;
    background-color: transparent;
    border-bottom: 3px solid #0d6efd;
}

.input-group-text {
    border-right: none;
    background-color: #f8f9fa;
}

.input-group .form-control {
    border-left: none;
}

.input-group .form-control:disabled {
    background-color: white;
}

/* Card hover effects */
.card {
    /*transition: transform 0.2s, box-shadow 0.2s;*/
}

.card:hover {
    /*box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;*/
}

/* Alpine.js cloak */
[x-cloak] { display: none !important; }

/* Responsive adjustments */
@media (max-width: 768px) {
    .page-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .avatar-sm {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
}
</style>

<?php $this->endSection() ?>