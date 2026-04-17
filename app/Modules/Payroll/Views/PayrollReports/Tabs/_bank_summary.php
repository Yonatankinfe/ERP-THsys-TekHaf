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

        $bankName = $empBank->name;
        
        if (!isset($bankGroups[$bankName])) {
            $bankGroups[$bankName] = [
                'employees' => [],
                'total' => 0
            ];
        }
        
        $fatherPart = trim((string) ($sheet->last_name ?? ($sheet->father_name ?? '')));
        $grandPart  = trim((string) ($sheet->grand_father_name ?? ''));
        $nameParts = [trim((string) ($sheet->first_name ?? ''))];
        if ($fatherPart !== '') {
            $nameParts[] = $fatherPart;
        }
        if ($grandPart !== '') {
            $nameParts[] = $grandPart;
        }

        $bankGroups[$bankName]['employees'][] = [
            'name' => trim(implode(' ', array_filter($nameParts, static fn ($p) => $p !== ''))),
            'account_number' => $empBank->account_number,
            'net_pay' => $sheet->net_pay,
            'status' => (string) ($sheet->status ?? '')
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
        <?php if (! empty($isPrint ?? false)): ?>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 55px;">#</th>
                            <th><?= lang('Payroll.employeeName') ?></th>
                            <th><?= lang('Payroll.bankName') ?></th>
                            <th><?= lang('Payroll.accountNumber') ?></th>
                            <th class="text-end" style="width: 140px;">
                                <?= lang('Payroll.netPay') ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $rows = [];
                            foreach ($bankGroups as $bankName => $group) {
                                foreach ($group['employees'] as $emp) {
                                    if (($emp['status'] ?? '') === 'Onhold') {
                                        continue;
                                    }
                                    $rows[] = [
                                        'bank' => (string) $bankName,
                                        'name' => (string) ($emp['name'] ?? ''),
                                        'account' => (string) ($emp['account_number'] ?? ''),
                                        'net_pay' => (float) ($emp['net_pay'] ?? 0),
                                        'status' => (string) ($emp['status'] ?? ''),
                                    ];
                                }
                            }
                            usort($rows, static function (array $a, array $b) {
                                $bankA = strtolower(trim((string) ($a['bank'] ?? '')));
                                $bankB = strtolower(trim((string) ($b['bank'] ?? '')));
                                if ($bankA !== $bankB) {
                                    return $bankA <=> $bankB;
                                }

                                $nameA = strtolower(trim((string) ($a['name'] ?? '')));
                                $nameB = strtolower(trim((string) ($b['name'] ?? '')));
                                return $nameA <=> $nameB;
                            });

                            $sn = 1;
                            $currentBank = null;
                            $bankTotal = 0;
                            $grandTotal = 0;
                        ?>

                        <?php foreach ($rows as $r): ?>
                            <?php
                                $bankName = trim((string) ($r['bank'] ?? ''));
                                $bankLabel = $bankName !== '' ? strtoupper($bankName) : 'NO BANK';
                                if ($bankLabel !== $currentBank) {
                                    if ($currentBank !== null) {
                                        echo '<tr class="table-light fw-bold">';
                                        echo '<td colspan="4" class="text-end">SUBTOTAL</td>';
                                        echo '<td class="text-end">' . number_format($bankTotal, 2) . '</td>';
                                        echo '</tr>';
                                    }

                                    echo '<tr style="background:#fff3cd; font-weight:700;">';
                                    echo '<td colspan="5">' . esc($bankLabel) . '</td>';
                                    echo '</tr>';

                                    $currentBank = $bankLabel;
                                    $bankTotal = 0;
                                }

                                $netPay = (float) ($r['net_pay'] ?? 0);
                                $bankTotal += $netPay;
                                $grandTotal += $netPay;
                            ?>
                            <tr>
                                <td><?= $sn++ ?></td>
                                <td>
                                    <?php $isOnhold = (($r['status'] ?? '') === 'Onhold'); ?>
                                    <span class="<?= $isOnhold ? 'text-warning fw-semibold' : '' ?>">
                                        <?php
                                            $employeeName = (string) ($r['name'] ?? '');
                                            $employeeName = function_exists('mb_strtoupper') ? mb_strtoupper($employeeName, 'UTF-8') : strtoupper($employeeName);
                                        ?>
                                        <?= esc($employeeName) ?>
                                    </span>
                                    <?php if ($isOnhold): ?>
                                        <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size: 0.65rem; line-height: 1; padding: 0.15rem 0.35rem;">!</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($r['bank'] ?? '') ?></td>
                                <td><?= esc($r['account'] ?? '') ?></td>
                                <td class="text-end"><?= number_format($netPay, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if ($currentBank !== null): ?>
                            <tr class="table-light fw-bold">
                                <td colspan="4" class="text-end">SUBTOTAL</td>
                                <td class="text-end"><?= number_format($bankTotal, 2) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">GRAND TOTAL</td>
                            <td class="text-end"><?= number_format($grandTotal, 2) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <?php foreach ($bankGroups as $bankName => $group): ?>
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i data-lucide="landmark" class="me-2" style="width: 20px; height: 20px;"></i>
                            <?= esc($bankName) ?>
                        </h5>
                        <span class="badge bg-warning text-dark"><?= count($group['employees']) ?> <?= lang('Payroll.employees') ?></span>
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
                                        <td>
                                            <?php $isOnhold = (($emp['status'] ?? '') === 'Onhold'); ?>
                                            <span class="<?= $isOnhold ? 'text-warning fw-semibold' : '' ?>">
                                                <?php
                                                    $employeeName = (string) ($emp['name'] ?? '');
                                                    $employeeName = function_exists('mb_strtoupper') ? mb_strtoupper($employeeName, 'UTF-8') : strtoupper($employeeName);
                                                ?>
                                                <?= esc($employeeName) ?>
                                            </span>
                                            <?php if ($isOnhold): ?>
                                                <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size: 0.65rem; line-height: 1; padding: 0.15rem 0.35rem;">!</span>
                                            <?php endif; ?>
                                        </td>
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
        <?php endif; ?>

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
                            <h3 class="mb-0 text-warning"><?= number_format($totalNetPay, 2) ?></h3>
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