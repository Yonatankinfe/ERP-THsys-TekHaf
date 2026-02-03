<?php
$bankMap = [];
foreach ($employeeBanks as $empBank) {
    $bankMap[$empBank->employee_id] = $empBank;
}

$bankGroups = [];
$totalNetPay = 0;
$totalEmployees = 0;

foreach ($sheets as $sheet) {
    if (isset($bankMap[$sheet->employee_id])) {
        $empBank = $bankMap[$sheet->employee_id];
        
        if (isset($companyPaymentBank->payment_bank_id) && $companyPaymentBank->payment_bank_id) {
            if ($empBank->bank_id != $companyPaymentBank->payment_bank_id) {
                continue; 
            }
        }
        
        $bankName = $empBank->bank_name;
        
        if (!isset($bankGroups[$bankName])) {
            $bankGroups[$bankName] = [
                'employees' => [],
                'total' => 0
            ];
        }
        
        $bankGroups[$bankName]['employees'][] = [
            'name' => trim($sheet->first_name . ' ' . $sheet->father_name),
            'account_number' => $empBank->account_number,
            'net_pay' => $sheet->net_pay
        ];
        
        $bankGroups[$bankName]['total'] += $sheet->net_pay;
        $totalNetPay += $sheet->net_pay;
        $totalEmployees++;
    }
}
?>

<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-1"><?= lang('Payroll.bankSummaryReport') ?></h5>
            <?php if (isset($companyPaymentBank->payment_bank_name) && $companyPaymentBank->payment_bank_name): ?>
                <p class="text-muted mb-0"><?= lang('Payroll.companyPaymentBank') ?>: <strong><?= esc($companyPaymentBank->payment_bank_name) ?></strong></p>
            <?php else: ?>
                <p class="text-warning mb-0"><i data-lucide="alert-triangle" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.noPaymentBankConfigured') ?></p>
            <?php endif; ?>
        </div>
        <?php if (empty($isPrint ?? false)): ?>
            <?php if (!empty($printUrl ?? '')): ?>
                <a class="btn btn-outline-primary" href="<?= esc($printUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <i data-lucide="printer" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.print') ?>
                </a>
            <?php else: ?>
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i data-lucide="printer" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.print') ?>
                </button>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php if (empty($bankGroups)): ?>
        <div class="alert alert-info">
            <i data-lucide="info" class="me-2" style="width: 20px; height: 20px;"></i>
            <?= lang('Payroll.noEmployeesFound') ?>
        </div>
    <?php else: ?>
        <?php foreach ($bankGroups as $bankName => $group): ?>
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i data-lucide="landmark" class="me-2" style="width: 20px; height: 20px;"></i>
                        <?= esc($bankName) ?>
                    </h5>
                    <span class="badge bg-primary"><?= count($group['employees']) ?> <?= lang('Payroll.employees') ?></span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th><?= lang('Payroll.employeeName') ?></th>
                                <th><?= lang('Payroll.accountNumber') ?></th>
                                <th class="text-end"><?= lang('Payroll.netPay') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1; ?>
                            <?php foreach ($group['employees'] as $emp): ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <td><?= esc($emp['name']) ?></td>
                                    <td><code><?= esc($emp['account_number']) ?></code></td>
                                    <td class="text-end"><?= number_format($emp['net_pay'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end"><?= lang('Payroll.bankTotal') ?>:</th>
                                <th class="text-end"><?= number_format($group['total'], 2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($isPrint ?? false)): ?>
            <div class="card bg-light mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1"><?= lang('Payroll.totalEmployees') ?></h6>
                            <h3 class="mb-0"><?= number_format($totalEmployees) ?></h3>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6 class="text-muted mb-1"><?= lang('Payroll.totalNetPay') ?></h6>
                            <h3 class="mb-0 text-success"><?= number_format($totalNetPay, 2) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php if (empty($isPrint ?? false)): ?>
    <script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    </script>
<?php endif; ?>