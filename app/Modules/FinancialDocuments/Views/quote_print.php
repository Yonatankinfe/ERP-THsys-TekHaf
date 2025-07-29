<?php 
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;

$financialDocumentModel = new FinancialDocumentModel();
$userModel = new UserModel();

$userId = auth()->id();
$user = $userModel->find($userId);


$offerLabel = $financialDocumentModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel = $financialDocumentModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $financialDocumentModel->getPaymentMethodLabel($financialDocument->payment_method);
$getWarrantyPeriodLabel = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);

?>
<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>THSys - Proforma invoice</title></head><body onload="window.print();">
<table cellspacing="0" border="0" cellpadding="0" style="margin-left: 0.100000000000001pt;mso-padding-alt:0pt 5.4pt 0pt 5.4pt;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-insidev:none;mso-border-insideh:none;"><tr style="height:60.75pt;">
<td width="108" style="width:81pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:none;border-bottom:2.25pt solid #000000;"><p style="margin-left:-5.399971653543307pt;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Power Geez Unicode1';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><img style="max-width:100%;" width="62" height="68" src="data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAAD4AAABECAYAAADZeIbjAAAABmJLR0QA/wD/AP+gvaeTAAAACXBI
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
vjH3+/2kcax5XCWJUNXQ4tfOs9lsJo0pTL7jxqS3zdW/ARQI+i1UDtdNAAAAAElFTkSuQmCC"/></b></span></p>
</td>
<td width="354" style="width:265.5pt;background-color:#cccccc;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:none;border-bottom:2.25pt solid #000000;">
	<p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">&nbsp;</p>
	<p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>Company Name:</b></span>
	</p>
	<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:14pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>TEKHAF </b></span><span style="font-family:'Times New Roman';font-size:14pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>TRADING PLC</b></span>
	</p>
</td>
<td width="222" colspan="2" style="width:166.5pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:2.25pt solid #000000;border-bottom:0.49997480314960635pt solid #000000;">
	<p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">Document number: OF/TH/093</span>
	</p></td></tr><tr style="height:20.699971653543308pt;">
<td width="108" style="width:81pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:2.25pt solid #000000;border-bottom:2.25pt solid #000000;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Title:</span></p>
</td>
<td width="354" style="width:265.5pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:2.25pt solid #000000;border-bottom:2.25pt solid #000000;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:10pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:14pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>PROFORMA INVOICE</b></span>
</p>
</td>
<td width="114" style="width:85.50000000000003pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:2.25pt solid #000000;border-bottom:2.25pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:10pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Revision No.00</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span></p>
</td>
<td width="108" style="width:80.99999999999997pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #000000;border-top:2.25pt solid #000000;border-right:2.25pt solid #000000;border-bottom:2.25pt solid #000000;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:10pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Page 1 of 1</span>
</p>
</td>
</tr>
</table>
<p style="margin-left:252.00000000000003pt;text-indent:36pt;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">&nbsp;
</p>
<p style="margin-left:252pt;text-indent:36pt;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none">
<span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">Date</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">: </span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= date('d/m/Y', strtotime($financialDocument->issue_date)) ?></span>
</p>
<p style="margin-left:288pt;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">Ref no<span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">: </span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= $financialDocument->reference_number ?></span>
</p>
<p style="text-align:justify;margin-top:10pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">To:</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"> 
<?= esc(mb_strtoupper($financialDocument->client_with_bank)) ?>		
</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span>
</p>

  <?php if (!empty($client->tin)): ?>
         

<p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">TIN:</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"> <?= esc($client->tin) ?></span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span>
</p>

 <?php endif ?>

<p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">Tel:</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"> <?= $client->phone ?></span>
</p>
<p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none">&nbsp;</p>
<ol style="padding-left:40px">
	<li style="list-style-type: upper-roman">
		<p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">TYPE OF EQUIPMENT</span>
		</p>
	</li>
</ol>
<p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">PRICE CONDITION:</span>
	<span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($financialDocument->price_condition  ?? 'DELIVERY DUTY UNPAID (DDU) PRICE OF TRACTOR AT TEKHAF ADDIS ABABA KALTIY WAREHOUSE')  ?></span>
	<span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span>
</span>
<span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span>
</p>
<p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">MANUFACTURER</span><span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000">:</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><u><?= esc($financialDocument->manufacturer ?? 'ITL') ?></u></span></p><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000">COUNTRY OF ORIGIN:</span><span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000"><u>
<?= esc(mb_strtoupper($financialDocument->country_of_origin) ?? 'INDIA') ?></u></span></p><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">SPECIFICATION:</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span>As per </span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Attached</span>
</p>
<p style="margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:9pt;color:#000000;mso-style-textfill-fill-color:#000000">YEAR OF MANUFACTURE: </span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($financialDocument->year_of_manufacture ?? '2024') ?></span>
</p>
<ol style="padding-left:40px" start="2"><li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">SELLING PRICE</span></p></li></ol>

<table cellspacing="0" border="0" cellpadding="0" style="margin-left:21.05pt;mso-padding-alt:0pt 5.4pt 0pt 5.4pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;mso-border-insidev:0.5pt solid #000000;mso-border-insideh:0.5pt solid #000000;">

<tr style="height:21.6pt;">
<td width="297" style="width:222.85000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>DESCRIPTION</b></span></p></td><td width="48" style="width:36.000000000000014pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>QTY</b></span></p></td><td width="67" style="width:50.25000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>CURR.</b></span></p></td><td width="107" style="width:80.25000000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>UNIT PRICE</b></span></p></td><td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>TOTAL PRICE</b></span></p></td></tr>

<tbody>
<?php if (isset($items) && count($items)) : ?>
<?php $serialNumber = 1; // Start the serial number from 1 ?>
<?php foreach ($items as $item) : ?>


