<?php 
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Items\Models\ItemModel;
use Bonfire\Users\Models\UserModel;

$purchaseOrderModel = new PurchaseOrderModel();
$itemModel = new ItemModel();
$userModel = new UserModel();

$userId = auth()->id();
$user = $userModel->find($userId);

?>
<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>THSys - Purchase Order</title>


<style>
        /* Basic styling for the avatar */
        .item-avatar {
            width: 50px; /* Adjust size as needed */
            height: 50px;
            object-fit: cover; /* Keeps aspect ratio */
            vertical-align: middle;
            margin-right: 10px;
            border: 0px solid #ccc;
            border-radius: 4px; /* Optional: rounded corners */
        }
        .item-list li {
            list-style: none;
            margin-bottom: 10px;
            padding: 5px;
            border-bottom: 1px solid #eee;
            display: flex; /* Align items nicely */
            align-items: center; /* Vertically center */
        }
    </style>


</head><body onload="window.print();">



<table cellspacing="0" border="0" cellpadding="0" style="margin-left: 0.100000000000001pt;mso-padding-alt:0pt 5.4pt 0pt 5.4pt;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-insidev:none;mso-border-insideh:none;"><tr style="height:60.75pt;">
<td width="108" style="width:81pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:none;border-bottom:2.25pt solid #003278;"><p style="margin-left:0.399971653543307pt;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Power Geez Unicode1';font-size:11pt;">


<img style="max-width:100%;" width="62" height="68" src="<?= base_url('assets/images/logo.jpg') ?>"/>
</span></p>
</td>
<td width="354" style="width:476.5pt;background-color:#cccccc;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:none;border-bottom:2.25pt solid #003278;">
    <p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">&nbsp;</p>
    <p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#003278;mso-style-textfill-fill-color:#003278"> </span>
    </p>
    <p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:18pt;color:#003278;mso-style-textfill-fill-color:#003278"><b>ZELAKI MANUFACTURING PLC</b></span>
    </p>
</td>
<td width="222" colspan="2" style="width:166.5pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:2.25pt solid #003278;border-bottom:0.49997480314960635pt solid #003278;">
    <p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#003278;mso-style-textfill-fill-color:#003278"> </span>
    </p></td></tr><tr style="height:20.699971653543308pt;">
<td width="108" style="width:81pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:2.25pt solid #003278;border-bottom:2.25pt solid #003278;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;tab-stops:7.62cm 15.24cm;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"></p>
</td>
<td width="354" style="width:265.5pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:2.25pt solid #003278;border-bottom:2.25pt solid #003278;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:10pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:18pt;color:#003278;mso-style-textfill-fill-color:#003278"><b>PURCHASE ORDER</b></span>
</p>
</td>
<td width="114" style="width:85.50000000000003pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:2.25pt solid #003278;border-bottom:2.25pt solid #003278;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:10pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#003278;mso-style-textfill-fill-color:#003278">Revision no.00</span><span style="font-family:'Times New Roman';font-size:10pt;color:#003278;mso-style-textfill-fill-color:#003278">&nbsp;</span></p>
</td>
<td width="108" style="width:80.99999999999997pt;background-color:#ffffff;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:2.25pt solid #003278;border-top:2.25pt solid #003278;border-right:2.25pt solid #003278;border-bottom:2.25pt solid #003278;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:10pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:10pt;color:#003278;mso-style-textfill-fill-color:#003278">Page 1 of 1</span>
</p>
</td>
</tr>
</table>    


<p style="margin-left:252.00000000000003pt;text-indent:36pt;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">&nbsp;
</p>
<p style="margin-left:365pt;text-indent:36pt;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none">
<span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">Date</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">: </span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= date('d/m/Y', strtotime($order->order_date)) ?></span>
</p>

<p style="margin-left:400pt;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">PO number<span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">: </span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= $order->reference_number ?></span>
</p>

<p style="margin-left:400pt;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= lang('Purchasing.labelPRNumber') ?><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">: </span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= !empty($order->purchase_requisition_id) ? $requisition->reference_number : 'N/A' ?></span>
</p>


<p style="text-align:justify;margin-top:10pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:14pt;color:#000000;mso-style-textfill-fill-color:#000000">To:</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"> 
<?= esc(mb_strtoupper($supplier->name)) ?>      
</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span>
</p>

<?php if (!empty($supplier->tin)): ?>
    
<p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">TIN:</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"> <?= esc($supplier->tin) ?></span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">  </span></span>
</p>

 <?php endif ?>

<p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">Tel:</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"> <?= $supplier->phone ?></span>
</p>
<p style="text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none">&nbsp;</p>




<table cellspacing="0" border="0" cellpadding="0" style="margin-left: 0.05pt;mso-padding-alt:0pt 5.4pt 0pt 5.4pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;mso-border-insidev:0.5pt solid #000000;mso-border-insideh:0.5pt solid #000000;">

<tr style="height:21.6pt;">

<td width="67" style="width:50.25000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:left;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></b></span></p></td>

<td width="297" style="width:150.25000000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:left;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></b></span></p></td>

