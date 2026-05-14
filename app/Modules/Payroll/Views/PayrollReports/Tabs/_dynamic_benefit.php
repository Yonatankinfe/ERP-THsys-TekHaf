<div class="p-4">
    <style>
        @media print {
            .table-responsive {
                overflow: visible !important;
            }
            table.table {
                font-size: 0.8rem;
            }
            table.table td,
            table.table th {
                padding: 0.25rem 0.4rem;
            }
        }
    </style>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><?= esc($benefitName) ?> Summary</h5>
        <?php if (empty($isPrint ?? false)): ?>
            <?php if (!empty($printUrl ?? '')): ?>
                <a class="btn btn-sm btn-outline-primary" href="<?= esc($printUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <i data-lucide="printer" class="me-1" style="width: 14px; height: 14px;"></i>Print
                </a>
            <?php else: ?>
                <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                    <i data-lucide="printer" class="me-1" style="width: 14px; height: 14px;"></i>Print
                </button>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>S/N</th>
                    <th>Employee Name</th>
                    <th>Branch</th>
                    <th>Department</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($benefits)): ?>
                    <?php 
                    $total = 0;
                    $index = 1;
                    
                    // Sort benefits by employee name
                    $benefitsWithNames = [];
                    foreach ($benefits as $benefit) {
                        $employeeName = 'N/A';
                        foreach ($sheets as $sheet) {
                            if ((int) ($sheet->employee_id ?? 0) === (int) ($benefit->employee_id ?? 0)) {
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
                                break;
                            }
                        }
                        $benefit->employee_name = $employeeName;
                        $benefitsWithNames[] = $benefit;
                    }
                    
                    // Sort by employee name (case-insensitive)
                    usort($benefitsWithNames, function($a, $b) {
                        return strcasecmp($a->employee_name ?? '', $b->employee_name ?? '');
                    });
                    
                    foreach ($benefitsWithNames as $benefit):
                        $total += (float) ($benefit->amount ?? 0);
                        $employeeName = $benefit->employee_name;
                        $employeeName = function_exists('mb_strtoupper') ? mb_strtoupper($employeeName, 'UTF-8') : strtoupper($employeeName);
                        
                        // Get branch and department info
                        $branchName = 'N/A';
                        $deptName = 'N/A';
                        foreach ($sheets as $sheet) {
                            if ((int) ($sheet->employee_id ?? 0) === (int) ($benefit->employee_id ?? 0)) {
                                $branchName = $sheet->branch_name ?? 'N/A';
                                $deptName = $sheet->department_name ?? 'N/A';
                                break;
                            }
                        }
                    ?>
                        <tr>
                            <td><?= $index++ ?></td>
                            <td><?= esc($employeeName) ?></td>
                            <td><?= esc($branchName) ?></td>
                            <td><?= esc($deptName) ?></td>
                            <td class="text-end"><?= number_format((float) ($benefit->amount ?? 0), 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="4" class="text-end">Total:</td>
                        <td class="text-end"><?= number_format($total, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No data available</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>