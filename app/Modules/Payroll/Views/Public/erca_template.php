<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<title>Income Tax Summary - ERCA | Automating an Economy that Works</title>
<meta name="description" content="TAX+ is designed for handling all tax issues with one-click. With TAX+, you can easily build and print tax related activities from any device that has access to the web.You can handle your Payroll Sheets, Income Tax, Pension Tax, Overtime, VAT Declarations and VAT payments, Withholding Tax, Employee details, Organization details and even can view tax law locally on the web."/>
<link href="assets/images/favicon-v2.png" rel="shortcut icon" type="image/png">

<meta charset="utf-8">
<meta property="og:description" content="Automating an Economy that Works"/>

<!-- http://realfavicongenerator.net -->
<link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
<link rel="icon" type="image/png" href="favicon.ico" sizes="32x32">
<link rel="icon" type="image/png" href="favicon.ico" sizes="16x16">
<link rel="manifest" href="assets/js/manifest.json">
<link rel="mask-icon" href="assets/images/safari-pinned-tab.svg" color="#3bc65c">
<link rel="shortcut icon" href="favicon.ico">
<meta name="apple-mobile-web-app-title" content="TaxPLUS Ethiopia | Automating an Economy that Works">
<meta name="application-name" content="TaxPLUS Ethiopia | Automating an Economy that Works">
<meta name="theme-color" content="#ffffff">

<meta http-equiv="cache-control" content="max-age=2592000"/>
<meta http-equiv="cache-control" content="public"/>
<meta http-equiv="cache-control" content="no-store"/> 
<!--   <meta http-equiv="cache-control" content="must-revalidate"/>-->

<meta http-equiv="expires" content="Tue, 01 Jan 2020 1:00:00 GMT"/>
<!-- <meta http-equiv="pragma" content="no-cache"/> -->

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="">    <meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="msapplication-config" content="none"/>

<link rel="stylesheet" href="<?= base_url('assets/admin/bootstrap/erca/bootstrap.min.css') ?>">
<script src="<?= base_url('assets/admin/js/erca/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/bootstrap/erca/bootstrap.min.js') ?>"></script>

<link rel="stylesheet" type="text/css" href="<?= base_url('assets/admin/css/erca/test.css') ?>" />
<link rel="stylesheet" id="print_css-css" href="<?= base_url('assets/admin/css/erca/employment_tax_print.css') ?>" type="text/css" media="print">

<script type="text/javascript">
$(document).ready(function(){

$("#printButton").button();
});
</script>   

</head>

<style type="text/css" media="print">
.hide{display:none}
</style>

<script type="text/javascript">

function printpage() {

document.getElementById('printButton').style.visibility="hidden";
document.getElementById('payrollsheet').style.visibility="hidden";
document.getElementById('ercaforms').style.visibility="hidden";
window.print();
document.getElementById('printButton').style.visibility="visible"; 
document.getElementById('payrollsheet').style.visibility="visible"; 
document.getElementById('ercaforms').style.visibility="visible"; 
}

</script>

<style type="text/css">
body {
/*font-family: "Bookman Old Style";*/
font-size:13.5px;
padding: 0 20px;
background-color: #FFFFFF;
padding-left: 0 20px;
padding-right: 0 20px;
}

.adminlist tr td strong {
font-family: "Bookman Old Style";
font-size: 18px;
}
.bookman {
font-family: "Bookman Old Style";
font-size: 10px;
}
.tableheader {
font-size: 12px;
font-family: "Bookman Old Style";
}
</style>

<body>

<?php
$branchQuery = ((int) ($selectedBranchId ?? 0) > 0) ? ('?branch_id=' . (int) $selectedBranchId) : '';

$companyName = (string) ($company->company_name ?? '');
$companyTin = (string) ($company->tin ?? ($company->TIN ?? ''));

$companyCity = (string) ($company->region ?? '');
$companySubcity = (string) ($company->subcity ?? '');
$companyWoreda = (string) ($company->woreda ?? '');
$companyHouseNumber = (string) ($company->house_number ?? '');
$companyAddress = (string) ($company->city ?? '');
$companyTelephone = (string) ($company->telephone_number ?? '');
$companyEmail = (string) ($company->email ?? '');
$companyFax = (string) ($company->fax ?? '');

$periodMonth = (int) ($period->period_month ?? 0);
$periodYear = (int) ($period->period_year ?? 0);
$periodMonthName = $periodMonth >= 1 && $periodMonth <= 12
    ? strtoupper(date('F', mktime(0, 0, 0, $periodMonth, 1)))
    : '';
