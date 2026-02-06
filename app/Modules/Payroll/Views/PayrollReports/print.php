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
            font-family: "Times New Roman", serif;
            font-size: 0.9rem;
            color: #212529;
            background-color: #ffffff;
        }

        .print-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .company-name {
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .print-header-table th,
        .print-header-table td {
            padding: 0.35rem 0.6rem;
            vertical-align: middle;
        }

        .print-header-table th {
            white-space: nowrap;
        }

        /* Make printed tables clean and readable */
        .table thead th {
            background-color: #f8f9fa !important;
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
    <div class="container-fluid py-3 print-wrapper">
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
        ?>

        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div class="flex-grow-1">
                <table class="table table-sm table-bordered mb-0 print-header-table">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 20%;">Company</th>
                            <td style="width: 30%;">
                                <?php if (! empty($company)): ?>
                                    <div class="company-name mb-0"><?= esc($company->company_name ?? '') ?></div>
                                <?php endif; ?>
                            </td>
                            <th class="bg-light" style="width: 20%;">Report</th>
                            <td style="width: 30%;">
                                <?= esc($title ?? 'Payroll Report') ?>
                            </td>
                        </tr>
                        <?php if (! empty($period)): ?>
                        <tr>
                            <th class="bg-light">Period</th>
                            <td colspan="3">
                                <?= esc($period->getFormattedPeriodName()) ?> - <?= esc($period->getDateRange()) ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($addressLine !== '' || ! empty($company->telephone_number) || ! empty($company->email) || ! empty($company->website)): ?>
                        <tr>
                            <th class="bg-light">Contact</th>
                            <td colspan="3" class="small">
                                <?php if ($addressLine !== ''): ?>
                                    <div><?= esc($addressLine) ?></div>
                                <?php endif; ?>
                                <div>
                                    <?php if (! empty($company->telephone_number)): ?>
                                        <span><?= esc($company->telephone_number) ?></span>
                                    <?php endif; ?>
                                    <?php if (! empty($company->email)): ?>
                                        <span class="ms-2"><?= esc($company->email) ?></span>
                                    <?php endif; ?>
                                    <?php if (! empty($company->website)): ?>
                                        <span class="ms-2"><?= esc($company->website) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th class="bg-light">Printed at</th>
                            <td colspan="3" class="small">
                                <?= date('d/m/Y H:i') ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="no-print ms-3">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.close()">Close</button>
            </div>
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
