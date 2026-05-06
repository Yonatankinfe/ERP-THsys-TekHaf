<?php
/** @var array $letters */
?>

<style>
    @media print {
        .page-break {
            page-break-after: always;
        }
    }
</style>

<?php foreach (($letters ?? []) as $index => $letter): ?>
    <div class="invoice-container">
        <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_bank_letter', [
            'company' => $company ?? null,
            'period' => $period ?? null,
            'periodMonth' => $periodMonth ?? '',
            'bankName' => $letter['bankName'] ?? '',
            'bankBranch' => $letter['bankBranch'] ?? '',
            'companyAccountNumber' => $letter['companyAccountNumber'] ?? '',
            'amount' => $letter['amount'] ?? 0,
            'amountFormatted' => $letter['amountFormatted'] ?? '',
            'amountWords' => $letter['amountWords'] ?? '',
            'letterDate' => $letterDate ?? '',
        ]) ?>
    </div>

    <?php if ($index < count(($letters ?? [])) - 1): ?>
        <div class="page-break"></div>
    <?php endif; ?>
<?php endforeach; ?>