?>

<button type="button" class="btn btn-danger btn-sm" name="print" id="printButton" onClick="printpage()"><i class="fa fa-print"></i> PRINT</button>
&nbsp;&nbsp;

<button id="payrollsheet" type="button" onClick="javascript:location.href='<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id) . $branchQuery : '#' ?>';" class="btn btn-primary btn-sm"><i class="fa fa-pay"></i> PAYROLL SHEET</button>
&nbsp;&nbsp;

<div class="btn-group" id='ercaforms'>

<button type="button" class="btn btn-sm dropdown-toggle" data-toggle="dropdown" >
ERCA FORMS <span class="caret"></span></button>
<ul class="dropdown-menu" role="menu">
<li><a  href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/income-tax-summary') . $branchQuery : '#' ?>">Income Tax Summary</a></li>
<li class="divider"></li>
<li><a  href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/income-tax-details') . $branchQuery : '#' ?>">Income Tax Details</a></li>
<li class="divider"></li>
<li><a  href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/pension-tax-summary') . $branchQuery : '#' ?>">Pension Tax Summary</a></li>
<li class="divider"></li>
<li> <a href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/pension-tax-details') . $branchQuery : '#' ?>">Pension Tax Details</a></li>
</ul>
</div>

<table class="adminform" border="3" bordercolor="#000000" width="100%" cellspacing="0" cellpadding="0">
<tr>
<td width="70" height="45" align="center"><img src="<?= base_url('assets/admin/img/erca/Federallogo.jpg') ?>" alt="" width="71" height="71" /></td>
<td width="310" bgcolor="#dcdcdc" style="font-size: 14px;" ><center>በኢትዮጵያ ፌዴራላዊ ዲሞክራሲያዊ ሪፐብሊክ <br>
የኢትዮጵያ ገቢዎችና ጉምሩክ ባለስልጣን</center></td>
<td><h3 align="center" style="font-size: 18px;">የሰንጠረዥ "ሀ" የስራ ግብር ክፍያ ማስታወቂያ ቅፅ (ለቀጣሪዎች)
</h3>
<p align="center" style="font-size: 14px;">(&#4840;&#4872;&#4706; &#4877;&#4709;&#4653; &#4768;&#4811;&#4869; &#4673;&#4901;&#4653; 286/1996 &#4773;&#4755; &#4872;&#4706; &#4877;&#4709;&#4653; &#4848;&#4757;&#4709; &#4673;&#4901;&#4653; 78/1994)</p></td>
<td width="70"><strong><img src="<?= base_url('assets/admin/img/erca/ercalogo.jpg') ?>" alt="" width="71" height="71" align="middle" /></strong></td>
</tr>
</table>
<div align="center" class="tableheader" ><strong>&#4781;&#4941;&#4621; 1. &#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; &#4829;&#4653;&#4829;&#4653; &#4632;&#4648;&#4867;</strong></div>
<table border="3" cellspacing="0"class="adminform">








  <tr>
    <td colspan="4">1. የግብር ከፋይ ስም</td>
    <td colspan="3">3. &#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; &#4632;&#4616;&#4843; &#4673;&#4901;&#4653;</td>
    <td colspan="2">4. &#4840;&#4877;&#4709;&#4653; &#4610;&#4659;&#4709; &#4673;&#4901;&#4653;</td>
    <td colspan="2">8. &#4840;&#4781;&#4941;&#4843; &#4874;&#4828;</td>
    <td width="76" colspan="3" rowspan="2"><div align="center">Page1 of 1</div></td>
  </tr>
  <tr >
    <td colspan="4" class="bookman"><p><strong><?= esc($companyName !== '' ? $companyName : 'N/A') ?></strong></p></td>
    <td colspan="3" class="bookman"><strong><?= esc($companyTin) ?></strong></td>
    <td colspan="2">&nbsp;</td>
    <td width="119" class="bookman"><strong>
  ወር:
  
   <?= esc($periodMonthName) ?> 

</strong></td>
    <td width="80" class="bookman"><strong>ዓ.ም. <?= esc((string) $periodYear) ?></strong></td>
  </tr>

  <tr>
    <td colspan="2">2a. &#4781;&#4621;&#4621;  <?= esc($companyCity !== '' ? $companyCity : 'N/A') ?></td>
    <td colspan="2" class="bookman">2b. &#4830;&#4757; / &#4781;&#4941;&#4616; &#4776;&#4720;&#4635; &nbsp;&nbsp; <?= esc($companySubcity !== '' ? $companySubcity : 'N/A') ?></td>
    <td colspan="5">5. &#4840;&#4877;&#4709;&#4653; &#4656;&#4709;&#4659;&#4706; &#4632;/&#4708;&#4725; &#4661;&#4637;</td>
    <td colspan="5" rowspan="2" valign="top" bgcolor="#dfdfdf"><div align="left">&#4840;&#4656;&#4752;&#4853; &#4673;&#4901;&#4653; (&#4616;&#4706;&#4654; &#4768;&#4872;&#4621;&#4877;&#4622;&#4725; &#4709;&#4731;)</div></td>
  </tr>
  <tr>
    <td colspan="2">2c. &#4808;&#4648;&#4851; <span class="bookman"><?= esc($companyWoreda !== '' ? $companyWoreda : '') ?></span></td>
    <td width="131" class="bookman">2d &#4672;&#4704;&#4620;/&#4872;&#4704;&#4652; &#4635;&#4741;&#4704;&#4653;            </td>
    <td width="96" class="bookman">2e. &#4840;&#4708;&#4725; &#4673;&#4901;&#4653;  <?= esc($companyHouseNumber !== '' ? $companyHouseNumber : '') ?></td>
    <td colspan="3" class="bookman">6. &#4840;&#4661;&#4621;&#4781; &#4673;&#4901;&#4653; <br><?= esc($companyTelephone !== '' ? $companyTelephone : '') ?>            </td>
    <td colspan="2">7. &#4840;&#4939;&#4781;&#4661; &#4673;&#4901;&#4653; <?= esc($companyFax !== '' ? $companyFax : '') ?> </td>
  </tr>

      

  </table>
 
<div align="center" class="tableheader"><strong>&#4781;&#4941;&#4621; 2.  &#4635;&#4661;&#4723;&#4808;&#4674;&#4843; &#4829;&#4653;&#4829;&#4653; &#4632;&#4648;&#4867;</strong></div>

<table border="3" width="100%" cellspacing="0" cellpadding="0" class="adminform">


  <tr>
    <td width="15">&#4608;) &#4720;.&#4673;</td>
    <td width="56">&#4616;) &#4840;&#4640;&#4651;&#4720;&#4763;&#4813; &#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; &#4632;&#4616;&#4843; &#4673;&#4901;&#4653; (TIN)</td>
    <td width="100">&#4624;) &#4840;&#4640;&#4651;&#4720;&#4763;&#4813; &#4661;&#4637;&#4961; &#4840;&#4768;&#4707;&#4725; &#4661;&#4637; &#4773;&#4755; &#4840;&#4768;&#4843;&#4725; &#4661;&#4637;</td>
    <td width="60">&#4632;) &#4840;&#4720;&#4672;&#4896;&#4648;&#4704;&#4725; &#4672;&#4757;</td>
    <td width="63">&#4640;) &#4848;&#4632;&#4808;&#4829; /&#4709;&#4653;/</td>
    <td width="74">&#4648;) &#4896;&#4677;&#4619;&#4619; &#4840;&#4725;&#4651;&#4757;&#4661;&#4950;&#4653;&#4725; &#4768;&#4704;&#4621; /&#4709;&#4653;/</td>
    <td width="60">&#4656;) &#4840;&#4661;&#4651; &#4877;&#4709;&#4653; &#4840;&#4634;&#4776;&#4936;&#4621;&#4704;&#4725; &#4768;&#4704;&#4621; /&#4709;&#4653;/</td>
    <td width="43">&#4664;) &#4840;&#4725;&#4653;&#4941; &#4656;&#4819;&#4725; &#4781;&#4941;&#4843; /&#4709;&#4653;/</td>
    <td width="50">&#4672;) &#4620;&#4622;&#4733; &#4901;&#4677;&#4635; &#4901;&#4677;&#4638;&#4733; /&#4709;&#4653;/</td>
    <td width="83">&#4704;) &#4896;&#4677;&#4619;&#4619; &#4877;&#4709;&#4653; &#4840;&#4634;&#4776;&#4936;&#4621;&#4704;&#4725; &#4872;&#4706; /&#4709;&#4653;/ (&#4640;+&#4664;+&#4672;+&#4704;)</td>
    <td width="40">&#4720;) &#4840;&#4661;&#4651; &#4877;&#4709;&#4653; /&#4709;&#4653;/</td>
    <td width="62">&#4728;) &#4840;&#4725;&#4637;&#4613;&#4653;&#4725; &#4840;&#4808;&#4906; &#4632;&#4875;&#4651;&#4725; &#4781;&#4941;&#4843; /&#4709;&#4653;/</td>
    <td width="56">&#4872;) &#4840;&#4720;&#4899;&#4651; &#4720;&#4776;&#4939;&#4845; /&#4709;&#4653;/</td>
    <td width="76">&#4840;&#4640;&#4651;&#4720;&#4763; &#4938;&#4653;&#4635;</td>
  </tr>
  
  
  

<?php
$i = 0;
$totalGross = 0.0;
$totalTax = 0.0;
$totalNet = 0.0;

$grandTotalGross = 0.0;
$grandTotalTax = 0.0;
$grandTotalNet = 0.0;

$detailsTotalGross = 0.0;
$detailsTotalTax = 0.0;
$detailsTotalNet = 0.0;

foreach ((array) ($sheets ?? []) as $idxForTotal => $sheetForTotal) {
    $gross = (float) ($sheetForTotal->gross_pay ?? 0);
    $tax = (float) ($sheetForTotal->income_tax ?? 0);
    $net = (float) ($sheetForTotal->net_pay ?? 0);

    $grandTotalGross += $gross;
    $grandTotalTax += $tax;
    $grandTotalNet += $net;

    $displayIndex = (int) $idxForTotal + 1;
    if ($displayIndex >= 5) {
        $detailsTotalGross += $gross;
        $detailsTotalTax += $tax;
        $detailsTotalNet += $net;
    }
}
?>

<?php foreach ((array) ($sheets ?? []) as $sheet): ?>
<?php
$i++;
$displayIndex = (int) $i;
if ($displayIndex > 4) {
    continue;
}
$employeeTin = (string) ($sheet->tin_number ?? '');
$employeeName = trim((string) (($sheet->first_name ?? '') . ' ' . ($sheet->last_name ?? '') . ' ' . ($sheet->grand_father_name ?? '')));
$employmentDate = (string) ($sheet->employment_date ?? '');
$basicSalary = (float) ($sheet->basic_salary ?? 0);
$transport = 0.0;
$otherAllowance = 0.0;
$deduction = 0.0;
$grossPay = (float) ($sheet->gross_pay ?? 0);
$incomeTax = (float) ($sheet->income_tax ?? 0);
$netPay = (float) ($sheet->net_pay ?? 0);
$totalGross += $grossPay;
$totalTax += $incomeTax;
$totalNet += $netPay;
?>
<tr style="padding-top: 0px;">
  <td class="bookman" style="text-align: center;"><?= (int) $displayIndex ?></td>
  <td class="bookman"  style="text-align: center;">

  <?= esc($employeeTin) ?>

  </td>
  <td class="bookman" style="font-size: 10px;">

<?= esc($employeeName !== '' ? $employeeName : 'N/A') ?>

  </td>
  <td class="bookman" style="text-align: center; min-width: 70px;">

  <?= esc($employmentDate) ?></td> 
   <td class="bookman" style="text-align: right;">

    <?= number_format($basicSalary, 2) ?>      

    </td>
  <td class="bookman" style="text-align: right;"><?= number_format($transport, 2) ?>  </td>
  <td></td>
  <td class="bookman" style="text-align: right;"><?= $otherAllowance > 0 ? number_format($otherAllowance, 2) : '' ?></td>
  <td class="bookman" style="text-align: right;"><?= $deduction > 0 ? number_format($deduction, 2) : '' ?></td>
  <td class="bookman" style="text-align: right;"><?= number_format($grossPay, 2) ?></td>
  <td class="bookman" style="text-align: right;"><?= number_format($incomeTax, 2) ?></td>
  <td></td>
  <td class="bookman" style="text-align: right;"><?= number_format($netPay, 2) ?></td>
  <td>&nbsp;</td>
  </tr>
<?php endforeach; ?>

<?php if ($i === 0): ?>
<tr>
  <td colspan="14" style="text-align: center; padding: 20px;">No employees found.</td>
</tr>
<?php endif; ?>
          

  <tr>
    <td colspan="9" rowspan="1"><div align="right">&#4768;&#4707;&#4650; &#4677;&#4926;&#4733; &#4963; &#4840;&#4632;&#4899; &#4853;&#4637;&#4653;</div></td>
    <td style="text-align: right; font-size: 11px;">

  <?= number_format((float) ($detailsTotalGross ?? 0), 2) ?>

  </td>

    <td style="text-align: right; font-size: 11px;">

      <?= number_format((float) ($detailsTotalTax ?? 0), 2) ?>  </td>
    <td>&nbsp;</td>
    <td style="text-align: right; font-size: 11px;"><span class="bookman">
      <?= number_format((float) ($detailsTotalNet ?? 0), 2) ?>    </span></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td colspan="9" ><div align="right">ድምር</div></td>
    <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800">
     <?= number_format((float) ($grandTotalGross ?? 0), 2) ?>
    </td>
    <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800">

      <?= number_format((float) ($grandTotalTax ?? 0), 2) ?>    </td>
    <td>&nbsp;</td>
    <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($grandTotalNet ?? 0), 2) ?></td>
    <td>&nbsp;</td>
  </tr>
  
