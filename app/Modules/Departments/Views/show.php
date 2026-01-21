<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>



<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/settings/departments') ?>" class="back">← <?= lang('Departments.departmentTitle') ?></a>
            <h2><?= $department->title ?></h2>
        </div>
        <?php if (auth()->user()->can('departments.create')): ?>
            <div class="col-auto actions">
                <?php if ($department->approval_status === 'draft'): ?>
                    <!-- Show Edit button for all with permission -->
                    <a href="<?= $adminLink . 'edit/' . esc($department->hash_id) ?>"
                        class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill edit-btn">
                        <?= lang('Departments.edit') ?>
                    </a>
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                        <!-- Approve button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/approvalform/' . esc($department->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Departments.approve') ?>
                        </button>
                        <!-- Rejected button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/rejectedform/' . esc($department->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Departments.rejected') ?>
                        </button>
                    <?php else: ?>
                        <!-- Show Request for Approval for non-superadmin, non-admin, non-ceo users -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill request-approval-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/requestform/' . esc($department->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Departments.requestApproval') ?>
                        </button>
                    <?php endif; ?>
                <?php elseif ($department->approval_status === 'pending' && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                    <!-- Approve button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/approvalform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Departments.approve') ?>
                    </button>
                    <!-- Back to Draft button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill back-to-draft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/backtodraftform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Departments.backToDraft') ?>
                    </button>
                    <!-- Rejected button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/rejectedform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Departments.rejected') ?>
                    </button>
                <?php elseif (in_array($department->approval_status, ['approved', 'rejected']) && auth()->user()->inGroup('superadmin')): ?>
                    <!-- Back to Draft button for superadmin when status is approved or rejected -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill back-to-draft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/backtodraftform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Departments.backToDraft') ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>


  <?php 
      $user = $userModel->find($department->created_by);
      $userupdated = $userModel->find($department->updated_by);
      $userapproved = $userModel->find($department->approved_by);
      $userreverted = $userModel->find($department->revert_by);
      // For rejected_by, we need to check if the user exists
      $userrejected = $userModel->find($department->rejected_by);
      $fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
      $fullNameApprovedBy = ($department->approved_by && $userapproved) ? ($userapproved->first_name . ' ' . $userapproved->last_name) : 'N/A';
      $fullNameRevertedBy = ($department->revert_by && $userreverted) ? ($userreverted->first_name . ' ' . $userreverted->last_name) : 'N/A';
      $fullNamerejectedBy = ($department->rejected_by && $userrejected) ? ($userrejected->first_name . ' ' . $userrejected->last_name) : 'N/A';
      $fullNameUpdatedBy = ($department->updated_by && $userupdated) 
          ? ($userupdated->first_name . ' ' . $userupdated->last_name) 
          : 'N/A';

             

        $employee = null;
            foreach ($employeesAll as $e) {
                if ($e->employee_id == $department->employee_id) {
                    $employee = $e;
                    break;
                }
            }
                
            $fullName = $employee ? trim($employee->first_name . ' ' . $employee->last_name) : 'N/A';
           ?>
<div class="row">
  <div class="col-md-8 mb-4">
    <x-admin-box>
      <h3><?= lang('Departments.about') ?></h3>
      <p><?= esc($department->description) ?></p>
    </x-admin-box>
  </div>

    <div class="col-md-4 mb-2">
      <x-admin-box>
        <?php if($department->employee_id): ?>
            <div class="row text-center mt-2 g-1 align-items-center">
                <div class="col-auto fw-bold pe-2">
                <?= lang('Departments.departmentHead') ?>
                </div>
            <div class="col-auto text-muted">
                <?= esc($fullName) ?>
            </div>
            </div>
        <?php endif; ?>


        <div class="row text-center mt-2 g-1 align-items-center">
            <div class="col-auto fw-bold pe-2">
              <?= lang('Departments.createdBy') ?>
            </div>
          <div class="col-auto text-muted">
            <?= esc($fullNameCreatedBy) ?>
          </div>
        </div>
          
          <div class="row g-1 align-items-center mb-2 mt-2">
            <div class="col-auto fw-bold pe-2 ">
              <?= lang('Departments.createdAt') ?>
            </div>
            <div class="col-auto text-muted">
              <?= esc($department->created_at) ?>
            </div>
          </div>

          <div class="row g-1 align-items-center mb-2">
            <div class="col-auto fw-bold pe-2">
              <?= lang('Departments.updatedBy') ?>
            </div>
            <div class="col-auto text-muted">
              <?= esc($fullNameUpdatedBy) ?>
            </div>
          </div>
        </div>
      </x-admin-box>
    </div>
  

<x-admin-box>
    <table id="departments" class="table table-hover" style="width:100%">
        <thead>
            <tr>
                <th><?= lang('Departments.comment') ?></th>
                <th><?= lang('Departments.actionBy') ?></th>
                <th><?= lang('Departments.actionAt') ?></th>
                <th><?= lang('Departments.approvalStatus') ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <p>
                        <?php
                        if (!empty($department->approval_comment)) {
                            echo htmlspecialchars($department->approval_comment);
                        } elseif (!empty($department->rejected_comment)) {
                            echo htmlspecialchars($department->rejected_comment);
                        } elseif (!empty($department->revert_comment)) {
                            echo htmlspecialchars($department->revert_comment);
                        } else {
                            echo 'No comments';
                        }
                        ?>
                    </p>
                </td>
                <td>
                    <?php
                    if (!empty($department->approval_comment) && !empty($fullNameApprovedBy)) {
                        echo esc($fullNameApprovedBy);
                    } elseif (!empty($department->rejected_comment) && !empty($fullNameRejectedBy)) {
                        echo esc($fullNameRejectedBy);
                    } elseif (!empty($department->revert_comment) && !empty($fullNameRevertedBy)) {
                        echo esc($fullNameRevertedBy);
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    $dates = array_filter([
                        !empty($department->approved_at) ? strtotime($department->approved_at) : null,
                        !empty($department->rejected_at) ? strtotime($department->rejected_at) : null,
                        !empty($department->revert_at) ? strtotime($department->revert_at) : null,
                    ]);
                    echo !empty($dates) ? esc(date('d/m/Y', max($dates))) : 'N/A';
                    ?>
                </td>
                <td>
                    <?php if ($department->approval_status === 'draft'): ?>
                        <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Departments.draft') ?></span>
                    <?php elseif ($department->approval_status === 'pending'): ?>
                        <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Departments.pending') ?></span>
                    <?php elseif ($department->approval_status === 'approved'): ?>
                        <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Departments.approved') ?></span>
                    <?php elseif ($department->approval_status === 'rejected'): ?>
                        <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Departments.rejected') ?></span>
                    <?php else: ?>
                        <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill">Unknown</span>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
    <script>
    $(document).ready(function() {
        const table = $('#departments').DataTable({
        });
        table.draw();
    });
    </script>
</x-admin-box>




<?php $this->endSection() ?>






     