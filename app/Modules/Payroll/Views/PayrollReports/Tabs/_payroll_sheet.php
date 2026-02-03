<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><?= lang('Payroll.payrollSheetTitle') ?></h5>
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
                    <th><?= lang('Payroll.branch') ?></th>
                    <th><?= lang('Payroll.department') ?></th>
                    <th class="text-end"><?= lang('Payroll.basicSalary') ?></th>
                    <th class="text-end"><?= lang('Payroll.overtime') ?></th>
                    <th class="text-end"><?= lang('Payroll.grossPay') ?></th>
                    <th class="text-end"><?= lang('Payroll.incomeTaxAmount') ?></th>
                    <th class="text-end"><?= lang('Payroll.pensionEmp') ?></th>
                    <th class="text-end"><?= lang('Payroll.totalDeductions') ?></th>
                    <th class="text-end"><?= lang('Payroll.netPay') ?></th>
                    <th><?= lang('Payroll.status') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sheets)): ?>
                    <?php 
                    $totalBasic = 0;
                    $totalOvertime = 0;
                    $totalGross = 0;
                    $totalTax = 0;
                    $totalPension = 0;
                    $totalDeductions = 0;
                    $totalNet = 0;
                    
                    foreach ($sheets as $index => $sheet): 
                        $totalBasic += $sheet->basic_salary;
                        $totalOvertime += $sheet->overtime_pay;
                        $totalGross += $sheet->gross_pay;
                        $totalTax += $sheet->income_tax;
                        $totalPension += $sheet->pension_employee_amount;
                        $totalDeductions += $sheet->total_deductions;
                        $totalNet += $sheet->net_pay;
                    ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($sheet->first_name . ' ' . $sheet->father_name) ?></td>
                            <td><?= esc($sheet->branch_name ?? 'N/A') ?></td>
                            <td><?= esc($sheet->department_name ?? 'N/A') ?></td>
                            <td class="text-end"><?= number_format($sheet->basic_salary, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->overtime_pay, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->gross_pay, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->income_tax, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->pension_employee_amount, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->total_deductions, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->net_pay, 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $sheet->status === 'Paid' ? 'success' : ($sheet->status === 'Approved' ? 'info' : ($sheet->status === 'Verified' ? 'warning' : 'secondary')) ?>">
                                    <?= esc($sheet->status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="4" class="text-end"><?= lang('Payroll.total') ?>:</td>
                        <td class="text-end"><?= number_format($totalBasic, 2) ?></td>
                        <td class="text-end"><?= number_format($totalOvertime, 2) ?></td>
                        <td class="text-end"><?= number_format($totalGross, 2) ?></td>
                        <td class="text-end"><?= number_format($totalTax, 2) ?></td>
                        <td class="text-end"><?= number_format($totalPension, 2) ?></td>
                        <td class="text-end"><?= number_format($totalDeductions, 2) ?></td>
                        <td class="text-end"><?= number_format($totalNet, 2) ?></td>
                        <td></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center text-muted py-4"><?= lang('Payroll.noPayrollDataAvailable') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>