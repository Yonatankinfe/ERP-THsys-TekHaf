<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <a href="<?= url_to('branches-list') ?>" class="back">← <?= lang('Branches.branchTitle') ?></a>
            <h2><?= $branch->branch_name ?></h2>
        </div>
        <?php if (auth()->user()->can('branches.create')): ?>
            <div class="col-auto actions">
                <?php if ($branch->approval_status === 'draft'): ?>
                    <!-- Show Edit button for all with permission -->
                    <a href="<?= url_to('branch-edit', esc($branch->hash_id)) ?>"
                        class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill edit-btn">
                        <?= lang('Hr.edit') ?>
                    </a>
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                        <!-- Approve button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                            hx-get="<?= url_to('branch-approvalform', esc($branch->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Branches.approve') ?>
                        </button>
                        <!-- Rejected button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                            hx-get="<?= url_to('branch-rejectedform', esc($branch->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Branches.rejected') ?>
                        </button>
                    <?php else: ?>
                        <!-- Show Request for Approval for non-superadmin, non-admin, non-ceo users -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill request-approval-btn"
                            hx-get="<?= url_to('branch-requestform',esc($branch->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Branches.requestApproval') ?>
                    </button>
                    <?php endif; ?>
                <?php elseif ($branch->approval_status === 'pending' && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                    <!-- Approve button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                        hx-get="<?= url_to('branch-approvalform', esc($branch->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Branches.approve') ?>
                    </button>
                    <!-- Back to Draft button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill back-to-draft-btn"
                        hx-get="<?= url_to('branch-backtodraftform', esc($branch->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Branches.backToDraft') ?>
                    </button>
                    <!-- Rejected button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                        hx-get="<?= url_to('branch-rejectedform', esc($branch->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Branches.rejected') ?>
                    </button>
                <?php elseif (in_array($branch->approval_status, ['approved', 'rejected']) && auth()->user()->inGroup('superadmin')): ?>
                    <!-- Back to Draft button for superadmin when status is approved or rejected -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill back-to-draft-btn"
                        hx-get="<?= url_to('branch-backtodraftform', esc($branch->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Branches.backToDraft') ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<?php 
  $user = $userModel->find($branch->created_by);
  $userupdated = $userModel->find($branch->updated_by);
  $userapproved = $userModel->find($branch->approved_by);
  $userreverted = $userModel->find($branch->revert_by);
  // For rejected_by, we need to check if the user exists
  $userrejected = $userModel->find($branch->rejected_by);
  $fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
  $fullNameApprovedBy = ($branch->approved_by && $userapproved) ? ($userapproved->first_name . ' ' . $userapproved->last_name) : 'N/A';
  $fullNameRevertedBy = ($branch->revert_by && $userreverted) ? ($userreverted->first_name . ' ' . $userreverted->last_name) : 'N/A';
  $fullNamerejectedBy = ($branch->rejected_by && $userrejected) ? ($userrejected->first_name . ' ' . $userrejected->last_name) : 'N/A';
  $fullNameUpdatedBy = ($branch->updated_by && $userupdated) 
  ? ($userupdated->first_name . ' ' . $userupdated->last_name) 
  : 'N/A';

  $employee = null;
  foreach ($employeesAll as $e) {
    if ($e->employee_id == $branch->employee_id) {
        $employee = $e;
        break;
    }
  }   
  $fullName = $employee ? trim($employee->first_name . ' ' . $employee->last_name) : 'N/A';
?>

<x-admin-box>
  <h3><?= lang('Branches.about') ?></h3>
  <p><?= esc($branch->description) ?></p>
</x-admin-box>

<x-admin-box>
  <div class="row text-center mt-4">
    <?php if($branch->employee_id): ?>
        <div class="col-sm-4 mb-2 pt-2">
            <h5 class="fw-semibold"><?= lang('branches.branchOfficer') ?></h5>
            <p class="text-muted"><?= esc($fullName) ?></p>
        </div>
    <?php endif; ?>
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('Branches.country') ?></h5>
      <p class="text-muted"><?= esc($branch->country) ?></p>
    </div>
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"> <?= lang('Branches.city') ?></h5>
      <p class="text-muted"><?= esc($branch->city) ?></p>
    </div>
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('Branches.address') ?></h5>
      <p class="text-muted"><?= esc($branch->address) ?></p>
    </div>
    <div class="col-sm-4 mb-2 pt-2">
      <h5 class="fw-semibold"><?= lang('Branches.phoneNumber') ?></h5>
      <p class="text-muted"><?= esc($branch->phone_number) ?></p>
    </div>
    
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('Branches.email') ?></h5>
      <p class="text-muted"><?= esc($branch->email) ?></p>
    </div>
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('Branches.postalAddress') ?></h5>
      <p class="text-muted"><?= esc($branch->postal_code) ?></p>
    </div>

    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('Branches.status') ?></h5>
      <p class="text-muted"><?= esc($branch->status) ?></p>
    </div>            
    <div class="col-sm-4 mb-2 pt-2">
      <h5 class="fw-semibold"><?= lang('branches.createdBy') ?></h5>
      <p class="text-muted"><?= esc($fullNameCreatedBy) ?></p>
    </div>
    <div class="col-sm-4 mb-2 pt-2">
      <h5 class="fw-semibold"><?= lang('branches.createdAt') ?></h5>
      <p class="text-muted"><?= esc($branch->created_at) ?></p>
    </div>
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('branches.updatedBy') ?></h5>
      <p class="text-muted"><?= esc($fullNameUpdatedBy) ?></p>
    </div>
    <div class="col-sm-4 mb-2">
      <h5 class="fw-semibold"><?= lang('Branches.openingDate') ?></h5>
      <p class="text-muted"><?= esc($branch->opening_date) ?></p>
    </div>
  </div>  
</x-admin-box>

<x-admin-box>
    <table id="branches" class="table table-hover" style="width:100%">
        <thead>
            <tr>
                <th><?= lang('Branches.comment') ?></th>
                <th><?= lang('Branches.actionBy') ?></th>
                <th><?= lang('Branches.actionAt') ?></th>
                <th><?= lang('Branches.approvalStatus') ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <p>
                        <?php
                        if (!empty($branch->approval_comment)) {
                            echo htmlspecialchars($branch->approval_comment);
                        } elseif (!empty($branch->rejected_comment)) {
                            echo htmlspecialchars($branch->rejected_comment);
                        } elseif (!empty($branch->revert_comment)) {
                            echo htmlspecialchars($branch->revert_comment);
                        } else {
                            echo 'No comments';
                        }
                        ?>
                    </p>
                </td>
                <td>
                    <?php
                    if (!empty($branch->approval_comment) && !empty($fullNameApprovedBy)) {
                        echo esc($fullNameApprovedBy);
                    } elseif (!empty($branch->rejected_comment) && !empty($fullNameRejectedBy)) {
                        echo esc($fullNameRejectedBy);
                    } elseif (!empty($branch->revert_comment) && !empty($fullNameRevertedBy)) {
                        echo esc($fullNameRevertedBy);
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    $dates = array_filter([
                        !empty($branch->approved_at) ? strtotime($branch->approved_at) : null,
                        !empty($branch->rejected_at) ? strtotime($branch->rejected_at) : null,
                        !empty($branch->revert_at) ? strtotime($branch->revert_at) : null,
                    ]);
                    echo !empty($dates) ? esc(date('d/m/Y', max($dates))) : 'N/A';
                    ?>
                </td>
                <td>
                    <?php if ($branch->approval_status === 'draft'): ?>
                        <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Branches.draft') ?></span>
                    <?php elseif ($branch->approval_status === 'pending'): ?>
                        <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Branches.pending') ?></span>
                    <?php elseif ($branch->approval_status === 'approved'): ?>
                        <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Branches.approved') ?></span>
                    <?php elseif ($branch->approval_status === 'rejected'): ?>
                        <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Branches.rejected') ?></span>
                    <?php else: ?>
                        <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill">Unknown</span>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
    <script>
    $(document).ready(function() {
        const table = $('#branches').DataTable({
        });
        table.draw();
    });
    </script>
</x-admin-box>

<?php $this->endSection() ?>