<td width="67" style="width:50.25000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><?= mb_strtoupper(lang('Purchasing.labelMaterialUM')) ?></b></span></p></td>


<td width="48" style="width:36.000000000000014pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><?= mb_strtoupper(lang('Purchasing.labelQuantity')) ?></b></span></p></td>

<td width="107" style="width:80.25000000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><?= mb_strtoupper(lang('Purchasing.labelUnitPrice')) ?></b></span></p></td>

<td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><b><?= mb_strtoupper(lang('Purchasing.labelLineTotal')) ?></b></span></p></td>

</tr>

<tbody>
    
<?php if (isset($items) && count($items)) : ?>
<?php $serialNumber = 1; // Start the serial number from 1 ?>
<?php foreach ($items as $item) : ?>

<?php
$unitPrice = esc($item->unit_price);
$weight = NULL;

$unitPriceDisplay = $unitPrice * $weight;

?>


<?php
if (isset($item->item_id)) {
    // Fetch the avatar filename using the ItemModel
    $avatarFilename = $itemModel->getAvatarById($item->item_id);

    // Add the avatar filename to the proforma item object/array
    // We'll construct the full URL in the view
    $item->avatar_filename = $avatarFilename;
} else {
    // Handle cases where item_id might be missing (optional)
    $item->avatar_filename = null;
} 

?>


<?php
// --- Avatar Display Logic ---
$avatarUrl = null;
$placeholderUrl = base_url('assets/images/default-item.jpg'); // IMPORTANT: Set a default image path

// Check if an avatar filename exists for this item
if (!empty($item->avatar_filename)) {
    // Construct the full URL to the avatar image
    // Adjust 'uploads/item_avatars/' to your actual image directory within 'public/'
    $potentialAvatarPath = 'uploads/items/' . $item['avatar_filename'];

    // Optional but recommended: Check if the file actually exists
    if (file_exists(FCPATH . $potentialAvatarPath)) {
         $avatarUrl = base_url($potentialAvatarPath);
    }
}

// Use the avatar URL if available, otherwise use the placeholder
$displayImageUrl = $avatarUrl ?? $placeholderUrl;
?>



<tr style="height:25.00000000000001pt;">

<td width="67" style="min-width: 59pt; width:65.25000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">
<p style="text-align:left;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">
<span style="font-family:'Arial';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= $item->item_code ?></span></p>
</td>
<td width="297" style="min-width: 150pt; width:160.85000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">
    <p style="line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc(mb_strtoupper($item->item_description)) ?></span></p>

</td>



<td width="67" style="width:50.25000000000002pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">
<span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= esc(mb_strtoupper($item->unit_of_measure)) ?></span>
</p>    
</td>

<td width="48" style="width:36.000000000000014pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;">
<p style="text-align:center;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= number_format($item->quantity, 0) ?></span></p>
</td>



<td width="120" style="width:75.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($unitPrice) ?></span></p></td>


<td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($item->line_total_amount) ?></span></p></td>
 

</tr>


<?php $serialNumber++; ?>
<?php endforeach ?>
<?php endif ?>

</tbody>




<tr style="height:19.6pt;"><td width="519" colspan="5" style="width:389.3500000000001pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="text-align:right;line-height:normal;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none">

<span style="font-family:'Arial';font-size:11.5pt;color:#000000;mso-style-textfill-fill-color:#000000">PURCHASE ORDER TOTAL</span></p></td><td width="120" style="width:90.25pt;padding:0pt 5.3858267716535435pt 0pt 5.3858267716535435pt;border-left:0.5pt solid #000000;border-top:0.5pt solid #000000;border-right:0.5pt solid #000000;border-bottom:0.5pt solid #000000;"><p style="margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000">&nbsp;</span><span style="font-family:'Arial';font-size:12pt;background-color:#ffffff;color:#000000;mso-style-textfill-fill-color:#000000"><?= formatDecimal($order->grand_total_amount) ?></span></p></td>
</tr>

 

</table>

<br>
<br>
<br>


<p style="margin-left:36pt;text-indent:-13.500000000000002pt;margin-top:0pt;margin-bottom:0pt;border:none;mso-border-left-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000">_______________________</span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">    </span></span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">    </span></span><span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">    </span></span>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<span style="font-family:'Times New Roman';font-size:12pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">  </span>
__________________________</span></p>

<p style="margin-left:36pt;text-indent:-13.500000000000002pt;text-align:justify;margin-top:0pt;margin-bottom:0pt;border:none;border-left:none;border-top:none;border-right:none;border-bottom:none;mso-border-between:none"><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">Prepared by <?= $user->first_name ?> <?= $user->last_name ?></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">    </span></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">    </span></span><span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;">    </span></span>


<span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000"><span style="mso-tab-count:1;"></span></span>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<span style="font-family:'Times New Roman';font-size:11pt;color:#000000;mso-style-textfill-fill-color:#000000">Approved by <?php if($order->approval_status === 'approved' &&  isset($approver)): ?><?= $approver->first_name ?> <?= $approver->last_name ?><?php endif ?></span></p>

</body></html>