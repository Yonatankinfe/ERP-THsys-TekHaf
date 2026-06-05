<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title ?? 'Payroll Report') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Base print typography */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 0.82rem;
            color: #212529;
            background-color: #ffffff;
        }

        .termination-clearance-form {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff;
            color: #000;
            font-family: 'Times New Roman', serif;
        }

        .invoice-container {
            font-family: 'Times New Roman', serif;
            color: #000000;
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

        .company-name {
            font-size: 14pt;
            font-weight: bold;
        }

        .document-title {
            font-size: 14pt;
            font-weight: bold;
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

        .print-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .brand-block {
            background: #f3f7ef;
            border-bottom: 2px solid #2c84e9ff;
            padding: 16px 14px 14px;
        }

        .brand-name {
            font-weight: 800;
            letter-spacing: 0.2px;
            font-size: 1.75rem;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 0.62rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #6c757d;
        }

        .brand-contact {
            font-size: 0.66rem;
            color: #6c757d;
            margin-top: 8px;
        }

        .period-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 6px 10px;
            border: 1px solid #dee2e6;
            border-top: 0;
            background: #ffffff;
            font-size: 0.66rem;
            color: #495057;
        }

        .period-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .period-pill span {
            display: inline-block;
            padding: 4px 8px;
            border: 1px solid #2c84e9ff;
            background: #2c84e9ff;
            color: #ffffff;
            border-radius: 3px;
            line-height: 1;
        }

        .report-bar {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: stretch;
            margin-top: 10px;
        }

        .report-title {
            background: #111;
            color: #fff;
            font-weight: 700;
            text-align: center;
            padding: 5px 5px;
            font-size: 0.98rem;
            
        }

        .period-block {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-width: 260px;
        }

        .period-label {
            grid-column: 1 / -1;
            background: #e9ecef;
            color: #212529;
            font-weight: 700;
            text-align: center;
            padding: 6px 10px;
            font-size: 0.66rem;
            border-left: 1px solid #dee2e6;
            border-right: 1px solid #dee2e6;
            border-top: 1px solid #dee2e6;
        }

        .period-cell {
            background: #2c84e9ff;
            color: #212529;
            font-weight: 800;
            text-align: center;
            padding: 8px 10px;
            font-size: 0.78rem;
            letter-spacing: 0.4px;
            border: 1px solid #2c84e9ff;
        }

        /* Make printed tables clean and readable */
        .table {
            font-family: Georgia, "Times New Roman", Times, serif;
            font-size: 0.66rem;
            line-height: 1.15;
        }

        .table thead th {
            background-color: #f8f9fa !important;
            font-size: 0.60rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .table td,
        .table th {
            padding: 0.18rem 0.35rem;
            vertical-align: middle;
        }

        @media print {
            @page { margin: 12mm; }
            .no-print { display: none !important; }
            button,
            .btn,
            a.btn,
            a[role="button"],
            .dropdown,
            .dropdown-menu {
                display: none !important;
            }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .table-responsive { overflow: visible !important; }
        }
    </style>
</head>
<body>
    <div class="container-fluid py-3 termination-clearance-form print-wrapper">
        <?php
            $addressLine = '';
            if (! empty($company)) {
                $addressParts = array_filter([
                    $company->address ?? '',
                    $company->city ?? '',
                    $company->region ?? '',
                    $company->country ?? '',
                ], static fn($v) => trim((string) $v) !== '');
                $addressLine = implode(', ', $addressParts);
            }

            $phone = ! empty($company->telephone_number) ? trim((string) $company->telephone_number) : '';
            $email = ! empty($company->email) ? trim((string) $company->email) : '';
            $website = ! empty($company->website) ? trim((string) $company->website) : '';
            $contactParts = array_values(array_filter([$addressLine, $email, $phone, $website], static fn($v) => $v !== ''));
            $contactLine = implode(' | ', array_map('esc', $contactParts));

            $periodYear = '';
            $periodLabel = '';
            $periodText = '';
            if (! empty($period)) {
                $start = $period->start_date ?? null;
                if ($start) {
                    $periodYear = date('Y', strtotime($start));
                    $periodLabel = strtoupper(date('F', strtotime($start)));
                } else {
                    $periodLabel = strtoupper((string) ($period->getFormattedPeriodName() ?? ''));
                }

                $formattedName = method_exists($period, 'getFormattedPeriodName')
                    ? (string) $period->getFormattedPeriodName()
                    : (string) ($period->period_name ?? '');
                $dateRange = method_exists($period, 'getDateRange')
                    ? (string) $period->getDateRange()
                    : '';
                $periodText = trim($formattedName . ($dateRange !== '' ? (' - ' . $dateRange) : ''));
            }

            $companyName = trim((string) ($company->company_name ?? ''));
            $companyName = $companyName !== '' ? $companyName : 'Company';
        ?>

        <div class="invoice-container">
            <table class="invoice-table">
                <tr style="height:60.75pt;">
                    <td width="108" class="bg-white border-left border-top border-bottom">
                        <p class="margin-top-0 margin-bottom-0">
                            <b>
                                <img class="company-logo" width="62" height="68" src="data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAAD4AAABECAYAAADZeIbjAAAABmJLR0QA/wD/AP+gvaeTAAAACXBI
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
vjH3+/2kcax5XCWJUNXQ4tfOs9lsJo0pTL7jxqS3zdW/ARQI+i1UDtdNAAAAAElFTkSuQmCC" alt="Logo" />
                            </b>
                        </p>
                    </td>
                    <td width="354" class="bg-gray border-left border-top border-bottom">
                        <p class="margin-top-0 margin-bottom-0">&nbsp;</p>
                        <p class="margin-top-0 margin-bottom-0"><b>Company Name:</b></p>
                        <p class="text-center margin-top-0 margin-bottom-0"><span class="company-name"><?= esc($companyName) ?></span></p>
                    </td>
                    <td width="222" colspan="2" class="bg-white border-left border-top border-right" style="border-bottom:0.49997480314960635pt solid #000000;">
                        <p class="margin-top-0 margin-bottom-0">Report: <?= esc($title ?? 'Payroll Report') ?></p>
                        <?php if ($periodText !== ''): ?>
                            <p class="margin-top-0 margin-bottom-0">Period: <?= esc($periodText) ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr style="height:20.699971653543308pt;">
                    <td width="108" class="bg-white border-all">
                        <p class="text-center margin-top-0 margin-bottom-0">Title:</p>
                    </td>
                    <td width="354" class="bg-white border-all">
                        <p class="text-center margin-top-0 margin-bottom-0 document-title"><?= esc($title ?? 'Payroll Report') ?></p>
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

        <div class="no-print d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.close()">Close</button>
        </div>


        <div class="table-responsive">
            <?= $content ?? '' ?>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                if (<?= isset($autoPrint) && $autoPrint ? 'true' : 'false' ?>) {
                    window.print();
                }
            }, 150);
        });
    </script>
</body>
</html>
