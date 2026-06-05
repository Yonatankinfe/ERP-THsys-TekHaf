<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0"><?= esc($title) ?> - <?= esc($item['name']) ?></h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th><?= lang('Items.adjustment_date') ?></th>
                                    <th><?= lang('Items.adjustment_type') ?></th>
                                    <th><?= lang('Items.quantity') ?></th>
                                    <th><?= lang('Items.previous_stock') ?></th>
                                    <th><?= lang('Items.new_stock') ?></th>
                                    <th><?= lang('Items.reason') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($adjustments as $adj): ?>
                                    <tr>
                                        <td><?= date('Y-m-d', strtotime($adj['adjustment_date'])) ?></td>
                                        <td><?= lang('Items.type_' . $adj['adjustment_type']) ?></td>
                                        <td><?= number_format($adj['quantity'], 2) ?></td>
                                        <td><?= number_format($adj['previous_stock'], 2) ?></td>
                                        <td><?= number_format($adj['new_stock'], 2) ?></td>
                                        <td><?= esc($adj['reason']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>