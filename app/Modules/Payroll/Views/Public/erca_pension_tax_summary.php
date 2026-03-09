<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<title>Pension Tax Summary - ERCA | Automating an Economy that Works</title>
<meta name="description" content="TAX+ is designed for handling all tax issues with one-click. With TAX+, you can easily build and print tax related activities from any device that has access to the web.You can handle your Payroll Sheets, Income Tax, Pension Tax, Overtime, VAT Declarations and VAT payments, Withholding Tax, Employee details, Organization details and even can view tax law locally on the web."/>
<link href="assets/images/favicon-v2.png" rel="shortcut icon" type="image/png">

<meta charset="utf-8">
<meta property="og:site_name" content="TaxPLUS"/>
<meta property="og:url" content="http://www.taxplus.online"/>
<meta property="og:title" content="TaxPLUS&nbsp;|&nbsp;Automating an Economy that Works |&nbsp; Amlion Systems Developers"/>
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
<meta name="csrf-token" content="">    <meta http-equiv="X-UA-Compatible" content="IE=edge">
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
$companyFax = (string) ($company->fax ?? '');

$periodMonth = (int) ($period->period_month ?? 0);
$periodYear = (int) ($period->period_year ?? 0);
$periodMonthName = $periodMonth >= 1 && $periodMonth <= 12
    ? strtoupper(date('F', mktime(0, 0, 0, $periodMonth, 1)))
    : '';

$employeeCount = is_array($sheets ?? null) ? count($sheets) : count((array) ($sheets ?? []));
?>

<button type="button" class="btn btn-danger btn-sm" name="print" id="printButton" onClick="printpage()"><i class="fa fa-print"></i> PRINT</button>
&nbsp;&nbsp;

<button id="payrollsheet" type="button" onClick="javascript:location.href='<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id) . $branchQuery : '#' ?>';" class="btn btn-primary btn-sm"><i class="fa fa-pay"></i> PAYROLL SHEET <span class="badge" style="background:#fff; color:#337ab7; margin-left:6px;"><?= (int) $employeeCount ?></span></button>
&nbsp;&nbsp;

<div class="btn-group" id='ercaforms'>
<button type="button" class="btn btn-light btn-sm dropdown-toggle" data-toggle="dropdown" >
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
    <td width="80" class="bookman" style="font-size: 9px;"><div align="center">ሠ) የወር ደመወዝ /ብር/</div></td>
    <td width="70" class="bookman" style="font-size: 9px;"><div align="center">ረ) የሰራተኛው መዋጮ መጠን <br>/መቶኛ/</div></td>
    <td width="80" class="bookman" style="font-size: 9px;"><div align="center">ሰ) የሰራተኛው መዋጮ መጠን</div></td>
    <td width="70" class="bookman" style="font-size: 9px;"><div align="center">ሸ) የአሰሪው መዋጮ መጠን <br>/መቶኛ/</div></td>
    <td width="80" class="bookman" style="font-size: 9px;"><div align="center">ቀ) የአሰሪው መዋጮ መጠን</div></td>
    <td width="80" class="bookman" style="font-size: 9px;"><div align="center">በ) በአሰሪው የሚገባ ጥቅል መዋጮ</div></td>
 </tr>

<?php
$i = 0;
$totalBasicSalary = 0.0;
$totalEmployee = 0.0;
$totalEmployer = 0.0;
$totalPension = 0.0;

$detailsTotalBasicSalary = 0.0;
$detailsTotalEmployee = 0.0;
$detailsTotalEmployer = 0.0;
$detailsTotalPension = 0.0;

