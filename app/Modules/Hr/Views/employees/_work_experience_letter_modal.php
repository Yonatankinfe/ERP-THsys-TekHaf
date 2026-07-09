<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-print-none">
                <h5 class="modal-title">Work Experience Letter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid py-3 termination-clearance-form work-experience-letter">
                    <!-- REMOVED duplicate buttons - only keeping footer buttons -->

                    <table class="doc-header-table w-100 mb-3">
                        <tr>
                            <td class="doc-header-logo" rowspan="2">
                                <?php if (($companyLogoUrl ?? '') !== ''): ?>
                                    <img src="<?= esc($companyLogoUrl) ?>" alt="<?= esc($companyName ?? '') ?>" class="doc-header-logo-img">
                                <?php else: ?>
                                    <img
                                        class="doc-header-logo-img"
                                        width="62"
                                        height="68"
                                        alt="<?= esc($companyName ?? '') ?>"
                                        src="data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAAD4AAABECAYAAADZeIbjAAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAACu0lEQVR4nO2bSa7iMBCGP2dEYst9mgtwhNebFkfgNn0MDoC4DntEiBTeogntBxkcx6PglxBK5KG+VMWplEHcbjfeUdn9+w/wy6chDvUbQNw9/pd/8FFKCMGEyBUAiT1z3EgIodUvanBdaIgYfA40RAo+FxoiBDcBDZGBm4KGyMBN6gP+bgoa3OQ9/axgwW1CQ6DgtqEhQHAX0BAYuCtoCAjcJTQEAu4aGgIA9wENnsF9QYNHcJ/Q4AlcFdpmBdg5eAjQ4Bg8FGhwCB4SNDgCDw0aHIAnyfgUq9XKKTT830KyIlVPn04nY2OpyprHdcO7K0JsPPOtgKsYmuf5C3RXP1uJjnFwVUOv1+to v2hKT7rh7RoaDILrQhdFoT3WHBlZ1U16OpoERtc7Ub+d+TZ+jrTB0zQ1aYdzaYGnaUrTNKZtGZTp e3/y4uYjvG0seJM87uM3cbbm9F5lHVI0pSdThpZlGU/pyZShQggul4uRsYY0G7woCi/3/lzNBq+q yoQdzjULPEZPt9ICjzW8ZWmBxxresiYnMLY97SqSJqWsKqViVcN1AE1elKAzN5v6gL+bPuDvpgzU VsumaUjTdLRtW6ho28mFC7mv/M+h5+JG33lVDdnYjpkAbLdbkiQZ/QBKbeR28oTtucfk9+Ou/bOx R+fQRVGxLwPY7XZ8fX09Tq7XawAOh0PvRMfjUbnuJmd6Jp7FqpEg2/8yRtcf7p7DtWvSKSHf16c9 3zTND5ihOc7nM8vl8nGsYaOAGTspfVd9aLekrmvyPH/po5IRtpKhxzS0U+N0Ve/aJ5siGaS9gLoL oLbHp9yrcrh3qS/U+1TXNVmWPdpVVUVZlpNstO5xlY1CFcn9suynvxaLxeTxtMGFEJ0fWTK0qTer vjH3+/2kcax5XCWJUNXQ4tfOs9lsJo0pTL7jxqS3zdW/ARQI+i1UDtdNAAAAAElFTkSuQmCC" />
                                <?php endif; ?>
                            </td>
                            <td class="doc-header-company">
                                <div class="doc-header-company-label">Company Name:</div>
                                <div class="doc-header-company-name"><?= esc($companyName ?? '') ?></div>
                            </td>
                            <td class="doc-header-employee">
                                <div class="doc-header-employee-label">Employee ID:</div>
                                <div class="doc-header-employee-value"><?= esc($employee->employee_code ?? '') ?></div>
                            </td>
                        </tr>
                        <tr>
                            <td class="doc-header-title">
                                <div class="doc-header-title-label">Title:</div>
                                <div class="doc-header-title-value">Work Experience Letter</div>
                            </td>
                            <td class="doc-header-meta">
                                <div class="doc-header-meta-row">
                                    <div class="doc-header-meta-cell">Revision No.00</div>
                                    <div class="doc-header-meta-cell">Page 1 of 1</div>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <div class="text-center mb-3">
                        <h3 class="mb-1 text-uppercase fw-bold">Work Experience Letter</h3>
                        <p class="small mb-0">To whom it may concern</p>
                    </div>

                    <table class="tc-info-table w-100 mb-3">
                        <tr>
                            <td class="tc-label">Employee</td>
                            <td class="tc-line"><?= esc($employeeName) ?></td>
                            <td class="tc-label">Date</td>
                            <td class="tc-line"><?= esc($letterDate) ?></td>
                        </tr>
                        <tr>
                            <td class="tc-label">Address</td>
                            <td class="tc-line" colspan="3"><?= esc($employeeAddress ?? '') ?></td>
                        </tr>
                        <tr>
                            <td class="tc-label">Contact</td>
                            <td class="tc-line"><?= esc($employeePhone ?? '') ?></td>
                            <td class="tc-label">E-mail</td>
                            <td class="tc-line"><?= esc($employeeEmail ?? '') ?></td>
                        </tr>
                    </table>

                    <div class="tc-cert mt-3">
                        <p class="small mb-3" style="text-align:justify;">
                            I hereby certify that <strong><?= esc($employeeName) ?></strong> was employed with
                            <strong><?= esc($companyName) ?></strong> during the period from
                            <strong><?= esc($overallStartText) ?></strong> to <strong><?= esc($overallEndText) ?></strong>.
                        </p>

                        <?php
                            /** @var array $workExpPositionHistory */
                            $workExpPositionHistory = $workExpPositionHistory ?? ($positionHistory ?? []);
                        ?>

                        <?php if (! empty($workExpPositionHistory)): ?>
                            <p class="small mb-2" style="text-align:justify;">
                                During this time, <?= esc($employeeFirstName) ?> held the following positions:
                            </p>

                            <table class="tc-clearance-table w-100 mb-3">
                                <thead>
                                    <tr>
                                        <th>Position</th>
                                        <th>From</th>
                                        <th>To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($workExpPositionHistory as $assignment): ?>
                                        <tr>
                                            <td>
                                                <?php
                                                    $positionDisplay = esc($assignment->position_title ?? 'N/A');
                                                    if (! empty($assignment->department_name)) {
                                                        $positionDisplay .= ', ' . esc($assignment->department_name);
                                                    }
                                                    echo $positionDisplay;
                                                ?>
                                            </td>
                                            <td><?= ! empty($assignment->start_date) ? esc(date('M Y', strtotime($assignment->start_date))) : 'Unknown' ?></td>
                                            <td>
                                                <?php
                                                    $endDateRaw = $assignment->end_date ?? null;
                                                    if (empty($endDateRaw) && (($employee->employment_status ?? null) === 'terminated') && ! empty($employee->terminated_date)) {
                                                        $endDateText = date('M Y', strtotime($employee->terminated_date));
                                                    } elseif (! empty($endDateRaw)) {
                                                        $endDateText = date('M Y', strtotime($endDateRaw));
                                                    } else {
                                                        $endDateText = 'Present';
                                                    }
                                                ?>
                                                <?= esc($endDateText) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                        <p class="small mb-3" style="text-align:justify;">
                            <?= esc($employeeFirstName) ?> has demonstrated sincere efforts, professionalism, and strong interpersonal
                            skills throughout <?= esc($employeePronounPossessive) ?> tenure with our organization. <?= esc($employeePronounSubject) ?>
                            has been a diligent and trustworthy employee, and <?= esc($employeePronounPossessive) ?> contributions have
                            been highly appreciated by management and colleagues alike.
                        </p>

                        <p class="small mb-4" style="text-align:justify;">
                            We wish <?= esc($employeeFirstName) ?> every success in <?= esc($employeePronounPossessive) ?> future endeavors.
                        </p>
                    </div>

                    <table class="tc-sign-table w-100 mt-2 mb-1">
                        <tr>
                            <td class="tc-label">Regards</td>
                            <td class="tc-line">&nbsp;</td>
                            <td class="tc-label">Signature</td>
                            <td class="tc-line">&nbsp;</td>
                        </tr>
                    </table>

                    <div class="small">
                        <strong><?= esc($signatoryName) ?></strong><br>
                        <?= esc($signatoryTitle) ?><br>
                        <?= esc($companyName) ?>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-print-none">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-outline-primary rounded-pill" onclick="window.print()">
                    Print
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.termination-clearance-form {
    max-width: 900px;
    margin: 0 auto;
    background-color: #fff;
    color: #000;
    font-size: 12px;
}

