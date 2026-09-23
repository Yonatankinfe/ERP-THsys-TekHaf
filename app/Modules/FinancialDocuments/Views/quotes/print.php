<?php 
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Items\Models\ItemModel;
use Bonfire\Users\Models\UserModel;

$fdModel = new FinancialDocumentModel();
$itemModel = new ItemModel();
$userModel = new UserModel();

$userId = auth()->id();
$user = $userModel->find($userId);

$offerLabel = $fdModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel = $fdModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $fdModel->getPaymentMethodLabel($financialDocument->payment_method);
$getWarrantyPeriodLabel = $fdModel->getWarrantyPeriodLabel($financialDocument->warranty_period);
?>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>THSys - Proforma Invoice</title>
    <style>
        /* Invoice Styles */
        .invoice-container {
            font-family: 'Times New Roman', serif;
            color: #000000;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .invoice-table {
            border-collapse: collapse;
            width: 100%;
            mso-padding-alt: 0pt 5.4pt 0pt 5.4pt;
        }
        
        .invoice-table td {
            padding: 0pt 5.3858267716535435pt;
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
        
        .border-thin {
            border: 0.5pt solid #000000;
        }
        
        .bg-white {
            background-color: #ffffff;
        }
        
        .bg-gray {
            background-color: #cccccc;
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
        
        .company-logo {
            max-width: 100%;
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
        
        .section-title {
            font-size: 11pt;
            list-style-type: upper-roman;
        }
        
        .item-table {
            border-collapse: collapse;
            width: 100%;
            mso-padding-alt: 0pt 5.4pt 0pt 5.4pt;
            margin-left: 0pt;
        }
        
        .item-table td {
            padding: 0pt 5.3858267716535435pt;
            border: 0.5pt solid #000000;
        }
        
        .item-header {
            font-family: 'Arial', sans-serif;
            font-size: 11.5pt;
            font-weight: bold;
            text-align: center;
        }

        .item-header-option {
            font-family: 'Arial', sans-serif;
            font-size: 11.5pt;
            font-weight: bold;
            text-align: left;
        }        
        
        .item-data {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
        }
        
        .total-row {
            font-family: 'Arial', sans-serif;
            font-size: 11.5pt;
        }
        
        .grand-total {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            background-color: #ffffff;
        }
        
        .note-text {
            font-size: 10pt;
        }
        
        .signature-line {
            font-size: 12pt;
            margin-top: 10pt;
        }
        
        .contact-info {
            font-size: 10pt;
            text-align: center;
        }
        
        .margin-top-0 {
            margin-top: 0pt;
        }
        
        .margin-bottom-0 {
            margin-bottom: 0pt;
        }
        
        .margin-left-36 {
            margin-left: 36pt;
        }
        
        .margin-left-54 {
            margin-left: 54.00000000000001pt;
        }
        
        .text-indent-36 {
            text-indent: -36pt;
        }
    </style>
</head>
<body onload="window.print();">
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
                    <p class="text-center margin-top-0 margin-bottom-0"><span class="company-name">TEKHAF TRADING PLC</span></p>
                </td>
                <td width="222" colspan="2" class="bg-white border-left border-top border-right" style="border-bottom:0.49997480314960635pt solid #000000;">
                    <p class="margin-top-0 margin-bottom-0">Document number: OF/TH/093</p>
                </td>
            </tr>
            <tr style="height:20.699971653543308pt;">
                <td width="108" class="bg-white border-all">
                    <p class="text-center margin-top-0 margin-bottom-0">Title:</p>
                </td>
                <td width="354" class="bg-white border-all">
                    <p class="text-center margin-top-0 margin-bottom-0 document-title">PROFORMA INVOICE</p>
                </td>
                <td width="114" class="bg-white border-all">
                    <p class="text-center margin-top-0 margin-bottom-0">Revision No.00&nbsp;</p>
                </td>
                <td width="108" class="bg-white border-all">
                    <p class="text-center margin-top-0 margin-bottom-0">Page 1 of 1</p>
                </td>
            </tr>
        </table>
        
        <p class="text-right margin-top-3 margin-bottom-0">
            <span>Date: <?= date('d/m/Y', strtotime($financialDocument->issue_date)) ?></span>
        </p>
        <p class="text-right margin-top-0 margin-bottom-0">
            <span>Ref no: <?= $financialDocument->reference_number ?></span>
        </p>
        
        <p class="text-justify margin-top-10 margin-bottom-0">
            <span>To: <?= esc(mb_strtoupper($financialDocument->client_with_bank)) ?></span>
        </p>

        <?php if (!empty($client->tin)): ?>
        <p class="text-justify margin-top-0 margin-bottom-0">
            <span>TIN: <?= esc($client->tin) ?></span>
        </p>
        <?php endif ?>

        <p class="text-justify margin-top-0 margin-bottom-0">
            <span>Tel: <?= $client->phone ?></span>
        </p>
        
        <p class="margin-top-0 margin-bottom-0">&nbsp;</p>
        
        <ol class="section-title">
            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">TYPE OF EQUIPMENT</p>
            </li>
        </ol>
        
        <p class="margin-top-0 margin-bottom-0">
            <span>PRICE CONDITION: <?= esc($financialDocument->price_condition  ?? 'DELIVERY DUTY UNPAID (DDU) PRICE OF TRACTOR AT TEKHAF ADDIS ABABA KALTIY WAREHOUSE') ?></span>
        </p>
        
        <?php if (!empty($financialDocument->manufacturer)): ?>
        <p class="margin-top-0 margin-bottom-0">
            <span>MANUFACTURER: <u><?= esc($financialDocument->manufacturer ?? 'ITL') ?></u></span>
        </p>
        <?php endif ?>
        
        <p class="margin-top-0 margin-bottom-0">
            <span>COUNTRY OF ORIGIN: <u><?= esc(mb_strtoupper($financialDocument->country_of_origin) ?? 'INDIA') ?></u></span>
        </p>
        
        <p class="margin-top-0 margin-bottom-0">
            <span>SPECIFICATION: As per Attached</span>
        </p>
        
        <p class="margin-top-0 margin-bottom-0">
            <span>YEAR OF MANUFACTURE: <?= esc($financialDocument->year_of_manufacture ?? '2024') ?></span>
        </p>
        
        <ol class="section-title" start="2">
            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">SELLING PRICE</p>
            </li>
        </ol>

        <table class="item-table">
            <tr style="height:21.6pt;">
                <td width="120" class="item-header-option">CODE</td>
                <td width="297" class="item-header-option">DESCRIPTION</td>
                <td width="48" class="item-header">QTY</td>
                <td width="67" class="item-header">CURR.</td>
                <td width="120" class="item-header">UNIT PRICE</td>
                <td width="120" class="item-header-option">TOTAL PRICE</td>
            </tr>

            <tbody>
            <?php if (isset($items) && count($items)) : ?>
            <?php $serialNumber = 1; ?>
            <?php foreach ($items as $item) : ?>

                <?php 
                $itemId = esc($item['item_id']);
                $itemData =  $itemModel->getItemById($itemId);
                 ?>

            <tr style="height:25.00000000000001pt;">
                <td width="120" class="item-data text-left"><?= $itemData->code ?? '' ?></td>
                <td width="297" class="item-data"><?= esc($item['item_description']) ?></td>
                <td width="48" class="item-data text-center"><?= number_format($item['quantity'], 0) ?></td>
                <td width="67" class="item-data text-center">BIRR</td>
                <td width="120" class="item-data text-right"><?= formatDecimal($item['unit_price']) ?></td>
                <td width="120" class="item-data text-right"><?= formatDecimal($item['line_amount']) ?></td>
            </tr>
            <?php $serialNumber++; ?>     
            <?php endforeach ?>
            <?php endif ?>
            </tbody>

            <tr style="height:19.6pt;">
                <td width="519" colspan="5" class="total-row text-right">SUB TOTAL</td>
                <td width="120" class="grand-total text-right"><?= formatDecimal($financialDocument->sub_total_amount) ?></td>
            </tr>
            <tr style="height:19.6pt;">
                <td width="519" colspan="5" class="total-row text-right">VAT - 15%</td>
                <td width="120" class="grand-total text-right"><?= formatDecimal($financialDocument->tax_amount) ?></td>
            </tr>
            <tr style="height:19.6pt;">
                <td width="519" colspan="5" class="total-row text-right">GRAND TOTAL</td>
                <td width="120" class="grand-total text-right"><?= formatDecimal($financialDocument->grand_total_amount) ?></td>
            </tr>
        </table>

        <ol class="section-title" start="3">
            <li style="display: none;">
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">ASPIRATION: Turbocharger can increase the HP of tractor upto 125 HP</p>
            </li>

            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">OFFER VALIDITY: <?= esc($offerLabel) ?></p>
            </li>

            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">DELIVERY TIME: <?= esc($deliveryTimeLabel) ?></p>
            </li>

            <?php $referenceNumber = $financialDocument->reference_number; ?>
            <?php if($referenceNumber == 'PI-2025-1014'): ?>
            <li>
                <p class="margin-left-0 text-indent-36 text-justify margin-top-0 margin-bottom-0">DELIVERY PLACE: BENISHANGUL GUMZ AGRICULTURE OFFICE ASOSA CITY</p>
            </li>
            <?php endif; ?>

            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0"><?= lang('FinancialDocuments.labelPaymentMethod') ?>: <?= esc($paymentMethodLabel) ?></p>
            </li>
            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">PAYMENT TERMS: <?= esc($financialDocument->payment_terms) ?? 'N/A' ?></p>
            </li>

            
            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">WARRANTY PERIOD: <?= esc($getWarrantyPeriodLabel) ?></p>
            </li>

            <?php if (!empty($financialDocument->after_sales_service_text)): ?>
            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">AFTER SALES SERVICE: <?= esc($financialDocument->after_sales_service_text) ?></p>
            </li>
            <?php endif ?>

            <?php if (!empty($financialDocument->training_text)): ?>	
            <li>
                <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">TRAINING: <?= esc($financialDocument->training_text) ?></p>
            </li>
            <?php endif ?>
        </ol>


        <?php $hashId = $financialDocument->hash_id; ?>
        <?php if($hashId == '77d8e3473d21ff08bf'): ?>

            <p class="margin-left-10 margin-top-0 margin-bottom-0 note-text">
                <b>NB:</b><br>
                * AN ADVANCE PAYMENT OF 50% OF THE TOTAL PURCHASE VALUE IS REQUIRED TO INITIATE THE OPENING OF THE LETTER OF CREDIT (L/C) FOR PRODUCT IMPORTATION. THE BALANCE OF 50% WILL BE PAID BASED ON THE AGREED PAYMENT TERMS.
            </p>
        
        <?php endif; ?>            


        <p class="margin-left-10 margin-top-0 margin-bottom-0 note-text">
            * IF WE CANNOT DELIVER/AVAIL, WE ONLY RETURN THE DEPOSITED AMOUNT WITHOUT ANY LEGAL INTEREST.
        </p>

        
        <p class="margin-left-10 margin-top-0 margin-bottom-0 note-text">
            * THIS QUOTATION IS ONLY VALID FOR SEVEN DAYS FROM THE DATE OF PROFORMA INVOICE ISSUED DATE.
        </p>
        
        <p class="margin-left-10 margin-top-0 margin-bottom-0 note-text">
            * SALES IS BASED ON FIRST COME FIRST SERVED BASIS &amp; OUR COMPANY WILL NOT BE LIABLE IF THE TRACTORS ARE SOLD OUT.
            
            <span style="display: none;"><b>4.</b> WE RECOMMEND 3 BOTTOM PLOW FOR 90HP Particularly IN HEAVY SOILS </span>
        </p>
        
        <br>
        <p class="margin-left-0 margin-top-5 margin-bottom-0 signature-line">
            ___________________________
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            ____________________________
        </p>
        
        <p class="margin-left-0 text-justify margin-top-0 margin-bottom-0">
            Prepared by <?= $agent->first_name ?> <?= $agent->last_name ?>									
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Approved by <?php if($financialDocument->approval_status === 'approved' && isset($approver)): ?><?= $approver->first_name ?> <?= $approver->last_name ?><?php endif ?>
        </p>
        
        <p class="text-center margin-top-0 margin-bottom-0 contact-info">&nbsp;</p>
        <p class="text-center margin-top-0 margin-bottom-0 contact-info">Address: Bole Road, Sur Construction Building 12" Floor</p>
        <p class="text-center margin-top-0 margin-bottom-0 contact-info" style="display: none;">Sales team: 0945 737 373/ +251 966 044 444/ 0946 737 373 / +251 929 930 679</p>
        <p class="text-center margin-top-0 margin-bottom-0 contact-info" style="display: none;">After Sales Service team: +251 923 177 600/ +251 930 295 129</p>
        <p class="text-center margin-top-0 margin-bottom-0 contact-info">Phone: +251 91 137 8756</p>

        <p class="text-center margin-top-0 margin-bottom-0 contact-info">
            Email: sales@tekhaftrading.com; marketing@tekhaftrading.com<br>
            Website: www.tekhaftrading.com
        </p>
    </div>
</body>
</html>