foreach ((array) ($sheets ?? []) as $idxForTotal => $sheetForTotal) {
    $basicSalary = (float) ($sheetForTotal->basic_salary ?? 0);
    $empAmount = (float) ($sheetForTotal->pension_employee_amount ?? 0);
    $emprAmount = (float) ($sheetForTotal->pension_employer_amount ?? 0);
    $rowTotal = $empAmount + $emprAmount;

    $totalBasicSalary += $basicSalary;
    $totalEmployee += $empAmount;
    $totalEmployer += $emprAmount;
    $totalPension += $rowTotal;

    $displayIndex = (int) $idxForTotal + 1;
    if ($displayIndex >= 5) {
        $detailsTotalBasicSalary += $basicSalary;
        $detailsTotalEmployee += $empAmount;
        $detailsTotalEmployer += $emprAmount;
        $detailsTotalPension += $rowTotal;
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
$empRate = (float) ($sheet->pension_employee_rate ?? 0);
$empAmount = (float) ($sheet->pension_employee_amount ?? 0);
$emprRate = (float) ($sheet->pension_employer_rate ?? 0);
$emprAmount = (float) ($sheet->pension_employer_amount ?? 0);
$rowTotal = $empAmount + $emprAmount;
?>
<tr style="padding-top: 0px;">
  <td class="bookman" style="text-align: center;"><?= (int) $displayIndex ?></td>
  <td class="bookman" style="text-align: center;"><?= esc($employeeTin) ?></td>
  <td class="bookman" style="font-size: 10px;">
<?= esc($employeeName !== '' ? $employeeName : 'N/A') ?>
  </td>
  <td class="bookman" style="text-align: center; min-width: 70px;">
  <?= esc($employmentDate) ?></td> 
  <td class="bookman" style="text-align: right;"><?= number_format($basicSalary, 2) ?></td>
  <td class="bookman" style="text-align: right;"><?= number_format($empRate, 2) ?>%</td>
  <td class="bookman" style="text-align: right;"><?= number_format($empAmount, 2) ?></td>
  <td class="bookman" style="text-align: right;"><?= number_format($emprRate, 2) ?>%</td>
  <td class="bookman" style="text-align: right;"><?= number_format($emprAmount, 2) ?></td>
  <td class="bookman" style="text-align: right;"><?= number_format($rowTotal, 2) ?></td>
</tr>
<?php endforeach; ?>

<?php if ($i === 0): ?>
<tr>
  <td colspan="10" style="text-align: center; padding: 20px;">No employees found.</td>
</tr>
<?php endif; ?>

<tr>
  <td colspan="4" style="font-size: 13px; font-weight: 800"><div align="right">&#4768;&#4707;&#4650; &#4677;&#4926;&#4733; &#4963; &#4840;&#4632;&#4899; &#4853;&#4637;&#4653;</div></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($detailsTotalBasicSalary ?? 0), 2) ?></td>
  <td></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($detailsTotalEmployee ?? 0), 2) ?></td>
  <td></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($detailsTotalEmployer ?? 0), 2) ?></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($detailsTotalPension ?? 0), 2) ?></td>
</tr>

<tr>
  <td colspan="4" style="font-size: 13px; font-weight: 800"><div align="right">ድምር</div></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($totalBasicSalary ?? 0), 2) ?></td>
  <td></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($totalEmployee ?? 0), 2) ?></td>
  <td></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($totalEmployer ?? 0), 2) ?></td>
  <td class="bookman" style="text-align: right; font-size: 11px; font-weight: 800"><?= number_format((float) ($totalPension ?? 0), 2) ?></td>
</tr>

</table>

</div>

<br>

<table border="0" width="100%" cellspacing="0" cellpadding="0">
<tr>
<td width="50%" valign="top" style="padding-right: 8px;">

<div class="tableheader"><strong>ክፍል 3 - የወሩ የተጠቃለለ ሂሳብ</strong></div>

<table border="3" width="100%" cellspacing="0" cellpadding="3" class="adminform">
  <tr>
    <td colspan="2" class="bookman" style="font-size: 11px; font-weight: 700;">በዚህ ወር ደመወዝ የሚከፈላቸው የሠራተኞች ብዛት</td>
    <td class="bookman" style="text-align: right; font-weight: 800;"><?= (int) ($employeeCount ?? 0) ?></td>
  </tr>
  <tr>
    <td width="35" class="bookman" style="text-align: center; font-weight: 700;">20</td>
    <td class="bookman" style="font-size: 11px;">የወሩ ጠቅላላ የሠራተኞች ደመወዝ (ከላይ ካለው ከሠንጠረዥ (ሠ))</td>
    <td width="120" class="bookman" style="text-align: right; font-weight: 800;"><?= number_format((float) ($totalBasicSalary ?? 0), 2) ?></td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center; font-weight: 700;">30</td>
    <td class="bookman" style="font-size: 11px;">የወሩ ጠቅላላ የሠራተኞች መዋጮ መጠን (ከላይ ካለው ከሠንጠረዥ (ሰ))</td>
    <td class="bookman" style="text-align: right; font-weight: 800;"><?= number_format((float) ($totalEmployee ?? 0), 2) ?></td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center; font-weight: 700;">40</td>
    <td class="bookman" style="font-size: 11px;">የወሩ ጠቅላላ የአሰሪው መዋጮ መጠን (ከላይ ካለው ከሠንጠረዥ (ቀ))</td>
    <td class="bookman" style="text-align: right; font-weight: 800;"><?= number_format((float) ($totalEmployer ?? 0), 2) ?></td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center; font-weight: 700;">50</td>
    <td class="bookman" style="font-size: 11px;">የወሩ ጠቅላላ ጥቅል መዋጮ መጠን (ከላይ ካለው ከሠንጠረዥ (በ))</td>
    <td class="bookman" style="text-align: right; font-weight: 800;"><?= number_format((float) ($totalPension ?? 0), 2) ?></td>
  </tr>