</table>
<table width="100%">
  <td height="140"><strong>&#4781;&#4941;&#4621; 3 - &#4840;&#4808;&#4649; &#4840;&#4720;&#4896;&#4675;&#4616;&#4616; &#4610;&#4659;&#4709;</strong>

<table class="adminform" border="2" >
  <tr>
    <td width="48">10</td>
    <td width="215" style="font-size: 9px;">&#4704;&#4826;&#4613; &#4808;&#4653; &#4848;&#4632;&#4808;&#4829; &#4840;&#4634;&#4776;&#4936;&#4619;&#4728;&#4813; &#4840;&#4640;&#4651;&#4720;&#4766;&#4733; &#4709;&#4827;&#4725;</td>
    <td class="tableheader"><div align="center"><strong><?= count((array) ($sheets ?? [])) ?></strong></div></td>
  </tr>
  <tr>
    <td>20</td>
    <td style="font-size: 9px;">&#4840;&#4808;&#4649; &#4896;&#4677;&#4619;&#4619; &#4840;&#4661;&#4651; &#4877;&#4709;&#4653; &#4840;&#4634;&#4776;&#4936;&#4621;&#4704;&#4725; &#4872;&#4706; (&#4776;&#4619;&#4845; &#4779;&#4616;&#4813; &#4776;&#4640;&#4757;&#4896;&#4648;&#4837;</td>
    <td class="tableheader" style="font-size: 11px;"><div align="center"><strong>
    <?= number_format((float) ($grandTotalGross ?? 0), 2) ?>
  </div></td>
  
  </tr>
  <tr>
    <td>30</td>
    <td style="font-size: 9px;">&#4840;&#4808;&#4649; &#4896;&#4677;&#4619;&#4619; &#4632;&#4776;&#4936;&#4621; &#4843;&#4616;&#4704;&#4725; &#4840;&#4661;&#4651; &#4877;&#4709;&#4653; (&#4776;&#4619;&#4845; &#4779;&#4616;&#4813; &#4776;&#4640;&#4757;&#4896;&#4648;&#4837; (&#4720;))</td>
    <td class="tableheader" style="font-size: 12px;"><div align="center"><strong>

      <?= number_format((float) ($grandTotalTax ?? 0), 2) ?>     

      </strong></div></td>
