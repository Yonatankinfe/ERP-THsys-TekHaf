<?php
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;

// Initialize models
$financialDocumentModel = new FinancialDocumentModel();
$userModel = new UserModel();

// Get current user
$userId = auth()->id();
$user = $userModel->find($userId);

// Get invoice data - you should replace these with actual data
$invoiceNumber = 'CA-00001539';
$date = 'Dec 23, 2024 11:22';
$customerName = 'KENENISA BONSA';
$customerTIN = '000505050';
$preparedBy = 'Marta';
$subtotal = 5695.65;
$tax = 854.35;
$total = 6550.00;
$totalInWords = 'SIX THOUSAND FIVE HUNDRED FIFTY BIRR AND CENTS';
$memo = 'PART NO-10004836ABFG,10002726AAFG,10027339AB';

// Sample items - should come from database
$items = [
    [
        'description' => 'ELEMENT OIL LUBRICANT FILT',
        'code' => '85',
        'uom' => 'PCS',
        'quantity' => 1,
        'unit_price' => 756.52,
        'total_price' => 756.52
    ],
    [
        'description' => 'FUEL FILTER KIT (MICO)2 PCS',
        'code' => '86',
        'uom' => 'PCS',
        'quantity' => 1,
        'unit_price' => 814.78,
        'total_price' => 814.78
    ],
    [
        'description' => 'HYDRAULIC FILTER',
        'code' => '105',
        'uom' => 'PCS',
        'quantity' => 1,
        'unit_price' => 4124.35,
        'total_price' => 4124.35
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>THSys - Cash Sales Invoice Attachment</title>
    <style>
        /* CSS for better maintainability */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #000000;
        }
        
        .invoice-container {
            width: 100%;
            max-width: 433pt;
            margin: 0 auto;
        }
        
        .company-header {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .company-name {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .company-details {
            font-size: 8pt;
            line-height: 1.4;
        }
        
        .invoice-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .invoice-info {
            font-size: 9pt;
            margin-bottom: 15px;
        }
        
        .section-title {
            font-size: 8pt;
            font-weight: bold;
            margin: 10px 0 5px 0;
        }
        
        .customer-info {
            font-size: 9pt;
            margin-bottom: 15px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 9pt;
        }
        
        .items-table th {
            background-color: #e0e0e0;
            border: 0.5pt solid #000000;
            padding: 5px;
            text-align: center;
            font-weight: bold;
        }
        
        .items-table td {
            border: 0.5pt solid #000000;
            padding: 5px;
        }
        
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .totals {
            font-size: 9pt;
            margin-top: 10px;
        }
        
        .total-row {
            margin-bottom: 5px;
        }
        
        .total-amount-words {
            font-size: 9pt;
            margin: 10px 0;
            font-style: italic;
        }
        
        .signature-section {
            font-size: 9pt;
            margin-top: 20px;
        }
        
        .signature-line {
            margin: 5px 0;
        }
        
        .footer-note {
            text-align: right;
            font-size: 9pt;
            margin-top: 20px;
            font-weight: bold;
        }
        
        .system-info {
            text-align: right;
            font-size: 9pt;
            margin-top: 10px;
            color: #666;
        }
        
        .thank-you {
            text-align: right;
            font-size: 9pt;
            margin-top: 10px;
        }
        
        .serial-number {
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body onload="window.print();">
    <div class="invoice-container">
        <!-- Company Header -->
        <div class="company-header">
            <div class="company-name">TEKHAF TRADING PLC</div>
            <div class="company-details">
                Sub City: KIRKOS | Kebele: W-02 | Bldg/H.No. NEW<br>
                Tel. 1: 0911 23 81 01 | Tel. 2: 011 4 70 37 93 | Fax: +000 000 00 00 00<br>
                TIN: 0045170315 | VAT reg. no.:
            </div>
        </div>
        
        <!-- Invoice Title -->
        <div class="invoice-title">CASH SALES ATTACHMENT</div>
        
        <!-- Invoice Information -->
        <div class="invoice-info">
            <table width="100%">
                <tr>
                    <td width="35%">Date: <?= htmlspecialchars($date) ?></td>
                    <td width="35%">Fs no.: 00002977</td>
                    <td width="30%">Invoice no.: <?= htmlspecialchars($invoiceNumber) ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Customer Information -->
        <div class="section-title">Customer information</div>
        <div class="customer-info">
            <table width="100%">
                <tr>
                    <td width="35%">Customer name:</td>
                    <td width="35%"><?= htmlspecialchars($customerName) ?></td>
                    <td width="30%">TIN: <?= htmlspecialchars($customerTIN) ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="35%" class="text-left">Item description</th>
                    <th width="16%" class="text-center">Item code</th>
                    <th width="10%" class="text-center">UOM</th>
                    <th width="12%" class="text-right">Quantity</th>
                    <th width="15%" class="text-right">Unit price</th>
                    <th width="12%" class="text-right">Total price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td class="text-left"><?= htmlspecialchars($item['description']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($item['code']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($item['uom']) ?></td>
                    <td class="text-right"><?= number_format($item['quantity'], 0) ?></td>
                    <td class="text-right"><?= number_format($item['unit_price'], 2) ?></td>
                    <td class="text-right"><?= number_format($item['total_price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                
                <!-- Totals -->
                <tr>
                    <td colspan="5" class="text-right"><b>Sub total</b></td>
                    <td class="text-right"><b><?= number_format($subtotal, 2) ?></b></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-right"><b>Tax1 (15%)</b></td>
                    <td class="text-right"><b><?= number_format($tax, 2) ?></b></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-right"><b>Grand total</b></td>
                    <td class="text-right"><b><?= number_format($total, 2) ?></b></td>
                </tr>
            </tbody>
        </table>
        
        <!-- Total Amount in Words -->
        <div class="total-amount-words">
            TOTAL AMOUNT IN WORDS: <?= htmlspecialchars(strtoupper($totalInWords)) ?>
        </div>
        
        <!-- Receipt Note -->
        <div class="signature-section">
            <p><b>I received the above goods/services in good condition.___________________________</b></p>
            
            <table width="100%">
                <tr>
                    <td width="35%">Memo / note:</td>
                    <td width="65%"><?= htmlspecialchars($memo) ?></td>
                </tr>
            </table>
            
            <table width="100%" style="margin-top: 15px;">
                <tr>
                    <td width="50%">Prepared by: <?= htmlspecialchars($preparedBy) ?></td>
                    <td width="50%"></td>
                </tr>
                <tr>
                    <td>Approved by: ________________</td>
                    <td>Checked by: ________________</td>
                </tr>
                <tr>
                    <td>Signature: ________________</td>
                    <td>Received by: ________________</td>
                </tr>
            </table>
        </div>
        
        <!-- Footer Information -->
        <div class="footer-note">
            This receipt is not valid unless the fiscal receipt is attached!
        </div>
        
        <div class="system-info">
            System By: PEDS PLC | Website: http://www.p-eds.com | Email: info@p-eds.com
        </div>
        
        <div class="thank-you">
            Thank you! Please come again.
        </div>
        
        <div class="serial-number">
            GEH0004131
        </div>
    </div>
</body>
</html>