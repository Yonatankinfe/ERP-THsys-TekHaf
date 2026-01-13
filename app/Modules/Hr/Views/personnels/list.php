<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Hr.personnelRequestTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('personnels.create')): ?>
            <div class="col-auto">
                <a href="<?= url_to('personnels-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.new') ?></a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>
<x-admin-box>
    <table id="personnels" class="table table-hover" style="width:100%">
        <thead>
            <tr>
                <th><?= lang('Hr.position_title') ?></th>
                <th><?= lang('Hr.position_type') ?></th>
                <th><?= lang('Hr.department') ?></th>
                <th><?= lang('Hr.request_status') ?></th>
                <th><?= lang('Hr.action') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($personnels as $personnel): ?>
                <tr>
                    <td>
                    <a href="<?= $adminLink . 'show/' . esc($personnel->hash_id) ?>" class="dropdown-item">
                        <?= esc($personnel->position_title) ?>
                    </a>
                    </td>
                    <td><?= esc(ucfirst(ucwords(str_replace('_', ' ', $personnel->position_type)))) ?></td>
                    <td><?= esc(ucfirst($personnel->department_name)) ?>
                        <span style="display: none;">
                            <?= $personnel->summary ?>
                            <?= $personnel->notes ?>
                            <?= $personnel->required_skills ?>
                            <?= $personnel->expected_start_date ?>
                            <?= $personnel->reason ?>
                            <?= $personnel->priority_level ?>
                            <?= $personnel->request_description ?>
                            <?= $personnel->number_of_positions ?>
                            <?= $personnel->budget_amount ?>
                            <?= $personnel->request_type ?>
                            <?= $personnel->hr_comments ?>
                            <?= $personnel->ceo_comments ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($personnel->request_status === 'draft'): ?>
                            <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Hr.draft') ?></span>
                        <?php elseif ($personnel->request_status === 'pending'): ?>
                            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.pending') ?></span>
                        <?php elseif ($personnel->request_status === 'ceo_pending'): ?>
                            <span class="badge bg-warning bg-opacity text-dark rounded-pill"><?= lang('Hr.ceoPending') ?></span>
                        <?php elseif ($personnel->request_status === 'hr_pending' || $personnel->request_status === 'ceo_pending' ): ?>
                            <span class="badge bg-warning bg-opacity text-dark rounded-pill"><?= lang('Hr.hr_pending') ?></span>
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
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false"></button>
                            <ul class="dropdown-menu">
                                <li class="text-first">
                                    <a href="<?= $adminLink . 'show/' . esc($personnel->hash_id) ?>" class="dropdown-item"><?= lang('Hr.show') ?></a>
                                </li>
                                <?php if ($personnel->request_status !== 'ceo_pending' && $personnel->request_status !== 'pending' && $personnel->request_status !== 'rejected' && $personnel->request_status !== 'approved' && $personnel->request_status !== 'hr_rejected' && $personnel->request_status !== 'hr_pending'): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="text-first edit-item">
                                        <a href="<?= $adminLink . 'edit/' . esc($personnel->hash_id) ?>" class="dropdown-item"><?= lang('Hr.edit') ?></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
    $(document).ready(function() {
        const table = $('#personnels').DataTable({
            columnDefs: [
                { orderable: false, targets: 4 } // Disable sorting on actions column
            ]
        });

        table.on('draw', function() {
            $('#personnels tbody tr').each(function() {
                const status = $(this).find('td:nth-child(4)').text().trim().toLowerCase();

                if (status === 'pending') {
                    $(this).find('.edit-item').hide();
                }
            });
        });
        table.draw();
    });
    </script>
</x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<?php $this->endSection() ?>