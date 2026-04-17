<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Payroll Sheet Branch Summary</h5>
        <?php if (!empty($printUrl ?? '')): ?>
            <a class="btn btn-sm btn-outline-primary" href="<?= esc($printUrl) ?>" target="_blank" rel="noopener noreferrer">
                <i data-lucide="printer" class="me-1" style="width: 14px; height: 14px;"></i>Print
            </a>
        <?php else: ?>
            <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i data-lucide="printer" class="me-1" style="width: 14px; height: 14px;"></i>Print
            </button>
        <?php endif; ?>
    </div>
    <p class="text-muted">Basic salary to net pay for each branch.</p>
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th style="width: 40px;"></th>
                    <th>Branch</th>
                    <th class="text-end">Employees</th>
                    <th class="text-end">Basic Salary</th>
                    <th class="text-end">Gross Pay</th>
                    <th class="text-end">Total Deductions</th>
                    <th class="text-end">Net Pay</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sheets)): ?>
                    <?php 
                    $branchData = [];
                    foreach ($sheets as $sheet) {
                        $branch = $sheet->branch_name ?? 'Unassigned';
                        if (!isset($branchData[$branch])) {
                            $branchData[$branch] = [
                                'basic_salary' => 0,
                                'gross_pay' => 0,
                                'total_deductions' => 0,
                                'net_pay' => 0,
                                'employees' => []
                            ];
                        }
                        $branchData[$branch]['basic_salary'] += $sheet->basic_salary;
                        $branchData[$branch]['gross_pay'] += $sheet->gross_pay;
                        $branchData[$branch]['total_deductions'] += $sheet->total_deductions;
                        $branchData[$branch]['net_pay'] += $sheet->net_pay;
                        $branchData[$branch]['employees'][] = $sheet;
                    }
                    
                    $grandTotal = ['basic_salary' => 0, 'gross_pay' => 0, 'total_deductions' => 0, 'net_pay' => 0];
                    $branchIndex = 0;
                    foreach ($branchData as $branch => $data):
                        $grandTotal['basic_salary'] += $data['basic_salary'];
                        $grandTotal['gross_pay'] += $data['gross_pay'];
                        $grandTotal['total_deductions'] += $data['total_deductions'];
                        $grandTotal['net_pay'] += $data['net_pay'];
                        $branchIndex++;
                    ?>
                        <tr class="branch-summary-row" style="cursor: pointer;" <?php if (empty($isPrint ?? false)): ?>onclick="toggleBranchEmployees(<?= $branchIndex ?>)"<?php endif; ?>>
                            <td class="text-center">
                                <i data-lucide="chevron-right" id="branch-icon-<?= $branchIndex ?>" style="width: 16px; height: 16px; transition: transform 0.2s;"></i>
                            </td>
                            <td><strong><?= esc($branch) ?></strong></td>
                            <td class="text-end"><?= count($data['employees']) ?></td>
                            <td class="text-end"><?= number_format($data['basic_salary'], 2) ?></td>
                            <td class="text-end"><?= number_format($data['gross_pay'], 2) ?></td>
                            <td class="text-end"><?= number_format($data['total_deductions'], 2) ?></td>
                            <td class="text-end"><?= number_format($data['net_pay'], 2) ?></td>
                        </tr>
                        <tr id="branch-employees-<?= $branchIndex ?>" class="branch-employees-row" style="display: none;" <?php if (!empty($isPrint ?? false)): ?>hidden<?php endif; ?>>
                            <td colspan="7" class="p-0">
                                <div class="bg-light p-3">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead>
                                            <tr class="table-secondary">
                                                <th>Employee Code</th>
                                                <th>Employee Name</th>
                                                <th class="text-end">Basic Salary</th>
                                                <th class="text-end">Gross Pay</th>
                                                <th class="text-end">Total Deductions</th>
                                                <th class="text-end">Net Pay</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['employees'] as $employee): ?>
                                                <tr>
                                                    <td><?= esc($employee->employee_code) ?></td>
                                                    <td>
                                                        <?php
                                                            $fatherPart = trim((string) ($employee->last_name ?? ($employee->father_name ?? '')));
                                                            $grandPart  = trim((string) ($employee->grand_father_name ?? ''));

                                                            $nameParts = [trim((string) ($employee->first_name ?? ''))];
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
                                                    <td class="text-end"><?= number_format($employee->basic_salary, 2) ?></td>
                                                    <td class="text-end"><?= number_format($employee->gross_pay, 2) ?></td>
                                                    <td class="text-end"><?= number_format($employee->total_deductions, 2) ?></td>
                                                    <td class="text-end"><?= number_format($employee->net_pay, 2) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td></td>
                        <td>Total</td>
                        <td class="text-end"><?= count($sheets) ?></td>
                        <td class="text-end"><?= number_format($grandTotal['basic_salary'], 2) ?></td>
                        <td class="text-end"><?= number_format($grandTotal['gross_pay'], 2) ?></td>
                        <td class="text-end"><?= number_format($grandTotal['total_deductions'], 2) ?></td>
                        <td class="text-end"><?= number_format($grandTotal['net_pay'], 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No data available</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($isPrint ?? false)): ?>
<script>
function toggleBranchEmployees(branchIndex) {
    const employeesRow = document.getElementById('branch-employees-' + branchIndex);
    const icon = document.getElementById('branch-icon-' + branchIndex);
    
    if (employeesRow.style.display === 'none') {
        employeesRow.style.display = 'table-row';
        icon.style.transform = 'rotate(90deg)';
    } else {
        employeesRow.style.display = 'none';
        icon.style.transform = 'rotate(0deg)';
    }
    
    // Reinitialize lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Initialize lucide icons on page load
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>
<?php endif; ?>