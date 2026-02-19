<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Payroll Reconciliation</h5>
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
                    <th class="text-end">Gross Pay</th>
                    <th class="text-end">Total Deductions</th>
                    <th class="text-end">Net Pay</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sheets)): ?>
                    <?php 
                    $totalGross = 0;
                    $totalDeductions = 0;
                    $totalNet = 0;
                    foreach ($sheets as $index => $sheet): 
                        $totalGross += $sheet->gross_pay;
                        $totalDeductions += $sheet->total_deductions;
                        $totalNet += $sheet->net_pay;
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
                                ?>
                                <?= esc($employeeName) ?>
                            </td>
                            <td><?= esc($sheet->branch_name ?? 'N/A') ?></td>
                            <td class="text-end"><?= number_format($sheet->gross_pay, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->total_deductions, 2) ?></td>
                            <td class="text-end"><?= number_format($sheet->net_pay, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="3" class="text-end">Total:</td>
                        <td class="text-end"><?= number_format($totalGross, 2) ?></td>
                        <td class="text-end"><?= number_format($totalDeductions, 2) ?></td>
                        <td class="text-end"><?= number_format($totalNet, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No data available</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>