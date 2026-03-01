<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<!-- Page Header with improved styling -->
<x-page-head>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= site_url(ADMIN_AREA . '/parts') ?>" 
               class="btn btn-outline-secondary btn-sm rounded-circle p-0" 
               style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="h3 mb-0 fw-semibold"><?= old('title', $part->part_name ?? '') ?></h1>
                    <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                        <i class="fas fa-hashtag me-1"></i> <?= old('part_number', $part->part_number ?? '') ?>
                    </span>
                </div>
                <p class="text-muted mb-0 mt-1">
                    <i class="fas fa-cog me-1"></i> <?= lang('Parts.partTitle') ?> • 
                    <?= lang('Parts.labelGeneral') ?>
                </p>
            </div>
        </div>
        
        <?php if (auth()->user()->can('parts.edit')): ?>
            <a class="btn btn-primary px-4 py-2 rounded-pill" href="<?= url_to('part-edit', $part->id) ?>">
                <?= lang('Bonfire.edit') ?>
            </a>
        <?php endif ?>
    </div>
</x-page-head>

<!-- Quick Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 bg-gradient-primary-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-primary text-white rounded-3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Parts.unitPrice') ?></h6>
                        <h4 class="mb-0 fw-bold"><?= number_format(old('unit_price', $part->unit_price ?? 0), 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 bg-gradient-info-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-info text-white rounded-3">
                            <i class="fas fa-barcode"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Parts.partCode') ?></h6>
                        <h4 class="mb-0 fw-bold text-truncate" style="max-width: 200px;"><?= old('part_number', $part->part_number ?? '') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-12 col-lg-4">
        <div class="card border-0 bg-gradient-success-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-success text-white rounded-3">
                            <i class="fas fa-tag"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Parts.partName') ?></h6>
                        <h4 class="mb-0 fw-bold text-truncate" style="max-width: 200px;"><?= old('part_name', $part->part_name ?? '-') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern Tabs Design -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <ul class="nav nav-tabs card-header-tabs" id="partTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="#tabs-general" class="nav-link active" data-bs-toggle="tab" role="tab">
                    <i class="fas fa-info-circle me-2"></i><?= lang('Parts.labelGeneral') ?>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#parthistory" type="button" role="tab"
                        hx-get="<?= url_to('part-history', $part->id) ?>" hx-trigger="click once" hx-target="#parthistory" hx-swap="innerHTML">
                    <i class="fas fa-history me-2"></i><?= lang('Parts.labelHistory') ?>
                </button>
            </li>
        </ul>
    </div>
    
    <div class="card-body p-4">
        <div class="tab-content" id="partTabsContent">
            <!-- General Tab -->
            <div class="tab-pane fade show active" id="tabs-general" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Basic Information Card -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-cog me-2 text-primary"></i>Basic Information
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-semibold"><?= lang('Parts.partCode') ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-barcode text-muted"></i></span>
                                            <input type="text" class="form-control bg-white" disabled value="<?= old('part_number', $part->part_number ?? '') ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-semibold"><?= lang('Parts.partName') ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-tag text-muted"></i></span>
                                            <input type="text" class="form-control bg-white" disabled value="<?= old('part_name', $part->part_name ?? '') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pricing Card -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-dollar-sign me-2 text-primary"></i>Pricing Information
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-semibold"><?= lang('Parts.unitPrice') ?></label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text bg-white"><i class="fas fa-dollar-sign text-muted"></i></span>
                                            <input type="text" class="form-control bg-white" disabled value="<?= number_format(old('unit_price', $part->unit_price ?? 0), 2) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Description Card -->
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-align-left me-2 text-primary"></i><?= lang('Parts.description') ?>
                                </h6>
                                
                                <div class="mb-3">
                                    <textarea class="form-control bg-white" rows="6" disabled><?= old('description', $part->description ?? '') ?></textarea>
                                </div>
                                
                                <?php if (!empty($part->description)): ?>
                                <div class="alert alert-info bg-white border-0 shadow-sm mt-3">
                                    <div class="d-flex">
                                        <i class="fas fa-info-circle mt-1 me-2 text-info"></i>
                                        <div>
                                            <small class="text-muted">Part description last updated: <?= date('F j, Y', strtotime($part->updated_at ?? $part->created_at ?? 'now')) ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Meta Information Card (Optional - if you have created_at/updated_at) -->
                        <?php if (isset($part->created_at) || isset($part->updated_at)): ?>
                        <div class="card bg-light border-0 mt-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-clock me-2 text-primary"></i>System Information
                                </h6>
                                
                                <div class="row g-3">
                                    <?php if (isset($part->created_at)): ?>
                                    <div class="col-sm-6">
                                        <small class="text-muted d-block">Created</small>
                                        <span class="fw-semibold"><?= date('M j, Y g:i A', strtotime($part->created_at)) ?></span>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (isset($part->updated_at)): ?>
                                    <div class="col-sm-6">
                                        <small class="text-muted d-block">Last Updated</small>
                                        <span class="fw-semibold"><?= date('M j, Y g:i A', strtotime($part->updated_at)) ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- History Tab -->
            <div class="tab-pane fade" id="parthistory" role="tabpanel">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles matching the Items page */
.bg-gradient-primary-soft { background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); }
.bg-gradient-success-soft { background: linear-gradient(135deg, rgba(25, 135, 84, 0.1) 0%, rgba(25, 135, 84, 0.05) 100%); }
.bg-gradient-info-soft { background: linear-gradient(135deg, rgba(13, 202, 240, 0.1) 0%, rgba(13, 202, 240, 0.05) 100%); }
.bg-gradient-warning-soft { background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%); }
.bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
.text-primary-soft { color: rgba(13, 110, 253, 0.8); }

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

.input-group .form-control:focus {
    border-left: none;
    box-shadow: none;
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

/* Text truncation for long values */
.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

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