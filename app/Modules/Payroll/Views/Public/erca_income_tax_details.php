<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Income Tax Details - ERCA | Automating an Economy that Works</title>
<meta name="description" content="#"/>
<link href="favicon.ico" rel="shortcut icon" type="image/png">
<meta charset="utf-8">
<meta property="og:site_name" content="TaxPLUS"/>
<meta property="og:url" content="http://www.taxplus.online"/>
<meta property="og:title" content="#"/>
<meta property="og:image"  content="images/round_logo.png"/>
<meta property="og:description" content="Automating an Economy that Works"/>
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
<meta http-equiv="expires" content="Tue, 01 Jan 2020 1:00:00 GMT"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="">  
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="msapplication-config" content="none"/>
<link rel="canonical" href="https://www.taxplus.online"/>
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


<script>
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
font-size: 11px;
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
<td width="310" bgcolor="#dcdcdc" style="font-size: 14px;" ><center>ኢትዮጵያ ፌዴራላዊ ዲሞክራሲያዊ ሪፐብሊክ <br>
የኢትዮጵያ ገቢዎችና ጉምሩክ ባለስልጣን</center></td>
<td><h2 align="center" class="h_blue" style="font-size: 18px;">የሰንጠረዥ "ሀ" የስራ ግብር ክፍያ ማስታወቂያ ቅፅ (ለቀጣሪዎች)
</h2>
<p align="center" style="font-size: 14px;">(&#4840;&#4872;&#4706; &#4877;&#4709;&#4653; &#4768;&#4811;&#4869; &#4673;&#4901;&#4653; 286/1996 &#4773;&#4755; &#4872;&#4706; &#4877;&#4709;&#4653; &#4848;&#4757;&#4709; &#4673;&#4901;&#4653; 78/1994)</p></td>
<td width="70"><strong><img src="<?= base_url('assets/admin/img/erca/ercalogo.jpg') ?>" alt="" width="71" height="71" align="middle" /></strong></td>
</tr>
</table>
<div align="center" class="tableheader"><strong>&#4781;&#4941;&#4621; 1. &#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; &#4829;&#4653;&#4829;&#4653; &#4632;&#4648;&#4867;</strong></div>
<table border="3" cellspacing="0"class="adminform">

<tr>
<td width="227">1. የግብር ከፋይ ስም</td>
<td>3. &#4840;&#4877;&#4709;&#4653; &#4776;&#4939;&#4845; &#4632;&#4616;&#4843; &#4673;&#4901;&#4653;</td>
<td>4. &#4840;&#4877;&#4709;&#4653; &#4610;&#4659;&#4709; &#4673;&#4901;&#4653;</td>
<td colspan="2">8. &#4840;&#4781;&#4941;&#4843; &#4874;&#4828;</td>
<td width="76" rowspan="2"><div align="center">Page1 of 1</div></td>
</tr>
<tr >
<td class="bookman"><p><strong><?= esc($companyName !== '' ? $companyName : 'N/A') ?></strong></p></td>
<td class="bookman"><strong><?= esc($companyTin) ?></strong></td>
<td>&nbsp;</td>
<td width="119" class="bookman"><strong>
ወር:
<?= esc($periodMonthName) ?></strong></td>
<td width="80" class="bookman"><strong>ዓ.ም. <?= esc((string) $periodYear) ?></strong></td>
</tr>


</table>

<div align="center" class="tableheader"><strong>&#4781;&#4941;&#4621; 2.  &#4635;&#4661;&#4723;&#4808;&#4674;&#4843; &#4829;&#4653;&#4829;&#4653; &#4632;&#4648;&#4867;</strong></div>

<table border="3" width="100%" cellspacing="0" cellpadding="0" class="adminform" >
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
?>

<?php foreach ((array) ($sheets ?? []) as $sheet): ?>
<?php
$i++;
$displayIndex = (int) $i;
if ($displayIndex <= 4) {
    continue;
}
$tin = (string) ($sheet->tin_number ?? ($sheet->employee_code ?? ''));
$fullName = trim((string) (($sheet->first_name ?? '') . ' ' . ($sheet->last_name ?? '') . ' ' . ($sheet->grand_father_name ?? '')));
$hireDate = '';
$basicSalary = (float) ($sheet->basic_salary ?? 0);
$transport = 0.0;
$other = 0.0;
$deduction = 0.0;
$grossPay = (float) ($sheet->gross_pay ?? 0);
$incomeTax = (float) ($sheet->income_tax ?? 0);
$netPay = (float) ($sheet->net_pay ?? 0);
$totalGross += $grossPay;
$totalTax += $incomeTax;
$totalNet += $netPay;
?>
<tr>
<td class="bookman" style="text-align: center;"><?= (int) $displayIndex ?></td>
<td class="bookman"  style="text-align: center;"><?= esc($tin) ?></td>
<td class="bookman" style="font-size: 10px;">

<?= esc($fullName !== '' ? $fullName : 'N/A') ?>
</td>
<td class="bookman" style="text-align: center; font-size: 9.5px; width: 80px;"><?= esc($hireDate) ?></td> 
<td class="bookman" style="text-align: right;">
<?= number_format($basicSalary, 2) ?></td>
<td class="bookman" style="text-align: right;"> <?= number_format($transport, 2) ?> </td>
<td></td>
<td class="bookman" style="text-align: right;">



</td>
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
<td colspan="9" style="font-size: 13px; font-weight: 800" ><div align="right">&#4853;&#4637;&#4653;</div></td>

<td style="text-align: right; font-size: 12px;  font-weight: 800"  class="bookman">
<?= number_format((float) ($totalGross ?? 0), 2) ?>
</td>
<td style="text-align: right; font-size: 12px;  font-weight: 800"  class="bookman"><?= number_format((float) ($totalTax ?? 0), 2) ?>  </td>
<td>&nbsp;</td>
<td style="text-align: right; font-size: 12px;  font-weight: 800" class="bookman">
<?= number_format((float) ($totalNet ?? 0), 2) ?> </td>
<td>&nbsp;</td>
</tr>

</table>
</div>
<br/>
የግብር ከፋዩ / ሕጋዊ ወኪሉ ስም&nbsp;&nbsp;_____________________________________&nbsp;&nbsp;ፊርማ&nbsp; ______________________________&nbsp;&nbsp;ቀን&nbsp; _________________________
</body>
</html>