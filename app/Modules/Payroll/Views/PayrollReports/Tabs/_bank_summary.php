<?php
$bankMap = [];
foreach ($employeeBanks as $empBank) {
    $bankMap[$empBank->employee_id] = $empBank;
}

$allApprovedOrOnhold = !empty($sheets);
if ($allApprovedOrOnhold) {
    foreach ($sheets as $sheet) {
        if ($sheet->status !== 'Approved' && $sheet->status !== 'Onhold' && $sheet->status !== 'Paid') {
            $allApprovedOrOnhold = false;
            break;
        }
    }
}

$bankGroups = [];
$totalNetPay = 0;
$totalEmployees = 0;

foreach ($sheets as $sheet) {
    if (isset($bankMap[$sheet->employee_id])) {
        $empBank = $bankMap[$sheet->employee_id];

        $bankId = (int) ($empBank->bank_id ?? 0);
        $bankName = (string) ($empBank->name ?? '');

        if (!isset($bankGroups[$bankId])) {
            $bankGroups[$bankId] = [
                'bank_id' => $bankId,
                'bank_name' => $bankName,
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

        $bankGroups[$bankId]['employees'][] = [
            'name' => trim(implode(' ', array_filter($nameParts, static fn ($p) => $p !== ''))),
            'account_number' => $empBank->account_number,
            'net_pay' => $sheet->net_pay,
            'status' => (string) ($sheet->status ?? '')
        ];
        
        $bankGroups[$bankId]['total'] += $sheet->net_pay;
        $totalNetPay += $sheet->net_pay;
        $totalEmployees++;
    }
}

foreach ($bankGroups as &$group) {
    usort($group['employees'], static function (array $a, array $b) {
        return strtolower($a['name'] ?? '') <=> strtolower($b['name'] ?? '');
    });
}
unset($group);
?>

<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-1"><?= lang('Payroll.bankSummaryReport') ?></h5>
            <?php if (empty($isPrint ?? false)): ?>
                <?php if (isset($companyPaymentBank->payment_bank_name) && $companyPaymentBank->payment_bank_name): ?>
                    <p class="text-muted mb-0"><?= lang('Payroll.companyPaymentBank') ?>: <strong><?= esc($companyPaymentBank->payment_bank_name) ?></strong></p>
                <?php else: ?>
                    <p class="text-warning mb-0"><i data-lucide="alert-triangle" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.noPaymentBankConfigured') ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if (empty($isPrint ?? false)): ?>
            <!-- <div class="d-flex gap-2">
                <?php if (!empty($periodHashId ?? '')): ?>
                    <a class="btn btn-outline-secondary" href="<?= esc(site_url(ADMIN_AREA . '/payroll/reports/print-bank-letters/' . $periodHashId)) ?>" target="_blank" rel="noopener noreferrer">
                        <i data-lucide="printer" class="me-1" style="width: 16px; height: 16px;"></i>Print All Letters
                    </a>
                <?php endif; ?>

                <?php if (!empty($printUrl ?? '')): ?>
                    <a class="btn btn-outline-primary" href="<?= esc($printUrl) ?>" target="_blank" rel="noopener noreferrer">
                        <i data-lucide="printer" class="me-1" style="width: 16px; height: 16px;"></i>Print All Banks
                    </a>
                <?php endif; ?>
            </div> -->
        <?php endif; ?>
    </div>

    <?php if (empty($bankGroups)): ?>
        <div class="alert alert-info">
            <i data-lucide="info" class="me-2" style="width: 20px; height: 20px;"></i>
            <?= lang('Payroll.noEmployeesFound') ?>
        </div>
    <?php else: ?>
        <?php if (! empty($isPrint ?? false)): ?>
            <style>
                @media print {
                    .bank-page-break {
                        page-break-after: always;
                    }

                    thead {
                        display: table-header-group;
                    }

                    tfoot {
                        display: table-row-group;
                    }
                }
            </style>

            <?php
                $filterBankId = (int) (service('request')->getGet('bank_id') ?? 0);
                $printGroups = array_values($bankGroups);
                usort($printGroups, static function (array $a, array $b) {
                    return strtolower(trim((string) ($a['bank_name'] ?? ''))) <=> strtolower(trim((string) ($b['bank_name'] ?? '')));
                });

                if ($filterBankId > 0) {
                    $printGroups = array_values(array_filter($printGroups, static function (array $g) use ($filterBankId) {
                        return (int) ($g['bank_id'] ?? 0) === $filterBankId;
                    }));
                }

                $grandTotalPrint = 0.0;
            ?>

            <?php foreach ($printGroups as $gIndex => $group): ?>
                <?php
                    $bankName = (string) ($group['bank_name'] ?? '');

                    $bankTotal = 0;
                    $sn = 1;
                ?>

                <div class="mb-3">
                    <h6 class="mb-1"><?= esc($bankName) ?></h6>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 55px;">#</th>
                                <th>Name</th>
                                <th><?= lang('Payroll.accountNumber') ?></th>
                                <th class="text-end" style="width: 140px;">
                                    <?= lang('Payroll.netPay') ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($group['employees'] ?? []) as $emp): ?>
                                <?php
                                    $isOnhold = (($emp['status'] ?? '') === 'Onhold');
                                    if ($isOnhold) {
                                        continue;
                                    }
                                    $bankTotal += (float) ($emp['net_pay'] ?? 0);
                                ?>
                                <tr>
                                    <td><?= $sn++ ?></td>
                                    <td>
                                        <?php
                                            $employeeName = (string) ($emp['name'] ?? '');
                                            $employeeName = function_exists('mb_strtoupper') ? mb_strtoupper($employeeName, 'UTF-8') : strtoupper($employeeName);
                                        ?>
                                        <?= esc($employeeName) ?>
                                    </td>
                                    <td><span class="text-dark"><?= esc($emp['account_number'] ?? '') ?></span></td>
                                    <td class="text-end"><?= number_format((float) ($emp['net_pay'] ?? 0), 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end"><?= lang('Payroll.bankTotal') ?>:</th>
                                <th class="text-end"><?= number_format($bankTotal, 2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <?php $grandTotalPrint += (float) $bankTotal; ?>

                <?php if ($filterBankId === 0 && $gIndex < count($printGroups) - 1): ?>
                    <div class="bank-page-break"></div>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if ($filterBankId === 0): ?>
                <div class="mt-4">
                    <div class="d-flex justify-content-end">
                        <table class="table table-sm table-bordered" style="max-width: 420px;">
                            <tbody>
                                <tr class="table-warning">
                                    <th class="text-end"><?= lang('Payroll.totalNetPay') ?>:</th>
                                    <th class="text-end" style="width: 160px;"><?= number_format($grandTotalPrint, 2) ?></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <?php foreach ($bankGroups as $bankId => $group): ?>
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0">
                                <i data-lucide="landmark" class="me-2" style="width: 20px; height: 20px;"></i>
                                <?= esc($group['bank_name'] ?? '') ?>
                            </h5>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <?php if (!empty($periodHashId ?? '') && ! empty($group['bank_id']) && $allApprovedOrOnhold): ?>
                                <a class="btn btn-sm btn-outline-secondary" href="<?= esc(site_url(ADMIN_AREA . '/payroll/reports/print-bank-letter/' . $periodHashId . '/' . (int) $group['bank_id'])) ?>" target="_blank" rel="noopener noreferrer">Print Letter</a>
                                <a class="btn btn-sm btn-outline-primary" href="<?= esc(site_url(ADMIN_AREA . '/payroll/reports/print/' . $periodHashId . '/bank-summary?bank_id=' . (int) $group['bank_id'])) ?>" target="_blank" rel="noopener noreferrer">Print List</a>
                            <?php endif; ?>
                            <span class="badge bg-warning text-dark"><?= count($group['employees']) ?> <?= lang('Payroll.employees') ?></span>
                        </div>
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
                                            <?php
                                                $employeeName = (string) ($emp['name'] ?? '');
                                                $employeeName = function_exists('mb_strtoupper') ? mb_strtoupper($employeeName, 'UTF-8') : strtoupper($employeeName);
                                            ?>
                                            <?= esc($employeeName) ?>
                                            <?php if (($emp['status'] ?? '') === 'Onhold'): ?>
                                                <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size: 0.65rem; line-height: 1; padding: 0.15rem 0.35rem;">!</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="text-dark"><?= esc($emp['account_number']) ?></span></td>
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