</table>
 </td>
  <td >
<strong>&#4781;&#4941;&#4621; 4 - &#4704;&#4826;&#4613; &#4808;&#4653; &#4661;&#4651; &#4840;&#4616;&#4672;&#4673; &#4640;&#4651;&#4720;&#4766;&#4733; &#4829;&#4653;&#4829;&#4653; &#4632;&#4648;&#4867;</strong>
<table class="adminform" border="2">
  <tr>
    <td width="23">&#4720;.&#4673;</td>
    <td width="72" style="font-size: 9px;">&#4840;&#4640;&#4651;&#4720;&#4763;&#4813; &#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; &#4673;&#4901;&#4653;</td>
    <td width="131" class="bookman" style="font-size: 9px;"><div align="center">&#4840;&#4640;&#4651;&#4720;&#4763;&#4813; /&#4661;&#4637; &#4840;&#4768;&#4707;&#4725; &#4661;&#4637;&#4755; &#4840;&#4768;&#4843;&#4725; &#4661;&#4637;/</div></td>
  </tr>
  <tr>
    <td>1</td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td>2</td>
    <td></td>
    <td></td>
  </tr>
<tr>
    <td>3</td>
    <td></td>
    <td></td>
  </tr>
 
</table>
 </td>
 <td><strong>&#4616;&#4706;&#4654; &#4768;&#4872;&#4621;&#4877;&#4622;&#4725; &#4709;&#4731;</strong>

