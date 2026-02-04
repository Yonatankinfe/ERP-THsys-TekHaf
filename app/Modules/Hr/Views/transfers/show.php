<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>



<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/transfers') ?>" class="back">← <?= lang('Hr.transferTitle') ?></a>
            <h2><?= $transfer->title ?></h2>
        </div>
        <?php if (auth()->user()->can('transfers.create')): ?>
            <div class="col-auto actions">
                <?php if ($transfer->approval_status === 'draft'): ?>
                    <!-- Show Edit button for all with permission -->
                    <a href="<?= $adminLink . 'edit/' . esc($transfer->hash_id) ?>"
                        class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill edit-btn">
                        <?= lang('Employees.edit') ?>
                    </a>
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                        <!-- Approve button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/transfers/approvalform/' . esc($transfer->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.approve') ?>
                        </button>
                        <!-- Rejected button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/transfers/rejectedform/' . esc($transfer->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.rejected') ?>
                        </button>
                    <?php else: ?>
                        <!-- Show Request for Approval for non-superadmin, non-admin, non-ceo users -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill request-approval-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/transfers/requestform/' . esc($transfer->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.requestApproval') ?>
                        </button>
                    <?php endif; ?>
                <?php elseif ($transfer->approval_status === 'pending' && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                    <!-- Approve button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/transfers/approvalform/' . esc($transfer->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.approve') ?>
                    </button>
                    <!-- Back to Draft button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill back-to-draft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/transfers/backtodraftform/' . esc($transfer->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.backToDraft') ?>
                    </button>
                    <!-- Rejected button for pending status -->
                    <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/transfers/rejectedform/' . esc($transfer->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.rejected') ?>
                    </button>
                <?php elseif (in_array($transfer->approval_status, ['approved', 'rejected']) && auth()->user()->inGroup('superadmin')): ?>
                    <!-- Back to Draft button for superadmin when status is approved or rejected -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill back-to-draft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/transfers/backtodraftform/' . esc($transfer->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.backToDraft') ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>


  <?php 
      $user = $userModel->find($transfer->created_by);
      $userupdated = $userModel->find($transfer->updated_by);
      $userapproved = $userModel->find($transfer->approved_by);
      $userreverted = $userModel->find($transfer->revert_by);
      // For rejected_by, we need to check if the user exists
      $userrejected = $userModel->find($transfer->rejected_by);
      $fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
      $fullNameApprovedBy = ($transfer->approved_by && $userapproved) ? ($userapproved->first_name . ' ' . $userapproved->last_name) : 'N/A';
      $fullNameRevertedBy = ($transfer->revert_by && $userreverted) ? ($userreverted->first_name . ' ' . $userreverted->last_name) : 'N/A';
      $fullNamerejectedBy = ($transfer->rejected_by && $userrejected) ? ($userrejected->first_name . ' ' . $userrejected->last_name) : 'N/A';
      $fullNameUpdatedBy = ($transfer->updated_by && $userupdated) 
          ? ($userupdated->first_name . ' ' . $userupdated->last_name) 
          : 'N/A';
           ?>
<div class="container mt-4">
<div class="row">
  <div class="col-md-8 mb-4">
    <x-admin-box>
      <h3><?= lang('Hr.about') ?></h3>
      <p><?= esc($transfer->description) ?></p>
    </x-admin-box>
  </div>

    <div class="col-md-4 mb-2">
      <x-admin-box>
        <div class="row text-center mt-2 g-1 align-items-center">
            <div class="col-auto fw-bold pe-2">
              <?= lang('Hr.createdBy') ?>
            </div>
          <div class="col-auto text-muted">
            <?= esc($fullNameCreatedBy) ?>
          </div>
        </div>
          
          <div class="row g-1 align-items-center mb-2 mt-2">
            <div class="col-auto fw-bold pe-2 ">
              <?= lang('Hr.createdAt') ?>
            </div>
            <div class="col-auto text-muted">
              <?= esc($transfer->created_at) ?>
            </div>
          </div>

          <div class="row g-1 align-items-center mb-2">
            <div class="col-auto fw-bold pe-2">
              <?= lang('Hr.updatedBy') ?>
            </div>
            <div class="col-auto text-muted">
              <?= esc($fullNameUpdatedBy) ?>
            </div>
          </div>
        </div>
      </x-admin-box>
    </div>
  </div>

<x-admin-box>
    <table id="transfers" class="table table-hover" style="width:100%">
        <thead>
            <tr>
                <th><?= lang('Hr.comment') ?></th>
                <th><?= lang('Hr.actionBy') ?></th>
                <th><?= lang('Hr.actionAt') ?></th>
                <th><?= lang('Hr.approvalStatus') ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <p>
                        <?php
                        if (!empty($transfer->approval_comment)) {
                            echo htmlspecialchars($transfer->approval_comment);
                        } elseif (!empty($transfer->rejected_comment)) {
                            echo htmlspecialchars($transfer->rejected_comment);
                        } elseif (!empty($transfer->revert_comment)) {
                            echo htmlspecialchars($transfer->revert_comment);
                        } else {
                            echo 'No comments';
                        }
                        ?>
                    </p>
                </td>
                <td>
                    <?php
                    if (!empty($transfer->approval_comment) && !empty($fullNameApprovedBy)) {
                        echo esc($fullNameApprovedBy);
                    } elseif (!empty($transfer->rejected_comment) && !empty($fullNameRejectedBy)) {
                        echo esc($fullNameRejectedBy);
                    } elseif (!empty($transfer->revert_comment) && !empty($fullNameRevertedBy)) {
                        echo esc($fullNameRevertedBy);
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    $dates = array_filter([
                        !empty($transfer->approved_at) ? strtotime($transfer->approved_at) : null,
                        !empty($transfer->rejected_at) ? strtotime($transfer->rejected_at) : null,
                        !empty($transfer->revert_at) ? strtotime($transfer->revert_at) : null,
                    ]);
                    echo !empty($dates) ? esc(date('d/m/Y', max($dates))) : 'N/A';
                    ?>
                </td>
                <td>
                    <?php if ($transfer->approval_status === 'draft'): ?>
                        <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Hr.draft') ?></span>
                    <?php elseif ($transfer->approval_status === 'pending'): ?>
                        <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.pending') ?></span>
                    <?php elseif ($transfer->approval_status === 'approved'): ?>
                        <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Hr.approved') ?></span>
                    <?php elseif ($transfer->approval_status === 'rejected'): ?>
                        <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.rejected') ?></span>
                    <?php else: ?>
                        <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill">Unknown</span>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
    <script>
    $(document).ready(function() {
        const table = $('#transfers').DataTable({
        });
        table.draw();
    });
    </script>
</x-admin-box>




<?php $this->endSection() ?>






     