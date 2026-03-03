<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header d-print-none border-0">
                <h5 class="modal-title"><?= lang('Hr.clearanceCertificateTitle') ?></h5>
                <div class="ms-auto d-flex flex-nowrap align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        <?= lang('Hr.print') ?>
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
            </div>
            <div class="modal-body">
                <?php

                use App\Modules\Company\Models\CompanyModel;

                $company = (new CompanyModel())->first();

                $companyName = '';
                if ($company) {
                    $companyName = is_array($company)
                        ? (string) ($company['company_name'] ?? '')
                        : (string) ($company->company_name ?? '');
                }

                $companyName = trim($companyName) !== '' ? $companyName : 'Company';

                $logoPath = FCPATH . 'assets/img/Africa-Insurance-Company-AIC-Logo.jpg';
                $logoUrl  = base_url('assets/img/Africa-Insurance-Company-AIC-Logo.jpg');
                ?>
                <div class="container-fluid py-3 termination-clearance-form">
                    <div class="invoice-container">
                        <table class="invoice-table">
                            <tr style="height:60.75pt;">
                                <td width="108" class="bg-white border-left border-top border-bottom">
                                    <p class="margin-top-0 margin-bottom-0">
                                        <b><img class="company-logo" width="62" height="68" src="data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAAD4AAABECAYAAADZeIbjAAAABmJLR0QA/wD/AP+gvaeTAAAACXBI
WXMAAA7EAAAOxAGVKw4bAAACu0lEQVR4nO2bSa7iMBCGP2dEYst9mgtwhNebFkfgNn0MDoC4DntE
iBTeogntBxkcx6PglxBK5KG+VMWplEHcbjfeUdn9+w/wy6chDvUbQNw9/pd/8FFKCMGEyBUAiT1z
3EgIodUvanBdaIgYfA40RAo+FxoiBDcBDZGBm4KGyMBN6gP+bgoa3OQ9/axgwW1CQ6DgtqEhQHAX
0BAYuCtoCAjcJTQEAu4aGgIA9wENnsF9QYNHcJ/Q4AlcFdpmBdg5eAjQ4Bg8FGhwCB4SNDgCDw0a
HIAnyfgUq9XKKTT830KyIlVPn04nY2OpyprHdcO7K0JsPPOtgKsYmuf5C3RXP1uJjnFwVUOv1+to
v2hKT7rh7RoaDILrQhdFoT3WHBlZ1U16OpoERtc7Ub+d+TZ+jrTB0zQ1aYdzaYGnaUrTNKZtGZTp
e3/y4uYjvG0seJM87uM3cbbm9F5lHVI0pSdThpZlGU/pyZShQggul4uRsYY0G7woCi/3/lzNBq+q
yoQdzjULPEZPt9ICjzW8ZWmBxxresiYnMLY97SqSJqWsKqViVcN1AE1elKAzN5v6gL+bPuDvpgzU
VsumaUjTdLRtW6ho28mFC7mv/M+h5+JG33lVDdnYjpkAbLdbkiQZ/QBKbeR28oTtucfk9+Ou/bOx
R+fQRVGxLwPY7XZ8fX09Tq7XawAOh0PvRMfjUbnuJmd6Jp7FqpEg2/8yRtcf7p7DtWvSKSHf16c9
3zTND5ihOc7nM8vl8nGsYaOAGTspfVd9aLekrmvyPH/po5IRtpKhxzS0U+N0Ve/aJ5siGaS9gLoL
oLbHp9yrcrh3qS/U+1TXNVmWPdpVVUVZlpNstO5xlY1CFcn9suynvxaLxeTxtMGFEJ0fWTK0qTer
vjH3+/2kcax5XCWJUNXQ4tfOs9lsJo0pTL7jxqS3zdW/ARQI+i1UDtdNAAAAAElFTkSuQmCC"/></b>
                                    </p>
                                </td>
                                <td width="354" class="bg-gray border-left border-top border-bottom">
                                    <p class="margin-top-0 margin-bottom-0">&nbsp;</p>
                                    <p class="margin-top-0 margin-bottom-0"><b>Company Name:</b></p>
                                    <p class="text-center margin-top-0 margin-bottom-0"><span class="company-name"><?= esc($companyName) ?></span></p>
                                </td>
                                <td width="222" colspan="2" class="bg-white border-left border-top border-right" style="border-bottom:0.49997480314960635pt solid #000000;">
                                    <p class="margin-top-0 margin-bottom-0">Employee ID: <?= esc($employee->employee_code ?? '') ?></p>
                                </td>
                            </tr>
                            <tr style="height:20.699971653543308pt;">
                                <td width="108" class="bg-white border-all">
                                    <p class="text-center margin-top-0 margin-bottom-0">Title:</p>
                                </td>
                                <td width="354" class="bg-white border-all">
                                    <p class="text-center margin-top-0 margin-bottom-0 document-title"><?= lang('Hr.clearanceCertificateHeading') ?></p>
                                </td>
                                <td width="114" class="bg-white border-all">
                                    <p class="text-center margin-top-0 margin-bottom-0">Revision No.00&nbsp;</p>
                                </td>
                                <td width="108" class="bg-white border-all">
                                    <p class="text-center margin-top-0 margin-bottom-0">Page 1 of 1</p>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <p class="text-right margin-top-3 margin-bottom-0">
                        <span>Printed at: <?= date('d/m/Y H:i') ?></span>
                    </p>

                    <p class="text-justify margin-top-10 margin-bottom-0">
                        <span>Employee: <?= esc($employeeName) ?></span>
                    </p>

                    <p class="text-justify margin-top-0 margin-bottom-0">
                        <span><?= lang('Hr.clearanceCertificateIntro') ?></span>
                    </p>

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
            </div>
        </div>
    </div>
</div>

<style>
.termination-clearance-form {
    max-width: 800px;
    margin: 0 auto;
    background-color: #fff;
    color: #000;
    font-size: 11pt;
    font-family: 'Times New Roman', serif;
}

.termination-clearance-form h3 {
    letter-spacing: 0.08em;
}

.tc-info-table {
    border-collapse: collapse;
}

.invoice-container {
    font-family: 'Times New Roman', serif;
    color: #000000;
    max-width: 800px;
    margin: 0 auto 12pt auto;
}

.invoice-table {
    border-collapse: collapse;
    width: 100%;
    mso-padding-alt: 0pt 5.4pt 0pt 5.4pt;
}

.invoice-table td {
    padding: 0pt 5.3858267716535435pt;
}

.bg-white {
    background-color: #ffffff;
}

.bg-gray {
    background-color: #cccccc;
}

.company-logo {
    max-width: 100%;
}

.border-all {
    border: 2.25pt solid #000000;
}

.border-left {
    border-left: 2.25pt solid #000000;
}

.border-right {
    border-right: 2.25pt solid #000000;
}

.border-top {
    border-top: 2.25pt solid #000000;
}

.border-bottom {
    border-bottom: 2.25pt solid #000000;
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right;
}

.text-justify {
    text-align: justify;
}

.margin-top-0 {
    margin-top: 0pt;
}

.margin-bottom-0 {
    margin-bottom: 0pt;
}

.margin-top-3 {
    margin-top: 3pt;
}

.margin-top-10 {
    margin-top: 10pt;
}

.company-name {
    font-size: 14pt;
    font-weight: bold;
}

.document-title {
    font-size: 14pt;
    font-weight: bold;
    text-align: center;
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
    html, body {
        margin: 0;
        padding: 0;
    }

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

    /* Use full page width for the printed certificate, independent of the modal width */
    .termination-clearance-form {
        position: fixed;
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

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