.termination-clearance-form h3 {
    letter-spacing: 0.08em;
}

.tc-info-table {
    border-collapse: collapse;
}

.tc-info-table .tc-label {
    width: 18%;
    font-weight: 600;
    padding: 4px 4px 2px 0;
    white-space: nowrap;
}

.tc-info-table .tc-line {
    border-bottom: 1px solid #000;
    padding: 0 4px 2px 4px;
}

.tc-clearance-table {
    border-collapse: collapse;
}

.tc-clearance-table th,
.tc-clearance-table td {
    border: 1px solid #000;
    padding: 4px 6px;
    font-size: 11px;
    vertical-align: top;
}

.tc-clearance-table thead th {
    background-color: #e0e0e0;
    text-transform: uppercase;
    text-align: left;
}

.tc-sign-table {
    border-collapse: collapse;
}

.tc-sign-table .tc-label {
    width: 18%;
    font-weight: 600;
    padding: 4px 4px 2px 0;
}

.tc-sign-table .tc-line {
    border-bottom: 1px solid #000;
    padding: 0 4px 2px 4px;
}

.tc-letterhead {
    text-align: left;
}

.tc-letterhead .tc-company-name {
    font-size: 14px;
    letter-spacing: 0.08em;
}

.tc-letterhead .tc-logo {
    height: 48px;
    width: auto;
    display: block;
}

