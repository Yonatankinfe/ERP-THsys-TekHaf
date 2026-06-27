<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= setting('Site.siteName') ?? 'THSys' ?> - የሽያጭ ዕቃዎች በር መውጫ ፈቃድ</title>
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
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border: 1px solid #dde1e6;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 12px;
        }
        
        .logo-section {
            flex: 1;
        }
        
        .company-info {
            flex: 2;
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
        
        .sub-title {
            font-size: 22px;
            color: #2c5aa0;
            margin-top: 5px;
            font-weight: bold;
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

        /* Ref No and Date Row */
        .ref-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px 15px;
            background-color: #f9fafb;
            border: 1px solid #e1e5ea;
            border-radius: 4px;
        }
        
        .ref-item {
            font-size: 14px;
        }
        
        .ref-item strong {
            color: #2c5aa0;
        }
        
        /* Details Grid - 3 columns matching the Word template */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9fafb;
            border: 1px solid #e1e5ea;
            border-radius: 4px;
        }
        
        .detail-item {
            margin-bottom: 0;
        }
        
        .detail-label {
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
            color: #555;
            font-size: 13px;
        }
        
        .detail-value {
            padding: 6px 8px;
            border-bottom: 1px solid #dde1e6;
            background-color: white;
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
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #1e3d6d;
            font-weight: 600;
        }
        
        td {
            padding: 8px 10px;
            border: 1px solid #e1e5ea;
        }
        
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        /* Signature Area - 3 columns matching Word template */
        .signature-area {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding-top: 20px;
            /*border-top: 2px solid #2c5aa0;*/
        }
        
        .signature-box {
            padding-top: 30px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 12px;
            color: #666;
            min-height: 70px;
        }
        
        .signature-box .sig-label {
            font-weight: bold;
            color: #333;
            font-size: 13px;
            margin-bottom: 5px;
        }
        
        .signature-box .sig-name {
            font-size: 13px;
            color: #2c5aa0;
            margin-top: 5px;
        }
        
        .signature-box .sig-line {
            border-top: 1px solid #999;
            margin: 5px 0;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
        
        .footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eaeef2;
            text-align: center;
            color: #666;
            font-size: 11px;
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
                padding: 15px;
                margin: 0;
                width: 100%;
            }
            
            .no-print {
                display: none !important;
            }
            
            table {
                border: 1px solid #000 !important;
            }
            
            th, td {
                border: 1px solid #000 !important;
                padding: 4px 6px;
            }
            
            table {
                page-break-inside: avoid;
            }
            
            thead {
                display: table-header-group;
            }
            
            .header {
                margin-bottom: 10px;
                padding-bottom: 8px;
            }
            
            h1 {
                font-size: 16px;
            }
            
            .ref-row {
                background-color: #f0f0f0 !important;
                border: 1px solid #000 !important;
            }
            
            .details-grid {
                background-color: #f0f0f0 !important;
                border: 1px solid #000 !important;
            }
            
            .signature-area {
                border-top: 2px solid #000 !important;
            }
            
            .signature-box {
                border-top: 1px solid #000 !important;
            }
            
            .detail-value {
                border-bottom: 1px solid #000 !important;
            }
        }
        
        .print-btn {
            text-align: center;
            margin-top: 15px;
        }
        
        button {
            padding: 8px 20px;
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
        
        .compact-table th,
        .compact-table td {
            padding: 6px 8px;
        }
        
        .text-small {
            font-size: 12px;
        }
        
        /* Amharic text support */
        .amharic-text {
            font-family: 'Segoe UI', 'Tahoma', 'Nyala', 'Ethiopic', sans-serif;
        }

        /* Item list title */
        .item-list-title {
            font-weight: bold;
            font-size: 14px;
            color: #2c5aa0;
            margin: 10px 0 5px 0;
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
                <h1><?= $company->company_name ?? 'TEKHAF TRADING COMPANY' ?></h1>
                <div class="contact-info">
                    <?= $company->address ?? '' ?><br>
                    Email: <?= $company->email ?? '' ?>
                </div>
                <div class="sub-title">የሽያጭ ዕቃዎች በር መውጫ ፈቃድ</div>
                <div style="font-size:18px; color:#666; margin-top:3px;">(Sales Gate Pass)</div>
            </div>
            
            <div class="po-info">
                <!-- Empty for alignment, title is centered -->
            </div>
        </div>
        
        <!-- Ref No and Date Row -->
        <div class="ref-row">
            <div class="ref-item">
                <strong>ተከታታይ ቁጥር (Ref No):</strong> <?= $voucher->reference_number ?? '_______________' ?>
            </div>
            <div class="ref-item">
                <strong>ቀን (Date):</strong> <?= isset($voucher->issue_date) ? date('d-M-Y', strtotime($voucher->issue_date)) : '_______________' ?>
            </div>
        </div>
        
        <!-- Details Grid - 3 columns: Customer Name, Invoice/FS No, Vehicle Plate No -->
        <div class="details-grid">
            <div class="detail-item">
                <div class="detail-label">የደንበኛ ስም (Customer Name):</div>
                <div class="detail-value">
                    <?php 
                        $customerName = '';
                        if (isset($voucher->customer_name) && !empty($voucher->customer_name)) {
                            $customerName = esc($voucher->customer_name);
                        } elseif (isset($voucher->issued_to)) {
                            $customerName = esc($voucher->issued_to);
                        } else {
                            $customerName = '_____________________________';
                        }
                        echo $customerName;
                    ?>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">የፈቃድ ሰነድ ቁጥር (Invoice/FS No):</div>
                <div class="detail-value">
                    <?= isset($voucher->sales_invoice_number) && !empty($voucher->sales_invoice_number) ? esc($voucher->sales_invoice_number) : '_____________________________' ?>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">የመኪና ሰሌዳ ቁጥር (Vehicle Plate No):</div>
                <div class="detail-value">
                    <?= isset($voucher->vehicle_plate_number) && !empty($voucher->vehicle_plate_number) ? esc($voucher->vehicle_plate_number) : '_____________________________' ?>
                </div>
            </div>
        </div>
        
        <!-- Items Table Title -->
        <div class="item-list-title">የዕቃዎቹ ዝርዝር፦</div>
        
        <!-- Items Table -->
        <table class="compact-table">
            <thead>
                <tr>
                    <th width="5%">ተ.ቁ</th>
                    <th width="40%">የዕቃው ስም (Description)</th>
                    <th width="15%">መለኪያ (Unit)</th>
                    <th width="15%">ብዛት (Qty)</th>
                    <th width="25%">ምርመራ (Remark)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($items) && count($items)) : ?>
                    <?php $serialNumber = 1; ?>
                    <?php foreach ($items as $item) : ?>
                        <tr>
                            <td><?= $serialNumber ?></td>
                            <td><?= esc(mb_strtoupper($item->item_description ?? $item->description ?? '')) ?></td>
                            <td><?= esc(mb_strtoupper($item->unit_of_measure ?? $item->unit ?? '')) ?></td>
                            <td><?= esc($item->quantity_issued ?? $item->quantity ?? 0) ?></td>
                            <td><?= isset($item->remark) ? esc($item->remark) : '' ?></td>
                        </tr>
                        <?php $serialNumber++; ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Show 6 empty rows as in the Word template -->
                    <?php for ($i = 1; $i <= 6; $i++) : ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                    <?php endfor; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- Signature Area - 3 columns: Issued By, Authorized By, Security Check -->
        <div class="signature-area">
            <div class="signature-box">
                <div class="sig-label">ያዘጋጀው (Issued By)</div>
                <div class="sig-name">
                    <?= isset($voucher->issuer_full_name) ? esc($voucher->issuer_full_name) : ' ' ?>
                </div>
                <div class="sig-line"></div>
                <div>ፊርማ: _______________</div>
            </div>

            <div class="signature-box">
                <div class="sig-label">የፈቀደው (Authorized By)</div>
                <div class="sig-name">
                    <?php if(isset($voucher->status) && $voucher->status === 'approved' && isset($voucher->approver_full_name)): ?> 
                        <?= esc($voucher->approver_full_name) ?>
                    <?php else: ?>
                        
                    <?php endif; ?>
                </div>
                <div class="sig-line"></div>
                <div>ፊርማ: _______________</div>
            </div>

            <div class="signature-box">
                <div class="sig-label">የጥበቃ ክፍል (Security Check)</div>
                <div class="sig-name">&nbsp;&nbsp;</div>
                <div class="sig-line"></div>
                <div>ፊርማ:</div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer text-small">
            <p><?= $company->company_name ?? 'TEKHAF TRADING COMPANY' ?> | <?= $company->address ?? '' ?></p>
            <p><?= $company->email ?? '' ?> | <?= $company->website ?? '' ?></p>
        </div>
    </div>
    
    <!-- Print Button -->
    <div class="print-btn no-print">
        <button onclick="window.print()"><?= lang('Purchasing.print') ?? 'Print / አትም' ?></button>
    </div>
</body>
</html>