<tr style="height:25.00000000000001pt;">

<td width="297" style="width:222.85000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">
	<p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= $item['item_description'] ?></span></p>

</td>
<td width="48" style="width:36.000000000000014pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">

<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= number_format($item['quantity'], 0) ?></span></p>
</td>

<td width="67" style="width:50.25000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">BIRR</span></p>	
</td>

<td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($item['unit_price']) ?></span></p></td>


<td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($item['line_amount']) ?></span></p></td>
 

</tr>



<?php $serialNumber++; ?>     
<?php endforeach ?>
<?php endif ?>

</tbody>



<tr style="height:19.6pt;">
	<td width="519" colspan="4" style="width:389.3500000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:right;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">
	<span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">SUB TOTAL</span></p></td><td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($financialDocument->sub_total_amount) ?></span></p></td>
</tr>
<tr style="height:19.6pt;"><td width="519" colspan="4" style="width:389.3500000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:right;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">VAT - 15%</span></p></td><td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($financialDocument->tax_amount) ?></span></p></td>
</tr>
<tr style="height:19.6pt;"><td width="519" colspan="4" style="width:389.3500000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:right;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">GRAND TOTAL</span></p></td><td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($financialDocument->grand_total_amount) ?></span></p></td>
</tr>

 

</table>




<!-- <p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none">&nbsp;</p> -->
<ol style="padding-left:40px" start="3">


	<li style="list-style-type: upper-roman; display: none;">
<p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">ASPIRATION:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> Turbocharger can increase the HP of tractor upto 125 HP</span></p>
</li>

<li style="list-style-type: upper-roman">
<p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">OFFER VALIDITY:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> <?= esc($offerLabel) ?></span></p>
</li>

<li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">DELIVERY TIME:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($deliveryTimeLabel) ?></span></p></li>

<?php
$referenceNumber = $financialDocument->reference_number;

 ?>

<?php if($referenceNumber == 'PI-2025-1014'): ?>
<li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">DELIVERY PLACE:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">BENISHANGUL GUMZ AGRICULTURE OFFICE ASOSA CITY</span></p></li>
<?php endif; ?>


<li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">PAYMENT:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($paymentMethodLabel) ?> </span></p>
</li>
<li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">WARRANTY PERIOD:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($getWarrantyPeriodLabel) ?></span></p>
</li>

<?php if (!empty($financialDocument->after_sales_service_text)): ?>
<li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">AFTER SALES SERVICE:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($financialDocument->after_sales_service_text) ?></span></p>
</li>
<?php endif ?>


<?php if (!empty($financialDocument->training_text)): ?>	
<li style="list-style-type: upper-roman"><p style="margin-left:54.00000000000001pt;text-indent:-36pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">TRAINING:</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc($financialDocument->training_text) ?></span></p>
</li>
<?php endif ?>



</ol>
<!-- <p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none">&nbsp;</p> -->


<p style="margin-left:36pt;text-indent:-40.5pt;margin-top:0pt;margin-bottom:0pt;tab-stops:0cm;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>NB:</b></span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span>

	<span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>1</b></span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">. IF WE CANNOT DELIVER/AVAIL, WE ONLY RETURN THE DEPOSITED AMOUNT WITHOUT ANY LEGAL INTEREST</span></p>
	<p style="margin-left:36pt;text-indent:-13.500000000000002pt;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">
		<b>2.</b></span>
		<span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> THIS QUOTATION IS O</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">NLY VALID FOR</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">SEVEN DAYS</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> FROM THE DATE OF PROFORMA INVOICE ISSUED</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">DATE.</span></p><p style="margin-left:36pt;text-indent:-13.500000000000002pt;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">


	<span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"><b>3.</b></span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> SALES IS BASED ON FIRST COME FIRST SERVED BASIS &amp; OUR COMPANY WILL </span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">NOT BE LIABLE IF THE TRACTORS ARE SOLD OUT.</span>

	<br><br>
	<span style="display: none; font-family:'Times New Roman';font-size:10pt;color:#000000; mso-style-textfill-fill-color:#000000;"><b>4.</b></span><span style="display: none; font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> WE RECOMMEND 3 BOTTOM PLOW FOR 90HP Particularly IN HEAVY SOILS </span>

	</p><p style="margin-left:36pt;text-indent:-13.500000000000002pt;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">_______________________</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

	<span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span>
______________________</span></p><p style="margin-left:36pt;text-indent:-13.500000000000002pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">Prepared by <?= $agent->first_name ?> <?= $agent->last_name ?></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">	</span></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">Approved by <?php if($financialDocument->approval_status === 'approved' &&  isset($approver)): ?><?= $approver->first_name ?> <?= $approver->last_name ?><?php endif ?></span></p><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:8.254999999999999cm 16.509999999999998cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">&nbsp;</p><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:8.254999999999999cm 16.509999999999998cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Address: Bole Road, Sur Construction Building 12&quot; Floor</span></p><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:8.254999999999999cm 16.509999999999998cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Sales team: 0945 737 373/ +251 966 044 444/ 0946 737 373 / +251 929 930 679</span></p><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:8.254999999999999cm 16.509999999999998cm;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">After Sales Service team: +251 923 177 600/ +251 930 295 129</span></p>

<p style="text-align: center; margin-left:36pt;text-indent:-13.500000000000002pt; margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">Email: </span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">sales@tekhaftrading.com</span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">; </span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">marketing@gmail.com</span>
<br>
<span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000"> Website: </span><span style="font-family:'Times New Roman';font-size:10pt;color:#000000;mso-style-textfill-fill-color:#000000">www.tekhaftrading.com</span></p>

</body></html>