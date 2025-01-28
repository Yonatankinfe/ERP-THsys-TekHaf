<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<?php $this->section('scripts') ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<?php $this->endSection() ?>

<x-page-head>
<div class="row">
<div class="col">
<h2><?= lang('FinancialDocumentsReports.quoteName') ?></h2>
</div>
</div>
</x-page-head>

<div class="row mb-3">

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocumentsReports.quoteTitle') ?><br/>
<span class="card-subtitle font-weight-light text-xs"><?= lang('FinancialDocumentsReports.labelPast7Days') ?></span>
<br/>
<span class="h2">
55 | 42M
</span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocumentsReports.quoteTitle') ?><br/>
<span class="card-subtitle font-weight-light text-xs"><?= lang('FinancialDocumentsReports.labelPast30Days') ?></span> 
<br/>
<span class="h2">
70 | 65M
</span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocumentsReports.quoteTitle') ?><br/>
<span class="card-subtitle font-weight-light text-xs"><?= lang('FinancialDocumentsReports.labelPast90Days') ?></span> 
<br/>
<span class="h2">
90 | 125M
</span>
</h6>
</div>
</div>
</div>

</div>

<div class="row">

<div class="col-md-12">
<x-admin-box>
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesByAmountOverTime') ?> (<?= lang('FinancialDocumentsReports.labelPast3Months') ?>)</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="proforma_invoices_by_amount_overtime_line_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.topPerformingProductsByRevenuePotential') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_performing_products_by_revenue_potential_column_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesGeneratedInEachRegion') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="proforma_invoices_generated_in_each_region_column_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesGeneratedPerUser') ?></h5>
<div id="proforma_invoices_generated_per_user_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.monthlyComparisonsOfProformaInvoiceGeneration') ?></h5>
<div id="monthly_comparisons_of_proforma_invoice_generation_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>


</div>   

<?php $this->endSection() ?>