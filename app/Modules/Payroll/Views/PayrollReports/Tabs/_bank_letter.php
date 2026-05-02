<?php
/** @var object|null $company */
/** @var object|null $period */
?>

<div class="invoice-container">
    <style>
        .bank-letter {
            max-width: 820px;
            margin: 0 auto;
            line-height: 1.55;
            font-size: 12pt;
        }
        .bank-letter .meta {
            font-size: 11pt;
        }
        .bank-letter .subject {
            font-weight: 700;
            text-decoration: underline;
            margin: 14pt 0 10pt;
        }
        .bank-letter .to-block div,
        .bank-letter .from-block div {
            margin-bottom: 2pt;
        }
        .bank-letter .signature {
            margin-top: 26pt;
        }
        .bank-letter .signature .name {
            font-weight: 700;
            margin-top: 18pt;
        }
        .bank-letter .signature .title {
            margin-top: 2pt;
        }
    </style>

    <div class="bank-letter">
    <div class="mb-4">
        <div class="d-flex justify-content-between meta">
            <div class="from-block">
          
                <?php if (! empty($company->address ?? '')): ?>
                    <div><?= esc($company->address) ?></div>
                <?php endif; ?>
               
                <?php if (! empty($company->telephone_number ?? '')): ?>
                    <div>Tel: <?= esc($company->telephone_number) ?></div>
                <?php endif; ?>
                <?php if (! empty($company->email ?? '')): ?>
                    <div>Email: <?= esc($company->email) ?></div>
                <?php endif; ?>
            </div>

            <div class="text-end">
                <div><strong>Date:</strong> <?= esc($letterDate ?? '') ?></div>
                <?php if (! empty($reference ?? '')): ?>
                    <div><strong>Ref.:</strong> <?= esc($reference) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="to-block">
            <div><strong>To:</strong> <?= esc($bankName ?? '') ?></div>
            <?php if (! empty($bankBranch ?? '')): ?>
                <div><?= esc($bankBranch) ?></div>
            <?php endif; ?>
        </div>

        <div class="subject">
            Subject: Salary Payment Instruction for <?= esc($periodMonth ?? '') ?>
        </div>

        <div>Dear Sir/Madam,</div>
    </div>

    <p class="text-justify">
        We kindly request your bank to debit our account number <strong><?= esc(! empty($companyAccountNumber ?? '') ? $companyAccountNumber : '____________________') ?></strong>
        for a total amount of <strong><?= esc($amountFormatted ?? '') ?></strong>
        (<strong><?= esc($amountWords ?? '') ?></strong>) being the monthly salary payment for our employees for the month of
        <strong><?= esc($periodMonth ?? '') ?></strong>, and credit the same to the respective employee accounts as per the attached list.
    </p>

    <div class="signature">
        <div>Yours faithfully,</div>

        <?php if (! empty($company->general_manager_name ?? '')): ?>
            <div class="name"><?= esc($company->general_manager_name) ?></div>
            <div class="title">General Manager</div>
        <?php else: ?>
            <div class="name">Authorized Signatory</div>
        <?php endif; ?>

   
    </div>
    </div>
</div>
