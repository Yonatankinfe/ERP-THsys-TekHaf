<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>


<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/personnels') ?>" class="back">← <?= lang('Hr.branchTitle') ?></a>
            <h2><?= $personnel->position_title ?></h2>
        </div>
        <?php if (auth()->user()->can('personnels.create')): ?>
            <div class="col-auto actions">
                <?php if ($personnel->request_status === 'ceo_pending' && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                    <!-- Approve button for ceo_pending -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/approvalformceo/' . esc($personnel->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.approve') ?>
                    </button>
                    <!-- Back to Draft button for ceo_pending -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill backtodraft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/backtodraftform/' . esc($personnel->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.backToDraft') ?>
                    </button>
                    <!-- Reject button for ceo_pending -->
                    <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/rejectedceoForm/' . esc($personnel->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.rejected') ?>
                    </button>
                <?php elseif ($personnel->request_status === 'draft'): ?>
                    <!-- Show Edit button for draft status -->
                    <a href="<?= $adminLink . 'edit/' . esc($personnel->hash_id) ?>"
                        class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill edit-btn">
                        <?= lang('Hr.edit') ?>
                    </a>
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                        <!-- Approve button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill approve-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/approvalformceo/' . esc($personnel->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.approve') ?>
                        </button>
                        <!-- Back to Draft button -->
                       
                        <!-- Reject button -->
                        <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/rejectedceoForm/' . esc($personnel->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.rejected') ?>
                        </button>
                    <?php elseif (auth()->user()->inGroup('hr_manager')): ?>
                        <!-- Request CEO button for hr_manager when status is draft -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill request-ceo-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/requestceoform/' . esc($personnel->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.requestCEO') ?>
                        </button>
                    <?php else: ?>
                        <!-- Show Request for Approval for non-superadmin, non-admin, non-ceo, non-hr_manager users -->
                        <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill request-approval-btn"
                            hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/requestform/' . esc($personnel->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.requestApproval') ?>
                        </button>
                    <?php endif; ?>
                <?php elseif ($personnel->request_status === 'hr_pending' && auth()->user()->inGroup('hr_manager')): ?>
                    <!-- Request CEO button for hr_manager when status is hr_pending -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill request-ceo-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/requestceoform/' . esc($personnel->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.requestCEO') ?>
                    </button>
                    <!-- Back to Draft button for hr_manager when status is hr_pending -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill backtodraft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/backtodraftform/' . esc($personnel->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.backToDraft') ?>
                    </button>
                    <!-- Reject button for hr_manager when status is hr_pending -->
                    <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 g-2 py-2 rounded-pill rejected-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/rejectedhrform/' . esc($personnel->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.rejected') ?>
                    </button>
                  <?php elseif (in_array($personnel->request_status, ['approved', 'rejected']) && auth()->user()->inGroup('superadmin')): ?>
                    <!-- Back to Draft button for superadmin when status is approved or rejected -->
                    <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 g-2 py-2 rounded-pill backtodraft-btn"
                        hx-get="<?= site_url(ADMIN_AREA . '/hr/personnels/backtodraftform/' . esc($personnel->hash_id)) ?>"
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
// Fetch requested_by user details
$createdBy = $personnel->requested_by;
$user = $userModel->find($createdBy);
$fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';

// Fetch action_by user details
$actionBy = $personnel->action_by;
$actionByUser = $userModel->find($actionBy);
$fullNameActionBy = $actionByUser ? ($actionByUser->first_name . ' ' . $actionByUser->last_name) : 'N/A';
?>
  <div class="row">
    <div class="col-md-8 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-end">
            <div class="p-2">
              <dl class="row mb-0 gy-0">
                
                <dt class="col-6 fw-semibold mb-1"><?= lang('Hr.positionType') ?></dt>
                <dd class="col-6 text-muted mb-1"><?= esc($personnel->position_type) ?></dd>

                <dt class="col-6 fw-semibold mb-1"><?= lang('Hr.numberOfPositions') ?></dt>
                <dd class="col-6 text-muted mb-1"><?= esc($personnel->number_of_positions) ?></dd>

                <dt class="col-6 fw-semibold mb-1"><?= lang('Hr.budgetAmount') ?></dt>
                <dd class="col-6 text-muted mb-1"><?= esc($personnel->budget_amount) ?></dd>

                <dt class="col-6 fw-semibold mb-1"><?= lang('Hr.requestType') ?></dt>
                <dd class="col-6 text-muted mb-1"><?= ucfirst(esc($personnel->request_type)) ?></dd>

                <dt class="col-6 fw-semibold mb-1"><?= lang('Hr.expectedStartDate') ?></dt>
                <dd class="col-6 text-muted mb-1"><?= esc($personnel->expected_start_date) ?></dd>
                    <p>
                <div class="col-6 mb-1"><?= lang('Hr.department') ?></div>
                <dd class="col-6 text-muted mb-1"><?= esc($personnel->department_name) ?></dd>

                <div class="col-6  mb-1"><?= lang('Hr.requestedBy') ?></div>
                <dd class="col-6 text-muted mb-1"><?= esc($fullNameCreatedBy) ?></dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title py-2"><?= lang('Hr.requiredSkills') ?></h5>
          <ul class="list-disc pl-5">
            <?php
            $skills = array_map('trim', explode(',', $personnel->required_skills));
            foreach ($skills as $skill) {
                echo '<li>' . esc($skill) . '</li>';
            }
            ?>
          </ul>
        </div>
      </div>
    </div>
  </div>



