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
<h6 class="card-title">Proformas<br/>
<span class="card-subtitle font-weight-light text-muted text-xs">Past 7 days</span>  
<br/>
<span class="h2">
42M
</span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title">Proformas<br/>
<span class="card-subtitle font-weight-light text-muted text-xs">Past 7 days</span> 
<br/>
<span class="h2">
65M
</span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title">Proformas<br/>
<span class="card-subtitle font-weight-light text-xs">Past 1 hour</span> 
<br/>
<span class="h2">
125M
</span>
</h6>
</div>
</div>
</div>
</div>





<div class="row">


<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_regions') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>

</x-admin-box>

</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_regions') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_column_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>

</div>



<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_tractors') ?></h5>
<div id="top_customer_lead_interest_by_tractors_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_implements') ?></h5>
<div id="top_customer_lead_interest_by_implements_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>


<div class="col-12 col-md-6">
    <x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_tractors') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_customer_lead_interest_by_tractors_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>

<!--  -->
<div class="col-12 col-md-6">
    <x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_implements') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_customer_lead_interest_by_implements_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>

<div class="col-12 col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_sales_agent') ?></h5>
<div id="clients_by_sales_agent_div" style="width: 100%; min-height: 450px; "></div>                        
</x-admin-box>
</div>

<div class="col-12 col-md-6">
<x-admin-box>

<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.customer_status_follow_up_by_sales_agent') ?> <small class="text-secondary">(<?= lang('Reports.labelPast3Months') ?>)</small></h5>    
<div id="customer_status_follow_up_by_sales_agent_stacked_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div> 






</div>   

<?php $this->endSection() ?>