<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= setting('Site.siteName') ?? 'THSys' ?> - <?= lang('Purchasing.purchaseRequisition') ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            padding: 15px;
            background-color: #f5f7f9;
            color: #333;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .container {
            max-width: 950px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border: 1px solid #dde1e6;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 12px;
            /*border-bottom: 1px solid #2c5aa0;*/
        }
        
        .logo-section {
            flex: 1;
        }
        
        .company-info {
            flex: 1;
            text-align: center;
        }
                
        .po-info {
            flex: 1;
            text-align: right;
        }

        .logo {
            max-width: 70px;
            height: auto;
        }
        
        h1 {
            font-size: 20px;
            color: #2c5aa0;
            margin-bottom: 8px;
        }
        
        h2 {
            font-size: 16px;
            color: #2c5aa0;
            margin-bottom: 10px;
            padding-bottom: 3px;
            /*border-bottom: 1px solid #eaeef2;*/
        }
        
        .address-block {
            line-height: 1.4;
            margin-bottom: 4px;
            font-size: 13px;
        }
        
        .contact-info {
            margin-top: 4px;
            font-size: 12px;
        }
        
        .two-columns {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .column {
            flex: 1;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            margin-bottom: 6px;
        }
        
        .detail-label {
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
            color: #555;
            font-size: 12px;
        }
        
        .detail-value {
            padding: 6px 8px;
            border: 0px solid #e1e5ea;
            background-color: #f9fafb;
            min-height: 32px;
            display: flex;
            align-items: center;
            font-size: 13px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 13px;
        }
        
        th {
            background-color: #2c5aa0;
            color: white;
            padding: 8px;
            text-align: left;
            border: 1px solid #1e3d6d;
            font-weight: 600;
        }
        
        td {
            padding: 8px;
            border: 1px solid #e1e5ea;
        }
        
        tr:nth-child(even) {
            /*background-color: #f9fafb;*/
            background-color: #ffffff;
        }
        
        tfoot td {
            font-weight: bold;
            /*background-color: #eaeef2;*/
            background-color: #ffffff;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #fff;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .signature-area {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            padding-top: 40px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        
         /* Print-specific styles */
        @media print {
            body {
                background: none;
                padding: 5px;
                margin: 0;
                font-size: 12px;
            }
            
            .container {
                box-shadow: none;
                border: none;
                padding: 0;
                margin: 0;
                width: 100%;
            }
            
            .no-print {
                display: none;
            }
            
            /* Ensure table borders print correctly */
            table {
                border: 1px solid #000 !important;
            }
            
            th, td {
                border: 1px solid #000 !important;
                padding: 4px;
            }
            
            /* Avoid page breaks inside tables */
            table {
                page-break-inside: avoid;
            }
            
            /* Ensure header appears on each printed page */
            thead {
                display: table-header-group;
            }
            
            /* Adjust spacing for print */
            .header {
                margin-bottom: 10px;
                padding-bottom: 8px;
            }
            
            h1 {
                font-size: 16px;
            }
            
            h2 {
                font-size: 14px;
            }
        }
        
        .print-btn {
            text-align: center;
            margin-top: 15px;
        }
        
        button {
            padding: 8px 16px;
            background-color: #2c5aa0;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        
        button:hover {
            background-color: #1e3d6d;
        }
        
        .compact-table {
            font-size: 12px;
        }
        
        .compact-table th,
        .compact-table td {
            padding: 6px;
        }
        
        .text-small {
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="logo-section">
                <img class="logo" src="<?= base_url('assets/images/logo.jpg') ?>" alt="Company Logo">
            </div>

            <div class="company-info">
                <h1><?= $company->company_name ?? '' ?></h1>                
                <div class="contact-info">
                   <?= $company->address ?? '' ?><br>
                    Voice: <?= $company->telephone_number ?? '' ?><br>
                    Email: <?= $company->email ?? '' ?>
                </div>
            </div>
            
            <div class="po-info">
                <h1 style="text-transform: uppercase;"><?= lang('Purchasing.purchaseRequisition') ?></h1>
                <div class="detail-item">
                    <span class="detail-label"><?= lang('Purchasing.labelReference') ?><?= lang('Purchasing.colon') ?> <?= $record->reference_number ?></span>
                    
                </div>
                <div class="detail-item">
                    <span class="detail-label">Date Issued <?= lang('Purchasing.labelReference') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($record->request_date)) ?></span>                    
                </div>
            </div>
        </div>
        
        <!-- Two Column Layout -->
        <div class="two-columns">
            <div class="column">
                <h2><?= mb_strtoupper(lang('Purchasing.labelRequestedBy')) ?></h2>
                <div class="address-block">
                    <?= $company->company_name ?? '' ?><br>
                    Tel: <?= $company->telephone_number ?? '' ?><br>
                    Email: <?= $company->email ?? '' ?><br>
                    Address: <?= $company->address ?? '' ?>
                    
                </div>
            </div>
            
            <div class="column">
                <h2>TO:</h2>
                <div class="address-block">
                    ________________________________________________________            
                </div>
            </div>
        </div>
        

        
        <!-- Items Table -->
        <h2><?= mb_strtoupper(lang('Purchasing.items')) ?></h2>
        <table class="compact-table">
            <thead>
                <tr>
                    <th width="4%">#</th>
                    <th width="15%"><?= lang('Purchasing.labelCode') ?></th>
                    <th width="40%"><?= lang('Purchasing.labelDescription') ?></th>
                    <th width="8%"><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></th>
                    <th width="8%"><?= lang('Purchasing.labelQuantity') ?></th>
                    <th width="10%"><?= lang('Purchasing.labelUnitPrice') ?></th>
                    <th width="18%"><?= lang('Purchasing.labelAmount') ?> (ETB)</th>
                </tr>
            </thead>
            <tbody>

                <?php if (isset($items) && count($items)) : ?>
                <?php $serialNumber = 1; ?>
                <?php foreach ($items as $pr_item) : ?>
                 
                <?php
                  $itemCode = esc(mb_strtoupper($pr_item->code));
                  $itemDescription = esc(mb_strtoupper($pr_item->description));
                  $unitOfMeasure = esc(mb_strtoupper($pr_item->unit_of_measure));
                  $quantity = esc(number_format($pr_item->quantity, 0));
                  $unitPrice = NULL;
                  $lineTotal = $pr_item->quantity * 0;
                  $lineTotal = formatDecimal($lineTotal);
                ?>

                <tr>    
                    <td><?= $serialNumber ?></td>                
                    <td><?= $itemCode ?></td>
                    <td><?= $itemDescription ?></td>
                    <td><?= $unitOfMeasure ?></td>
                    <td><?= $quantity ?></td>
                    <td> </td>
                    <td> </td>
                </tr>

                <?php $serialNumber++; ?>
                <?php endforeach; ?>
                <?php endif; ?>
                            

            </tbody>

          <tfoot>
            <tr>
              <td colspan="6" style="text-align: right;"><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></td>
              <td> </td>
            </tr>
            <tr>
              <td colspan="6" style="text-align: right;"><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></td>
              <td> </td>
            </tr>
            <tr>
              <td colspan="6" style="text-align: right;"><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></td>
              <td> </td>
            </tr>
          </tfoot>



        </table>
        
        <!-- Ship To Section -->
        <h2>SHIP TO:</h2>
        <div class="address-block">
            <?= $company->company_name ?? '' ?><br>
            <?= $company->address ?? '' ?><br>
            <?= $company->region ?? '' ?> <?= $company->country ?? '' ?>
        </div>

        <br>
        <br>
        
        <!-- Signature Area -->
        <div class="signature-area">
            <div class="signature-box">
                <?= lang('Purchasing.labelIssuedBy') ?><?= lang('Purchasing.colon') ?> <?= $record->requestor_first_name ?> <?= $record->requestor_last_name ?>
            </div>
            <div class="signature-box">
                <?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> 
                    <?php if($record->approval_status === 'approved'): ?> 
                        <?= $record->approver_first_name ?> <?= $record->approver_last_name ?>
                    <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer text-small">
            <p><?= $company->company_name ?? '' ?> | <?= $company->address ?? '' ?></p>
            <p><?= $company->telephone_number ?? '' ?> | <?= $company->email ?? '' ?> | <?= $company->website ?? '' ?></p>
        </div>
    </div>
    
    <!-- Print Button -->
    <div class="print-btn no-print">
        <button onclick="window.print()"><?= lang('Purchasing.print') ?></button>
    </div>
</body>
</html>