</table>

</td>
<td width="50%" valign="top" style="padding-left: 8px;">

<div class="tableheader"><strong>ክፍል 4 - በዚህ ወር ስራ የለቀቁ ሠራተኞች ዝርዝር መረጃ</strong></div>

<table border="0" width="100%" cellspacing="0" cellpadding="0">
<tr>
<td width="60%" valign="top" style="padding-right: 6px;">

<table border="3" width="100%" cellspacing="0" cellpadding="2" class="adminform">
  <tr>
    <td width="30" class="bookman" style="font-weight: 700; text-align: center;">ተ.ቁ</td>
    <td width="140" class="bookman" style="font-weight: 700;">የሠራተኛው የግብር ከፋይ ቁጥር</td>
    <td class="bookman" style="font-weight: 700;">የሠራተኛው /ስም የአባት ስምና የአያት ስም/</td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center;">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center;">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center;">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" style="text-align: center;">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
    <td class="bookman">&nbsp;</td>
  </tr>
</table>

</td>
<td width="40%" valign="top" style="padding-left: 6px;">

<div class="tableheader"><strong>ለቢሮ አገልግሎት ብቻ</strong></div>

<table border="3" width="100%" cellspacing="0" cellpadding="2" class="adminform">
  <tr>
    <td width="55%" class="bookman" bgcolor="#dfdfdf">የተከፈለበት ቀን</td>
    <td width="45%" class="bookman" bgcolor="#dfdfdf">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" bgcolor="#dfdfdf">የደረሰኝ ቁጥር</td>
    <td class="bookman" bgcolor="#dfdfdf">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" bgcolor="#dfdfdf">የገንዘብ ልክ</td>
    <td class="bookman" bgcolor="#dfdfdf">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" bgcolor="#dfdfdf">ቼክ ቁጥር</td>
    <td class="bookman" bgcolor="#dfdfdf">&nbsp;</td>
  </tr>
  <tr>
    <td class="bookman" bgcolor="#dfdfdf">የገንዘብ ተቀባይ ፊርማ</td>
    <td class="bookman" bgcolor="#dfdfdf">&nbsp;</td>
  </tr>
</table>

</td>
</tr>
</table>

</td>
</tr>
</table>

<br>

<div class="tableheader"><strong>ክፍል 5 - የትክክለኛነት ማረጋገጫ</strong></div>

<table border="3" width="100%" cellspacing="0" cellpadding="6" class="adminform">
  <tr>
    <td width="55%" valign="top" class="bookman" style="font-size: 11px;">
      በላይ የተገለፀው ማስታወቂያና የተሰጠው መረጃ በሙሉ የተሞላና ትክክለኛ መሆኑን አረጋግጣለሁ፡፡ ትክክለኛ ያልሆነ መረጃ ማቅረብ በግብር ሕጎችም ሆነ በወንጀለኛ መቅጫ ሕግ የሚያስቀጣ መሆኑን እገነዘባለሁ፡፡
      <br><br>
      ማሳሰቢያ፦ የሠራተኞችን ዝርዝር መሙያ ተጨማሪ ቦታ ካስፈለገዎት የተጨማሪ ማስታወቂያ ቅፁን ይጠቀሙ
    </td>
    <td width="25%" valign="top" class="bookman" style="font-size: 11px;">
      የግብር ከፋዩ/ሕጋዊ ወኪሉ<br>
      ስም ________________________<br><br>
      ፊርማ_______________________<br><br>
      ቀን_________________________
    </td>
    <td width="10%" valign="top" class="bookman" style="font-size: 11px; text-align: center;">ማህተም</td>
    <td width="20%" valign="top" class="bookman" style="font-size: 11px;">
      የግብር ባለሥልጣን<br>
      ስም_______________________<br><br>
      ፊርማ_______________________<br><br>
      ቀን_________________________
    </td>
  </tr>
</table>

<div class="bookman" style="font-size: 10px; margin-top: 10px;">
Ethiopian Revenue and Customs Authority (as of 8--/5/2011) ERCA Form ---- (P1/2011)
<br>
ማሳሰቢያ፦ የሠራተኞችን ዝርዝር መሙያ ተጨማሪ ቦታ ካስፈለገዎት የተጨማሪ ማስታወቂያ ቅፁን ይጠቀሙ
</div>

</body>
</html>
