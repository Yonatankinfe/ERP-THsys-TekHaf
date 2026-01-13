<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Departments.departmentTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('departments.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('department-new') ?>" class="d-inline-flex align-items-center btn btn-primary   px-4 py-2 rounded-pill"><?= lang('Departments.new') ?></a>
                </div>
            <?php endif ?>
        </div>    
</x-page-head>
<x-admin-box>

<!-- <h5>Total departments in array:  <? //count($departments) ?>--><!-- </h5> -->

<link rel="stylesheet"href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
  <table id="departments" class="table table-hover" style="width:100%">
    <thead>
      <tr>
        <th><?= lang('Departments.title') ?></th>
        <th><?= lang('Departments.departmentHead') ?></th>
        <th><?= lang('Departments.createdBy') ?></th>
        <th><?= lang('Departments.approvalStatus') ?></th>
        <th><?= lang('Departments.action') ?></th>
      </tr>
    </thead>
    <tbody>
      <?php
        $employeeMap = [];
        foreach ($employeesAll as $e) {
            $employeeMap[$e->employee_id] = $e;
        }
      ?>
      <?php foreach($departments as $department): ?>
        <?php 
            $user = $userModel->find($department->created_by);
            $userupdated = $userModel->find($department->updated_by);
            $emp = $employeeMap[$department->employee_id] ?? null;
            $fullName = $emp ? trim($emp->first_name . ' ' . $emp->last_name) : 'N/A';
            if($department->created_by == null){
              $fullNameCreatedBy = 'N/A';
            }else{
             $fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
            }
            $fullNameUpdatedBy = ($department->updated_by && $userupdated) 
            ? ($userupdated->first_name . ' ' . $userupdated->last_name) 
            : ''; // or use 'N/A'
          ?>
  <?php if (
      $department->approval_status !== 'draft' ||
      ($department->approval_status === 'draft' && $department->created_by == auth()->id())
        ): ?>
        <tr>
          <td>
              <a href="<?= $adminLink . 'show/' . esc($department->hash_id) ?>" class="dropdown-item">
                <?= $department->title?>
              </a>
          </td>
          <td>
            <?= esc($fullName) ?>
          </td>
          <td><?= $fullNameCreatedBy ?>
             <span style="display: none;">
                <?php $department->status ?>
                <?= $department->description?>
                <?= $fullName ?>
                <?= $department->approval_comments?>
            </span>
          </td>
          <td>
            <?php if (! empty($department->approval_status === 'draft')): ?>
                <span class="badge bg-secondary bg-opacity-80 text-success-emphasiss rounded-pill"><?= lang('Departments.draft') ?></span>
              <?php elseif ($department->approval_status === 'pending'): ?>
                <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Departments.pending') ?></span>
              <?php elseif ($department->approval_status === 'approved'): ?>
                <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Departments.approved') ?></span>
              <?php elseif ($department->approval_status === 'rejected'): ?>
                <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Departments.rejected') ?></span>
              <?php else: ?>
            <?php endif; ?>
        </td>
          <td class="text-center">
            <div class="dropdown">
              <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              </button>
              <ul class="dropdown-menu">
                <li class="text-first">
                  <a href="<?= $adminLink . 'show/' . esc($department->hash_id) ?>" class="dropdown-item"><?= lang('Departments.show') ?></a>
                </li>
                <?php if ($department->approval_status !== 'pending' && $department->approval_status !== 'rejected' && $department->approval_status !== 'approved'): ?>
                  <li><hr class="dropdown-divider"></li>
                  <li class="text-first edit-item">
                    <a href="<?= $adminLink . 'edit/' . esc($department->hash_id) ?>" class="dropdown-item"><?= lang('Departments.edit') ?></a>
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
      <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
      <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
      <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
   <script>
  $(document).ready(function() {
    // 1) Init DataTable via jQuery plugin
    const table = $('#departments').DataTable({
      // any options you had before
    });

    // 2) After every draw (initial load, pagination, sort, filter…), hide 'Edit' for pending
    table.on('draw', function() {
      $('#departments tbody tr').each(function () {
        const status = $(this).find('td:nth-child(2)').text().trim().toLowerCase();
        if (status === 'pending') {
          $(this).find('.edit-item').hide();
        }
      });
    });
    // trigger the first one
    table.draw();

    // 3) Delegate click to ANY future .request-approval-link
    let selectedDepartmentId = null;
    $(document).on('click', '.request-approval-link', function(e) {
      e.preventDefault();
      selectedDepartmentId = $(this).data('id');
      // show bootstrap modal
      new bootstrap.Modal(document.getElementById('approvalModal')).show();
    });

    // 4) Handle confirm in the modal
    $('#confirmApprovalBtn').on('click', function() {
      if (! selectedDepartmentId) return;

      $.ajax({
        url: '<?= $adminLink ?>request-approval/' + selectedDepartmentId,
        type: 'POST',
        data: {
          '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        success: function() {
          // find the row containing our button
          const row = $(`.request-approval-link[data-id="${selectedDepartmentId}"]`).closest('tr');

          // 1) Update approval-status (3rd column)
          row.find('td:nth-child(3)').html(getStatusBadge('pending'));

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
          return `<span class="badge bg-secondary bg-opacity-80 text-success-emphasis rounded-pill"><?= lang('Departments.draft') ?></span>`;
        case 'pending':
          return `<span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Departments.pending') ?></span>`;
        case 'approved':
          return `<span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Departments.approved') ?></span>`;
        case 'rejected':
          return `<span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Departments.rejected') ?></span>`;
        default:
          return '';
      }
    }
  });
</script>

</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<?php $this->endSection() ?>