.tc-letterhead .tc-hr {
    border: 0;
    border-top: 1px solid #000;
    margin: 8px 0 0;
    opacity: 1;
}

.doc-header-table {
    border-collapse: collapse;
}

.doc-header-table td {
    border: 2px solid #000;
    padding: 6px 8px;
    vertical-align: top;
}

.doc-header-logo {
    width: 120px;
    text-align: center;
    vertical-align: middle;
}

.doc-header-logo-img {
    max-height: 64px;
    max-width: 100%;
    height: auto;
    width: auto;
    display: inline-block;
}

.doc-header-company {
    background-color: #d9d9d9;
}

.doc-header-company-label,
.doc-header-employee-label,
.doc-header-title-label {
    font-weight: 600;
    font-size: 12px;
}

.doc-header-company-name {
    text-align: center;
    font-weight: 700;
    font-size: 16px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.doc-header-employee {
    width: 200px;
}

.doc-header-employee-value {
    font-weight: 700;
    font-size: 13px;
}

.doc-header-title-value {
    text-align: center;
    font-weight: 700;
    font-size: 16px;
}

.doc-header-meta {
    padding: 0;
}

.doc-header-meta-row {
    display: flex;
    height: 100%;
}

.doc-header-meta-cell {
    flex: 1;
    border-left: 2px solid #000;
    padding: 6px 8px;
    font-weight: 600;
    font-size: 12px;
}

.doc-header-meta-cell:first-child {
    border-left: 0;
}

@media print {
    /* Hide everything except our form */
    body * {
        visibility: hidden;
    }
    
    .termination-clearance-form,
    .termination-clearance-form * {
        visibility: visible;
    }
    
    .d-print-none {
        display: none !important;
    }
    
    /* Reset modal and form for full page print */
    #modal {
        position: fixed !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        display: block !important;
        overflow: visible !important;
        z-index: 9999 !important;
    }
    
    .modal-dialog,
    .modal-content,
    .modal-body {
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        border: none !important;
        box-shadow: none !important;
    }
    
    .modal-content {
        border-radius: 0 !important;
    }
    
    .termination-clearance-form {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        min-height: 100vh !important;
        margin: 0 !important;
        padding: 0.5in 0.75in !important;
        background-color: #fff !important;
        box-sizing: border-box !important;
    }
    
    .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    
    /* Ensure tables and content fill width */
    .doc-header-table,
    .tc-info-table,
    .tc-clearance-table,
    .tc-sign-table {
        width: 100% !important;
        max-width: 100% !important;
    }
    
    /* Ensure logo is visible */
    .doc-header-logo-img {
        display: inline-block !important;
        visibility: visible !important;
        max-height: 64px !important;
        width: auto !important;
    }
    
    /* Hide modal backdrop */
    #modal-backdrop {
        display: none !important;
    }
}
</style>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>