<x-admin-box>
      <!-- descrition Section -->
    <div class="mb-4">
      <h5 class="fw-semibold mb-2"><?= lang('Hr.description') ?></h5>
      <p class="text-muted mb-0"><?= esc($personnel->request_description) ?></p>
    </div>
    <!-- Summary Section -->
    <div class="mb-4">
      <h5 class="fw-semibold mb-2"><?= lang('Hr.summary') ?></h5>
      <p class="text-muted mb-0"><?= esc($personnel->summary) ?></p>
    </div>
    <!-- Reason Section -->
    <div class="mb-4">
      <h5 class="fw-semibold mb-2"><?= lang('Hr.reason') ?></h5>
      <p class="text-muted mb-0"><?= esc($personnel->reason) ?></p>
    </div>
    <!-- Notes Section -->
    <div class="mb-2">
      <h5 class="fw-semibold mb-2"><?= lang('Hr.notes') ?></h5>
      <p class="text-muted mb-0"><?= esc($personnel->notes) ?></p>
    </div>
</x-admin-box>

 <?php if (!empty($personnel->category) && $personnel->category !== null): ?>
  <x-admin-box>
  <!-- catagory -->
      <div class="mb-4">
          <h5 class="fw-semibold mb-2"><?= lang('Hr.catagory') ?></h5>
          <div class="d-flex flex-wrap gap-2">
              <?php
              // Split the skills by commas, then filter out empty entries
              $skills = array_filter(array_map('trim', explode(',', $personnel->category)));
              foreach ($skills as $skill): ?>
                  <?php if (!empty($skill)): ?>
                      <span class="badge   text-dark rounded-pill"><?= esc($skill) ?></span>
                  <?php endif; ?>
              <?php endforeach; ?>
          </div>
      </div>
  </x-admin-box>
<?php endif; ?>

<x-admin-box>
  <table id="personnels" class="table table-hover" style="width:100%">
    <thead>
      <tr>
        <th><?= lang('Hr.comment') ?></th>
        <th><?= lang('Hr.actionBy') ?></th>
        <th><?= lang('Hr.actionAt') ?></th>
        <th><?= lang('Hr.request_status') ?></th>
      </tr>
    </thead>
    <tbody>
        <td>
          <p>
            <?php
            if (!empty($personnel->ceo_comments)) {
                echo htmlspecialchars($personnel->ceo_comments);
            } elseif (!empty($personnel->hr_comments)) {
                echo htmlspecialchars($personnel->hr_comments);
            
            } else {
                echo 'No comments';
            }
            ?>
          </p>
        </td>
      <td>
        <?php
          echo esc($fullNameActionBy);
        ?>
      </td>
      <td>
        <?php
          // Use the most recent date
          $dates = array_filter([
            !empty($personnel->hr_reviewed_at) ? strtotime($personnel->hr_reviewed_at) : null,
            !empty($personnel->ceo_reviewed_at) ? strtotime($personnel->ceo_reviewed_at) : null,
          ]);
          echo !empty($dates) ? esc(date('d/m/Y', max($dates))) : 'N/A';
        ?>
      </td>
      <td>
        <?php if ($personnel->request_status === 'draft'): ?>
              <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Hr.draft') ?></span>
          <?php elseif ($personnel->request_status === 'pending'): ?>
              <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.pending') ?></span>
          <?php elseif ($personnel->request_status === 'hr_pending'): ?>
              <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.hr_pending') ?></span>
          <?php elseif ($personnel->request_status === 'ceo_pending'): ?>
              <span class="badge bg-warning bg-opacity text-dark rounded-pill"><?= lang('Hr.ceoPending') ?></span>
          <?php elseif ($personnel->request_status === 'approved'): ?>
              <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Hr.approved') ?></span>
          <?php elseif ($personnel->request_status === 'hr_rejected'): ?>
              <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.hrRejected') ?></span>
          <?php elseif ($personnel->request_status === 'rejected'): ?>
              <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.rejected') ?></span>
          <?php else: ?>
              <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill">Unknown</span>
        <?php endif; ?>
      </td>
    </tbody>

  </table>
      <script>
    $(document).ready(function() {
        const table = $('#personnels').DataTable({
        });
        table.draw();
    });
    </script>
</x-admin-box>

<?php $this->endSection() ?>






     