<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<title>Pension Tax Details - ERCA | Automating an Economy that Works</title>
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
<td><h2 align="center" class="h_blue" style="font-size: 18px;">የሰንጠረዥ "ሀ" የጡረታ መዋጮ ክፍያ ማስታወቂያ ቅፅ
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
<td width="80" class="bookman" style="font-size: 9px;"><div align="center">ሠ) የወር ደመወዝ /ብር/</div></td>
<td width="70" class="bookman" style="font-size: 9px;"><div align="center">ረ) የሰራተኛው መዋጮ መጠን <br>/መቶኛ/</div></td>
<td width="80" class="bookman" style="font-size: 9px;"><div align="center">ሰ) የሰራተኛው መዋጮ መጠን</div></td>
<td width="70" class="bookman" style="font-size: 9px;"><div align="center">ሸ) የአሰሪው መዋጮ መጠን <br>/መቶኛ/</div></td>
<td width="80" class="bookman" style="font-size: 9px;"><div align="center">ቀ) የአሰሪው መዋጮ መጠን</div></td>
<td width="80" class="bookman" style="font-size: 9px;"><div align="center">በ) በአሰሪው የሚገባ ጥቅል መዋጮ</div></td>
</tr>

<?php
$i = 0;
$totalEmployee = 0.0;
$totalEmployer = 0.0;
$totalPension = 0.0;
?>

<?php foreach ((array) ($sheets ?? []) as $sheet): ?>
<?php
$i++;
$displayIndex = (int) $i;
if ($displayIndex <= 4) {
    continue;
}
$employeeTin = (string) ($sheet->tin_number ?? '');
$employeeName = trim((string) (($sheet->first_name ?? '') . ' ' . ($sheet->last_name ?? '') . ' ' . ($sheet->grand_father_name ?? '')));
$employmentDate = (string) ($sheet->employment_date ?? '');
$basicSalary = (float) ($sheet->basic_salary ?? 0);
$empRate = (float) ($sheet->pension_employee_rate ?? 0);
$empAmount = (float) ($sheet->pension_employee_amount ?? 0);
$emprRate = (float) ($sheet->pension_employer_rate ?? 0);
$emprAmount = (float) ($sheet->pension_employer_amount ?? 0);
$rowTotal = $empAmount + $emprAmount;
$totalEmployee += $empAmount;
$totalEmployer += $emprAmount;
$totalPension += $rowTotal;
?>
<tr>
<td class="bookman" style="text-align: center;"><?= (int) $displayIndex ?></td>
<td class="bookman"  style="text-align: center;"><?= esc($employeeTin) ?></td>
<td class="bookman" style="font-size: 10px;">

<?= esc($employeeName !== '' ? $employeeName : 'N/A') ?>
</td>
<td class="bookman" style="text-align: center; font-size: 9.5px; width: 80px;"><?= esc($employmentDate) ?></td> 
<td class="bookman" style="text-align: right;"><?= number_format($basicSalary, 2) ?></td>
<td class="bookman" style="text-align: right;"> <?= number_format($empRate, 2) ?>% </td>
<td class="bookman" style="text-align: right;"> <?= number_format($empAmount, 2) ?> </td>
<td class="bookman" style="text-align: right;"> <?= number_format($emprRate, 2) ?>% </td>
<td class="bookman" style="text-align: right;"> <?= number_format($emprAmount, 2) ?> </td>
<td class="bookman" style="text-align: right;"> <?= number_format($rowTotal, 2) ?> </td>
</tr>
<?php endforeach; ?>

<?php if ($i === 0): ?>
<tr>
<td colspan="10" style="text-align: center; padding: 20px;">No employees found.</td>
</tr>
<?php endif; ?>

<tr>
<td colspan="5" style="font-size: 13px; font-weight: 800" ><div align="right">ድምር</div></td>

<td></td>
<td style="text-align: right; font-size: 12px;  font-weight: 800"  class="bookman"><?= number_format((float) ($totalEmployee ?? 0), 2) ?></td>
<td>&nbsp;</td>
<td style="text-align: right; font-size: 12px;  font-weight: 800"  class="bookman"><?= number_format((float) ($totalEmployer ?? 0), 2) ?>  </td>
<td style="text-align: right; font-size: 12px;  font-weight: 800" class="bookman"><?= number_format((float) ($totalPension ?? 0), 2) ?></td>
</tr>

</table>
</div>
<br/>
የግብር ከፋዩ / ሕጋዊ ወኪሉ ስም&nbsp;&nbsp;_____________________________________&nbsp;&nbsp;ፊርማ&nbsp; ______________________________&nbsp;&nbsp;ቀን&nbsp; _________________________
</body>
</html>
