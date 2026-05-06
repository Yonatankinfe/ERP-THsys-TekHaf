<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><?= lang('Payroll.incomeTaxSummary') ?></h5>
        <?php if (empty($isPrint ?? false)): ?>
            <?php if (!empty($printUrl ?? '')): ?>
                <a class="btn btn-sm btn-outline-primary" href="<?= esc($printUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <i data-lucide="printer" class="me-1" style="width: 14px; height: 14px;"></i><?= lang('Payroll.print') ?>
                </a>
            <?php else: ?>
                <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                    <i data-lucide="printer" class="me-1" style="width: 14px; height: 14px;"></i><?= lang('Payroll.print') ?>
                </button>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th><?= lang('Payroll.sn') ?></th>
                    <th><?= lang('Payroll.employeeName') ?></th>
                    <th><?= lang('Payroll.tin') ?></th>
                    <th><?= lang('Payroll.branch') ?></th>
                    <th class="text-end"><?= lang('Payroll.grossPay') ?></th>
                    <th class="text-end"><?= lang('Payroll.taxableIncome') ?></th>
                    <th class="text-end"><?= lang('Payroll.incomeTaxAmount') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sheets)): ?>
                    <?php 
                    $totalGross = 0;
                    $totalTaxable = 0;
                    $totalTax = 0;
                    
                    foreach ($sheets as $index => $sheet): 
                        if (!empty($isPrint ?? false) && (($sheet->status ?? '') === 'Onhold')) {
                            continue;
                        }
                        $totalGross += $sheet->gross_pay;
                        $totalTaxable += $sheet->taxable_income;
                        $totalTax += $sheet->income_tax;
                    ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?php
                                    $fatherPart = trim((string) strtoupper($sheet->last_name ?? ($sheet->father_name ?? '')));
                                    $grandPart  = trim((string) strtoupper($sheet->grand_father_name ?? ''));

                                    $nameParts = [trim((string) strtoupper($sheet->first_name ?? ''))];
                                    if ($fatherPart !== '') {
                                        $nameParts[] = $fatherPart;
                                    }
                                    if ($grandPart !== '') {
                                        $nameParts[] = $grandPart;
                                    }

                                    $employeeName = trim(implode(' ', array_filter($nameParts, static fn ($p) => $p !== '')));
                                ?>
                                <?php $isOnhold = (($sheet->status ?? '') === 'Onhold'); ?>
                                <span class="<?= $isOnhold ? 'text-warning fw-semibold' : '' ?>">
                                    <?= esc($employeeName) ?>
                                </span>
                                <?php if ($isOnhold && empty($isPrint ?? false)): ?>
                                    <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size: 0.65rem; line-height: 1; padding: 0.15rem 0.35rem;">!</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($sheet->tin_number ?? lang('Payroll.na')) ?></td>
                            <td><?= esc($sheet->branch_name ?? lang('Payroll.na')) ?></td>
                            <td class="text-end"><?= number_format($sheet->gross_pay, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->taxable_income, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->income_tax, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="4" class="text-end"><?= lang('Payroll.total') ?>:</td>
                        <td class="text-end"><?= number_format($totalGross, 2) ?></td>
                        <td class="text-end"><?= number_format($totalTaxable, 2) ?></td>
                        <td class="text-end"><?= number_format($totalTax, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4"><?= lang('Payroll.noDataAvailable') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>