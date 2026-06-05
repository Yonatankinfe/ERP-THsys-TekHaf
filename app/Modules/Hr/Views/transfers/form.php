<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/hr/transfers') ?>" class="back">&larr; <?= lang('Hr.requestTitle') ?></a>
    <div class="col d-flex align-items-center gap-2">
        <h2 class="mb-0">
            <?= ! is_null($transfer->id ?? null) ? lang('Hr.editRequest') : lang('Hr.newRequest') ?>
        </h2> 
        <span class="badge bg-secondary bg-opacity-9 border border-secondary border-opacity-25 rounded-3 d-inline-flex align-items-center justify-content-center fw-medium">
            <?= lang('Hr.draft') ?>
        </span>
    </div>
</x-page-head>
<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($transfer->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $transfer->id ?>">
    <?php endif; ?>

    <x-admin-box>
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="text-primary mb-3 pb-2">
                            <i class="fas fa-users me-2"></i><?= lang('Hr.transferParties') ?>
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="requested_by"><?= lang('Hr.requestedBy') ?></label>
                                <input type="text" class="form-control" id="requested_by" name="requested_by" value="<?= esc($employeeFullName ?? $employee->name ?? 'N/A') ?>" readonly>
                                <input type="hidden" name="employee_id" value="<?= esc($employee->id ?? '') ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="approved_by"><?= lang('Hr.approvingSupervisor') ?></label>
                                <input type="text" class="form-control" id="approved_by" name="approved_by" value="<?= esc($supervisorFullNameStr ?? 'N/A') ?>" readonly>
                                <input type="hidden" name="supervisor_id" value="<?= isset($supervisor->id) ? esc($supervisor->id) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3 pb-2">
                            <i class="fas fa-exchange-alt me-2"></i>
                            <?= lang('Hr.transferDetails') ?>
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="from_branch_id">
                                    <?= lang('Hr.fromBranch') ?>
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="from_branch_id" name="from_branch_id" required>
                                    <option value="" disabled <?= empty($transfer->from_branch_id ?? $employee->branch_id ?? '') ? 'selected' : '' ?>></option>
                                    <?php foreach ($allBranches as $branch): ?>
                                        <option value="<?= $branch->id ?>" <?= ($transfer->from_branch_id ?? $employee->branch_id ?? '') == $branch->id ? 'selected' : '' ?>>
                                            <?= esc($branch->name ?? $branch->branch_name ?? '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="to_branch_id">
                                    <?= lang('Hr.toBranch') ?>
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="to_branch_id" name="to_branch_id" required>
                                    <option value="" selected disabled></option>
                                    <?php 
                                    $currentBranchId = $transfer->from_branch_id ?? $employee->branch_id ?? 0;
                                    foreach ($allBranches as $branch): 
                                        if ($branch->id != $currentBranchId): ?>
                                            <option value="<?= $branch->id ?>" <?= ($transfer->to_branch_id ?? '') == $branch->id ? 'selected' : '' ?>>
                                                <?= esc($branch->name ?? $branch->branch_name ?? '') ?>
                                            </option>
                                        <?php endif;
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label for="reason" class="">
                                <?= lang('Hr.reasonForTransfer') ?>
                                <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="reason" name="reason" rows="4" required><?= esc($transfer->reason ?? '') ?></textarea>
                        </div>

                    </div>
                    
                    <div class="d-flex justify-content-end  pt-4 mt-4">
                        <button type="submit" class="d-inline-flex align-items-center btn btn-primary btn-lg rounded-pill px-4">
                           <?= lang('Hr.save') ?>
                        </button>
                    </div>
                </div>
             </div> 
        </div> 
    </x-admin-box>
</form>
   
        

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<?php $this->endSection() ?>