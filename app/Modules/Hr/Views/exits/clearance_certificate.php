<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<div class="container-fluid py-3 termination-clearance-form">
    <div class="d-print-none mb-3 d-flex justify-content-end align-items-center gap-2">
        <a href="<?= $adminLink . 'clearance/list/' . ($exit['hash_id'] ?? $exit['id']) ?>" class="btn btn-outline-secondary">
            <?= lang('Hr.backToClearance') ?>
        </a>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <?= lang('Hr.print') ?>
        </button>
    </div>

    <div class="text-center mb-3">
        <h3 class="mb-1 text-uppercase fw-bold"><?= lang('Hr.clearanceCertificateHeading') ?></h3>
        <p class="small mb-0">
            <?= lang('Hr.clearanceCertificateIntro') ?>
        </p>
    </div>

    <table class="tc-info-table w-100 mb-3">
        <tr>
            <td class="tc-label"><?= lang('Hr.certificateEmployeeLabel') ?></td>
            <td class="tc-line"><?= esc($employeeName) ?></td>
            <td class="tc-label"><?= lang('Hr.certificateDeptDivisionLabel') ?></td>
            <td class="tc-line"><?= esc($employee->department_name ?? '') ?></td>
        </tr>
        <tr>
            <td class="tc-label"><?= lang('Hr.certificateEmployeeIdLabel') ?></td>
            <td class="tc-line"><?= esc($employee->employee_code ?? '') ?></td>
            <td class="tc-label"><?= lang('Hr.certificateJobTitleLabel') ?></td>
            <td class="tc-line"><?= esc($employee->job_title ?? '') ?></td>
        </tr>
        <tr>
            <td class="tc-label"><?= lang('Hr.certificateTerminationDateLabel') ?></td>
            <td class="tc-line"><?= esc($exit['last_working_date'] ?? '') ?></td>
            <td class="tc-label"><?= lang('Hr.certificatePersonalTelephoneLabel') ?></td>
            <td class="tc-line">&nbsp;</td>
        </tr>
        <tr>
            <td class="tc-label"><?= lang('Hr.certificateLastDateWorkedLabel') ?></td>
            <td class="tc-line"><?= esc($exit['last_working_date'] ?? '') ?></td>
            <td class="tc-label"><?= lang('Hr.certificatePersonalEmailLabel') ?></td>
            <td class="tc-line">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4" class="tc-note small">
                <?= lang('Hr.certificateDocumentationNote') ?>
            </td>
        </tr>
    </table>

    <table class="tc-clearance-table w-100 mb-3">
        <thead>
            <tr>
                <th><?= lang('Hr.certificateDepartmentColumn') ?></th>
                <th><?= lang('Hr.certificateItemColumn') ?></th>
                <th><?= lang('Hr.certificateClearedByColumn') ?></th>
                <th><?= lang('Hr.certificateDateColumn') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clearances)): ?>
                <tr>
                    <td colspan="4" class="text-center">
                        <?= lang('Hr.noClearanceItems') ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($clearances as $item): ?>
                    <tr>
                        <td><?= esc(strtoupper($item['item_type'] ?? '')) ?></td>
                        <td><?= esc($item['label'] ?? '') ?></td>
                        <td><?= esc($item['completed_by_name'] ?? '') ?></td>
                        <td><?= esc($item['completed_at'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="tc-cert mt-3">
        <p class="small mb-3">
            <?= lang('Hr.clearanceCertificateEmployeeDeclaration') ?>
        </p>
    </div>

    <table class="tc-sign-table w-100 mt-2 mb-1">
        <tr>
            <td class="tc-label"><?= lang('Hr.certificateEmployeeSignatureLabel') ?></td>
            <td class="tc-line">&nbsp;</td>
            <td class="tc-label"><?= lang('Hr.certificateDateLabel') ?></td>
            <td class="tc-line">&nbsp;</td>
        </tr>
    </table>

    <p class="small mb-2">
        <?= lang('Hr.clearanceCertificateReturnNote') ?>
    </p>

    <table class="tc-sign-table w-100 mt-1">
        <tr>
            <td class="tc-label"><?= lang('Hr.certificateDirectorLabel') ?></td>
            <td class="tc-line">&nbsp;</td>
            <td class="tc-label"><?= lang('Hr.certificateDateLabel') ?></td>
            <td class="tc-line">&nbsp;</td>
        </tr>
    </table>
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

.tc-info-table .tc-note {
    padding-top: 4px;
    font-style: italic;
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

@media print {
    /* Hide everything by default */
    body * {
        visibility: hidden;
    }

    /* Show only the termination clearance form */
    .termination-clearance-form,
    .termination-clearance-form * {
        visibility: visible;
    }

    /* Remove app chrome and position form at top */
    .d-print-none {
        display: none !important;
    }

    .termination-clearance-form {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0.5in 0.75in;
        background-color: #fff !important;
    }
}
</style>

<?php $this->endSection() ?>
