<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><?= lang('Payroll.pensionPayableSummary') ?></h5>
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
                    <th class="text-end"><?= lang('Payroll.basicSalary') ?></th>
                    <th class="text-end"><?= lang('Payroll.employeeRate') ?></th>
                    <th class="text-end"><?= lang('Payroll.employeeAmount') ?></th>
                    <th class="text-end"><?= lang('Payroll.employerRate') ?></th>
                    <th class="text-end"><?= lang('Payroll.employerAmount') ?></th>
                    <th class="text-end"><?= lang('Payroll.total') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sheets)): ?>
                    <?php 
                    $totalEmployee = 0;
                    $totalEmployer = 0;
                    foreach ($sheets as $index => $sheet): 
                        $totalEmployee += $sheet->pension_employee_amount;
                        $totalEmployer += $sheet->pension_employer_amount;
                    ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?php
                                    $fatherPart = trim((string) ($sheet->last_name ?? ($sheet->father_name ?? '')));
                                    $grandPart  = trim((string) ($sheet->grand_father_name ?? ''));

                                    $nameParts = [trim((string) ($sheet->first_name ?? ''))];
                                    if ($fatherPart !== '') {
                                        $nameParts[] = $fatherPart;
                                    }
                                    if ($grandPart !== '') {
                                        $nameParts[] = $grandPart;
                                    }

                                    $employeeName = trim(implode(' ', array_filter($nameParts, static fn ($p) => $p !== '')));
                                    $employeeName = function_exists('mb_strtoupper') ? mb_strtoupper($employeeName, 'UTF-8') : strtoupper($employeeName);
                                ?>
                                <?= esc($employeeName) ?>
                            </td>
                            <td><?= esc($sheet->tin_number ?? lang('Payroll.na')) ?></td>
                            <td><?= esc($sheet->branch_name ?? lang('Payroll.na')) ?></td>
                            <td class="text-end"><?= number_format($sheet->basic_salary, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->pension_employee_rate, 2) ?>%</td>
                            <td class="text-end"><?= number_format($sheet->pension_employee_amount, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->pension_employer_rate, 2) ?>%</td>
                            <td class="text-end"><?= number_format($sheet->pension_employer_amount, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->pension_employee_amount + $sheet->pension_employer_amount, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="6" class="text-end"><?= lang('Payroll.total') ?>:</td>
                        <td class="text-end"><?= number_format($totalEmployee, 2) ?></td>
                        <td></td>
                        <td class="text-end"><?= number_format($totalEmployer, 2) ?></td>
                        <td class="text-end"><?= number_format($totalEmployee + $totalEmployer, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4"><?= lang('Payroll.noDataAvailable') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>