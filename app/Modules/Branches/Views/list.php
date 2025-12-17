<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>


<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Branches.branchTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('branches.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('branch-new') ?>" class="d-inline-flex align-items-center btn btn-primary   px-4 py-2 rounded-pill"><?= lang('Branches.new') ?></a>
                </div>
            <?php endif ?>
        </div>    
</x-page-head>
<x-admin-box>
<!-- <h5>Total branches in array:  <? //count($branches) ?>--><!-- </h5> -->
<link rel="stylesheet"href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
  <table id="branches" class="table table-hover" style="width:100%">
    <thead>
      <tr>
        <th><?= lang('Branches.title') ?></th>
        <th> <?=lang('Branches.phoneNumber') ?></th>
        <th> <?=lang('Branches.branchOfficer') ?></th>
        <th><?= lang('Branches.createdBy') ?></th>
        <th><?= lang('Branches.approvalStatus') ?></th>
        <th><?= lang('Employees.action') ?></th>
      </tr>
    </thead>
    <tbody>
       <?php
        $employeeMap = [];
        foreach ($employeesAll as $e) {
            $employeeMap[$e->employee_id] = $e;
        }
      ?>
      <?php foreach($branches as $branch): ?>
        <?php 
            $createdBy = $branch->created_by;
            $user = $userModel->find($createdBy);
            $emp = $employeeMap[$branch->employee_id] ?? null;
            $fullName = $emp ? trim($emp->first_name . ' ' . $emp->last_name) : 'N/A';
            $userupdated = $userModel->find($branch->approval_status);
            $fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
            $fullNameUpdatedBy = ($branch->updated_by && $userupdated) 
            ? ($userupdated->first_name . ' ' . $userupdated->last_name) 
            : ''; // or use 'N/A'
          ?>
          <?php if (
              $branch->approval_status !== 'draft' ||
              ($branch->approval_status === 'draft' && $branch->created_by == auth()->id())
            ): 
          ?>
        <tr>
          <td>
            <a href="<?= $adminLink . 'show/' . esc($branch->hash_id) ?>" class="dropdown-item">
              <?= $branch->branch_name ?>
            </a>
          </td>
          
          
            <td><?= $branch->phone_number ?></td>
            <td><?= esc($fullName) ?></td>
            <td><?= $fullNameCreatedBy ?>
            <td>
              <?php if (! empty($branch->approval_status === 'draft')): ?>
                <span class="badge bg-secondary bg-opacity-80 text-success-emphasiss rounded-pill"><?= lang('Branches.draft') ?></span>
              <?php elseif ($branch->approval_status === 'pending'): ?>
                <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Branches.pending') ?></span>
              <?php elseif ($branch->approval_status === 'approved'): ?>
                <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Branches.approved') ?></span>
              <?php elseif ($branch->approval_status === 'rejected'): ?>
                <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Branches.rejected') ?></span>
              <?php else: ?>
              <?php endif; ?>
            </td>
             <span style="display: none;">
                <?php $branch->status ?>
                <?= $branch->country ?>
                <?= $branch->city ?>
                <?= $branch->address ?>
                <?= $branch->postal_code ?>
                <?= $branch->email ?>
                <?= $branch->revert_comment ?>
                <?= $branch->rejected_at ?>
                <?= $branch->revert_by ?>
                <?= $branch->revert_at ?>
                <?= $branch->created_at ?>
                <?= $branch->updated_at ?>
                <?= $fullNameUpdatedBy ?>
                <?= $branch->opening_date ?>
                <?php $branch->phone_number ?>
                <?= $branch->description?>
                <?= $branch->approval_comments?>
              </span>
            </td>
            
          <td class="text-center">
            <div class="dropdown">
              <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              </button>
              <ul class="dropdown-menu">
                <li class="text-first">
                  <a href="<?= $adminLink . 'show/' . esc($branch->hash_id) ?>" class="dropdown-item"><?= lang('Employees.show') ?></a>
                </li>
                <?php if ($branch->approval_status !== 'pending' && $branch->approval_status !== 'rejected' && $branch->approval_status !== 'approved'): ?>
                  <li><hr class="dropdown-divider"></li>
                  <li class="text-first edit-item">
                    <a href="<?= $adminLink . 'edit/' . esc($branch->hash_id) ?>" class="dropdown-item"><?= lang('Employees.edit') ?></a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li class="fw-bold request-approval-item" data-id="<?= esc($branch->hash_id) ?>">
                    <a href="#" class="dropdown-item text-primary fw-bold request-approval-link" data-id="<?= esc($branch->hash_id) ?>">
                      <?= lang('Branches.requestApproval') ?>
                    </a>
                  </li>
                <?php endif; ?>
              </ul>
            </div>
          </td>
          </tr>
          <?php endif; ?>
      <?php endforeach; ?>
    </tbody>
</table>

   <script>
  $(document).ready(function() {
    // 1) Init DataTable via jQuery plugin
    const table = $('#branches').DataTable({
      // any options you had before
    });

    // 2) After every draw (initial load, pagination, sort, filter…), hide 'Edit' for pending
    table.on('draw', function() {
      $('#branches tbody tr').each(function () {
        const status = $(this).find('td:nth-child(2)').text().trim().toLowerCase();
        if (status === 'pending') {
          $(this).find('.edit-item').hide();
        }
      });
    });
    // trigger the first one
    table.draw();

    // 3) Delegate click to ANY future .request-approval-link
    let selectedBranchId = null;
    $(document).on('click', '.request-approval-link', function(e) {
      e.preventDefault();
      selectedBranchId = $(this).data('id');
      // show bootstrap modal
      new bootstrap.Modal(document.getElementById('approvalModal')).show();
    });

    // 4) Handle confirm in the modal
    $('#confirmApprovalBtn').on('click', function() {
      if (! selectedBranchId) return;

      $.ajax({
        url: '<?= $adminLink ?>request-approval/' + selectedBranchId,
        type: 'POST',
        data: {
          '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        success: function() {
          // find the row containing our button
          const row = $(`.request-approval-link[data-id="${selectedBranchId}"]`).closest('tr');

          // 1) Update approval-status (4nd column)
          row.find('td:nth-child(4)').html(getStatusBadge('pending'));

          // 2) Hide Edit + Request items
          row.find('.edit-item').hide();
          row.find('.request-approval-item').hide();

          // 3) Close modal
          bootstrap.Modal.getInstance(document.getElementById('approvalModal')).hide();
        },
        error: function() {
          alert('Something went wrong, please try again.');
        }
      });
    });

    // 5) Badge helper (same as before)
    function getStatusBadge(status) {
      switch (status) {
        case 'draft':
          return `<span class="badge bg-secondary bg-opacity-80 text-success-emphasis rounded-pill"><?= lang('Branches.draft') ?></span>`;
        case 'pending':
          return `<span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Branches.pending') ?></span>`;
        case 'approved':
          return `<span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Branches.approved') ?></span>`;
        case 'rejected':
          return `<span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Branches.rejected') ?></span>`;
        default:
          return '';
      }
    }
  });
</script>

</x-admin-box>
<!-- Approval Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="approvalModalLabel">Request Approval</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to request approval for this branch?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary rounded-pill" id="confirmApprovalBtn"> Yes, Request </button>
      </div>
    </div>
  </div>
</div>
<!-- End Approval Modal -->
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<?php $this->endSection() ?>