<table class="adminform" border="2"  >
  <tr bgcolor="#dfdfdf">
    <td width="110">&#4840;&#4720;&#4776;&#4936;&#4616;&#4704;&#4725; &#4672;&#4757;</td>
    <td width="162">&nbsp;</td>
  </tr>
  <tr bgcolor="#dfdfdf">
    <td>&#4840;&#4848;&#4648;&#4656;&#4765; &#4673;&#4901;&#4653;</td>
    <td></td>
  </tr>
  <tr bgcolor="#dfdfdf">
    <td>&#4840;&#4872;&#4757;&#4824;&#4709; &#4621;&#4781;</td>
    <td></td>
  </tr>
  <tr bgcolor="#dfdfdf">
    <td>&#4732;&#4781; &#4673;&#4901;&#4653;</td>
    <td></td>
  </tr>
  <tr bgcolor="#dfdfdf">
    <td>&#4840;&#4872;&#4757;&#4824;&#4709; &#4720;&#4672;&#4707;&#4845; &#4938;&#4653;&#4635;</td>
    <td></td>
  </tr>
</table>

 </td>
</tr>
</table>
<center><strong>&#4781;&#4941;&#4621; 5 - &#4840;&#4725;&#4781;&#4781;&#4616;&#4763;&#4752;&#4725; &#4635;&#4648;&#4875;&#4872;&#4907;</strong></center>
<table class="adminform" border="2" height="50" >
  <tr>
    <td width="37%" valign="top">&#4704;&#4619;&#4845; &#4840;&#4720;&#4872;&#4616;&#4928;&#4813; &#4635;&#4661;&#4723;&#4808;&#4674;&#4843;&#4755; &#4840;&#4720;&#4656;&#4896;&#4813; &#4632;&#4648;&#4867; &#4704;&#4633;&#4617; &#4840;&#4720;&#4638;&#4619;&#4755; &#4725;&#4781;&#4781;&#4616;&#4763; &#4632;&#4614;&#4753;&#4757; &#4768;&#4648;&#4875;&#4877;&#4899;&#4616;&#4609;&#4961;&#4961; &#4725;&#4781;&#4781;&#4616;&#4763; &#4843;&#4621;&#4614;&#4752; &#4632;&#4648;&#4867; &#4635;&#4677;&#4648;&#4709; &#4704;&#4877;&#4709;&#4653; &#4629;&#4878;&#4733;&#4637; &#4614;&#4752; &#4704;&#4808;&#4757;&#4864;&#4616;&#4763; &#4632;&#4677;&#4907; &#4629;&#4877; &#4840;&#4634;&#4843;&#4661;&#4672;&#4899; &#4632;&#4614;&#4753;&#4757; &#4773;&#4872;&#4752;&#4824;&#4707;&#4616;&#4609;&#4961;&#4961;</td>
    <td width="22%">&#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; / &#4613;&#4875;&#4810; &#4808;&#4778;&#4617; </br>
      &#4661;&#4637; _______________________</br>
&#4938;&#4653;&#4635; ______________________<br/>
 
  &#4672;&#4757; _______________________</td>
    <td width="11%">&#4635;&#4613;&#4720;&#4637;</td>
    <td width="30%">&#4840;&#4877;&#4709;&#4653; &#4707;&#4616;&#4661;&#4621;&#4899;&#4757; &#4661;&#4637; _______________________ <br/>&#4938;&#4653;&#4635; ___________________________________<br/>
    
   &#4672;&#4757; _____________________________________</td>
  </tr>
</table>

<small class="english" style="display: none; font-size: 9px;"><span class="right_spaced">Ethiopian Revenue and Customs Authority (as of 8--/5/2011)</span>
    ERCA Form ---- (P1/2011)  </small><br/>
    <small style="display: none; font-size: 9px;">ማሳሰቢያ፦ የሠራተኞችን ዝርዝር መሙያ ተጨማሪ ቦታ ካስፈለገዎት የተጨማሪ ማስታወቂያ ቅፁን ይጠቀሙ</small>

</div>

</body>