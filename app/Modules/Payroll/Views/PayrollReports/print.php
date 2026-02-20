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
        ?>

        <div class="d-flex align-items-start justify-content-between gap-3">
            <div class="flex-grow-1">
                <div class="brand-block text-center">
                    <div class="brand-name">
                        <?= esc($company->company_name ?? 'COMPANY') ?>
                    </div>
                    <div class="brand-subtitle">SERVICES &amp; CONSULTING</div>
                    <?php if ($contactLine !== ''): ?>
                        <div class="brand-contact">
                            <?= $contactLine ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($periodText !== '' || $periodYear !== '' || $periodLabel !== ''): ?>
                    <div class="period-line">
                        <div>
                            <strong>Period:</strong>
                            <?= esc($periodText !== '' ? $periodText : '-') ?>
                        </div>
                      
                    </div>
                <?php endif; ?>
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
