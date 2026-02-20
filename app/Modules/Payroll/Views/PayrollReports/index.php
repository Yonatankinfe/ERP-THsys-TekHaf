<?php 

$this->extend('master') 
?>

<?php $this->section('main') ?>
<style>
.analytics-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.analytics-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}

.stat-card {
    border-left: 4px solid;
    background: #fff;
}

.stat-card.gross-pay { border-left-color: #ffffffff; }
.stat-card.employees { border-left-color: #ffffffff; }
.stat-card.net-pay { border-left-color: #ffffffff; }
.stat-card.deductions { border-left-color: #ffffffff; }

.stat-card .icon-wrapper {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
}
.stat-card.gross-pay .icon-wrapper { background: #34d399; }  /* Mint Green */
.stat-card.employees .icon-wrapper { background: #60a5fa; }  /* Sky Blue */
.stat-card.net-pay .icon-wrapper { background: #fbbf24; }    /* Sun Yellow */
.stat-card.deductions .icon-wrapper { background: #f87171; } /* Coral Red */
.chart-container {
    position: relative;
    height: 100%;
    min-height: 260px;
}

.large-chart-container {
    position: relative;
    height: 100%;
    min-height: 320px;
}

.metric-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
}

.metric-label {
    font-size: 0.875rem;
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.period-btn {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 10px 20px;
    background: white;
    transition: all 0.3s ease;
    font-weight: 600;
}



.period-btn.active {
    border-color: #007bff;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.date-range-display {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 8px;
    padding: 15px 20px;
    font-weight: 600;
    color: #495057;
}

.chart-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

/* Enhanced chart tooltips */
.chartjs-tooltip {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 0, 0, 0.1) !important;
    border-radius: 8px !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    padding: 12px !important;
}

.quick-range-btn {
    height: 38px;
    white-space: nowrap;
}

.quick-range-btn.active {
    background-color: #212529;
    border-color: #212529;
    color: #fff;
}
</style>


    <x-page-head>
        <div class="row">
            <div class="col d-flex align-items-center">
                <div>
                    <h2 class="mb-0" style="line-height: 38px;"><?= lang('PayrollReports.dashboardTitle') ?></h2>
                </div>
            </div>
            <div class="col-auto">
                <form id="payrollReportsFilterForm">
                    <div class="d-flex align-items-center gap-2" style="height: 38px;">
                        <button type="button" class="btn btn-outline-secondary quick-range-btn" id="quickRangeLastMonth">
                            <?= lang('PayrollReports.lastMonth') ?>
                        </button>
                        <button type="button" class="btn btn-outline-secondary quick-range-btn active" id="quickRangeThreeMonths">
                            <?= lang('PayrollReports.threeMonths') ?>
                        </button>
                        <div class="input-group" style="width: auto;">
                            <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                            <input
                                type="text"
                                class="form-control flatpickr-input"
                                name="start_date"
                                id="start_date"
                                required
                                value="<?= date('Y-m-d', strtotime('-3 months')) ?>"
                                style="width: 120px;"
                                readonly="readonly"
                            >
                            <span class="input-group-text">to</span>
                            <input
                                type="text"
                                class="form-control flatpickr-input"
                                name="end_date"
                                id="end_date"
                                required
                                value="<?= date('Y-m-d') ?>"
                                style="width: 120px;"
                                readonly="readonly"
                            >
                            <button type="submit" class="btn btn-primary" style="white-space: nowrap; height: 38px;">
                                <i class="fa-solid fa-chart-line"></i>
                                <?= lang('DocumentsReports.generateReport') ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-page-head>

    <!-- Summary Cards -->
    <div class="row mb-3">
        <div class="col-12 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('PayrollReports.totalGrossPay') ?><br/><br/>
                        <span class="h2" id="totalGrossPay"><?= lang('PayrollReports.loading') ?></span>
                    </h6>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('PayrollReports.employeesPaid') ?><br/><br/>
                        <span class="h2" id="totalEmployees"><?= lang('PayrollReports.loading') ?></span>
                    </h6>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('PayrollReports.averageNetPay') ?><br/><br/>
                        <span class="h2" id="avgNetPay"><?= lang('PayrollReports.loading') ?></span>
                    </h6>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('PayrollReports.totalDeductions') ?><br/><br/>
                        <span class="h2" id="totalDeductions"><?= lang('PayrollReports.loading') ?></span>
                    </h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="row">
        <!-- Gross Pay Trend Chart -->
        <div class="col-12 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-line fa-fw me-1"></i>
                    <?= lang('PayrollReports.grossPayTrendTitle') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="grossPayTrendChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

        <!-- Branch Analysis -->
        <div class="col-md-6 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-column fa-fw me-1"></i>
                    <?= lang('PayrollReports.payrollByBranchTitle') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="branchAnalysisChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

        <!-- Department Analysis -->
        <div class="col-md-6 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-column fa-fw me-1"></i>
                    <?= lang('PayrollReports.payrollByDeptTitle') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="departmentAnalysisChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

        <!-- Benefits Analysis -->
        <div class="col-md-6 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-column fa-fw me-1"></i>
                    <?= lang('PayrollReports.benefitsDistribution') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="benefitsAnalysisChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

        <!-- Tax Analysis -->
        <div class="col-md-6 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-column fa-fw me-1"></i>
                    <?= lang('PayrollReports.taxPensionDeductions') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="taxAnalysisChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

        <!-- Absenteeism Analysis -->
        <div class="col-md-6 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-column fa-fw me-1"></i>
                    <?= lang('PayrollReports.absenteeismByBranch') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="absenteeismAnalysisChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

        <!-- Overtime Analysis -->
        <div class="col-md-6 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-line fa-fw me-1"></i>
                    <?= lang('PayrollReports.overtimeTrends') ?>
                </h5>
                <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                        <div style="min-height: 450px; width: 100%;">
                            <div id="overtimeAnalysisChart" style="min-height: 450px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>

 
    </div>

    <!-- Salary Range Distribution Table -->
    <div class="row">
        <div class="col-12 mb-3">
            <x-admin-box>
                <h5>
                    <i class="fas fa-chart-column fa-fw me-1"></i>
                    <?= lang('PayrollReports.salaryRangeDistribution') ?>
                    <span class="badge bg-success" id="totalEmployeesCount"><?= lang('PayrollReports.loading') ?></span>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover table-sm" id="salaryDistributionTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 25%;"><?= lang('PayrollReports.salaryRangeHeader') ?></th>
                                <th class="text-center" style="width: 15%;"><?= lang('PayrollReports.employeesHeader') ?></th>
                                <th class="text-center" style="width: 15%;"><?= lang('PayrollReports.percentageHeader') ?></th>
                                <th class="text-end" style="width: 20%;"><?= lang('PayrollReports.averageSalaryHeader') ?></th>
                                <th style="width: 25%;"><?= lang('PayrollReports.distributionHeader') ?></th>
                            </tr>
                        </thead>
                        <tbody id="salaryDistributionBody">
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden"><?= lang('PayrollReports.loading') ?></span>
                                    </div>
                                    <p class="mt-2 text-muted"><?= lang('PayrollReports.loadingSalaryDistribution') ?></p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </x-admin-box>
        </div>
    </div>


<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
const analyticsData = {
    baseUrl: '<?= site_url(ADMIN_AREA . '/payroll/reports/analytics') ?>',
    currentMonths: 3, // Default to 3 months
    startDate: '<?= date('Y-m-d', strtotime('-3 months')) ?>',
    endDate: '<?= date('Y-m-d') ?>'
};

// Unified color palettes inspired by Google Charts defaults
const colorPalettes = {
    // Strong colors for primary series
    vibrant: [
        'rgba(51, 102, 204, 0.9)',   
        'rgba(220, 57, 18, 0.9)',    
        'rgba(255, 153, 0, 0.9)',    
        'rgba(16, 150, 24, 0.9)',    
        'rgba(153, 0, 153, 0.9)',    
        'rgba(0, 153, 198, 0.9)',    
        'rgba(221, 68, 119, 0.9)',   
        'rgba(102, 170, 0, 0.9)',    
        'rgba(184, 46, 46, 0.9)',    
        'rgba(49, 99, 149, 0.9)'     
    ],
    // Softer versions for secondary charts
    pastel: [
        'rgba(51, 102, 204, 0.3)',   
        'rgba(220, 57, 18, 0.3)',    
        'rgba(255, 153, 0, 0.3)',    
        'rgba(16, 150, 24, 0.3)',    
        'rgba(153, 0, 153, 0.3)',    
        'rgba(0, 153, 198, 0.3)',    
        'rgba(221, 68, 119, 0.3)',   
        'rgba(102, 170, 0, 0.3)',    
        'rgba(184, 46, 46, 0.3)',    
        'rgba(49, 99, 149, 0.3)'     
    ],
    // Professional flat colors for bar charts
    professional: [
        'rgba(51, 102, 204, 0.9)',
        'rgba(220, 57, 18, 0.9)', 
        'rgba(255, 153, 0, 0.9)', 
        'rgba(16, 150, 24, 0.9)', 
        'rgba(153, 0, 153, 0.9)', 
        'rgba(0, 153, 198, 0.9)', 
        'rgba(221, 68, 119, 0.9)',
        'rgba(102, 170, 0, 0.9)', 
        'rgba(184, 46, 46, 0.9)', 
        'rgba(49, 99, 149, 0.9)'  
    ]
};

let googleChartsLoaded = false;
let fpStartDate = null;
let fpEndDate = null;

// Unified text styles for charts
const chartTextStyle = {
    fontSize: 11,
    color: '#6c757d'
};

const chartLegendTextStyle = {
    fontSize: 11,
    color: '#343a40'
};

document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    if (typeof flatpickr !== 'undefined') {
        fpStartDate = flatpickr("#start_date", {
            enableTime: false,
            dateFormat: "Y-m-d",
        });
        fpEndDate = flatpickr("#end_date", {
            enableTime: false,
            dateFormat: "Y-m-d",
        });
    }

    const setRangeAndReload = function(months) {
        const btnLastMonth = document.getElementById('quickRangeLastMonth');
        const btnThreeMonths = document.getElementById('quickRangeThreeMonths');
        if (btnLastMonth && btnThreeMonths) {
            btnLastMonth.classList.toggle('active', months === 1);
            btnThreeMonths.classList.toggle('active', months === 3);
        }

        const end = new Date();
        const start = new Date();
        start.setMonth(start.getMonth() - months);

        const endStr = end.toISOString().split('T')[0];
        const startStr = start.toISOString().split('T')[0];

        if (fpStartDate) {
            fpStartDate.setDate(startStr, true);
        } else {
            document.getElementById('start_date').value = startStr;
        }

        if (fpEndDate) {
            fpEndDate.setDate(endStr, true);
        } else {
            document.getElementById('end_date').value = endStr;
        }

        analyticsData.startDate = startStr;
        analyticsData.endDate = endStr;
        analyticsData.currentMonths = months;

        loadAllCharts();
    };

    const lastMonthBtn = document.getElementById('quickRangeLastMonth');
    if (lastMonthBtn) {
        lastMonthBtn.addEventListener('click', function() {
            setRangeAndReload(1);
        });
    }

    const threeMonthsBtn = document.getElementById('quickRangeThreeMonths');
    if (threeMonthsBtn) {
        threeMonthsBtn.addEventListener('click', function() {
            setRangeAndReload(3);
        });
    }

    if (window.google && google.charts) {
        google.charts.load('current', { packages: ['corechart'] });
        google.charts.setOnLoadCallback(function () {
            googleChartsLoaded = true;
            loadAllCharts();
        });
    }

    document.getElementById('payrollReportsFilterForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        
        if (!startDate || !endDate) {
            alert('Please select both start and end dates');
            return;
        }
        
        if (new Date(startDate) > new Date(endDate)) {
            alert('Start date cannot be after end date');
            return;
        }
        
        analyticsData.startDate = startDate;
        analyticsData.endDate = endDate;
        analyticsData.currentMonths = null; 
        
        updateDateRangeDisplay();
        loadAllCharts();
    });
});

function calculateStartDate(months) {
    const date = new Date();
    date.setMonth(date.getMonth() - parseInt(months));
    return date.toISOString().split('T')[0];
}

function updateDateRangeDisplay() {
    const start = new Date(analyticsData.startDate);
    const end = new Date(analyticsData.endDate);
    
    const display = `${formatDate(start)} - ${formatDate(end)}`;
    const el = document.getElementById('currentRangeDisplay');
    if (el) {
        el.textContent = display;
    }
}

function formatDate(date) {
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric' 
    });
}

function loadAllCharts() {
    if (!googleChartsLoaded) {
        return;
    }
    loadSummaryCards();
    loadGrossPayTrend();
    loadBranchAnalysis();
    loadDepartmentAnalysis();
    loadBenefitsAnalysis();
    loadTaxAnalysis();
    loadAbsenteeismAnalysis();
    loadOvertimeAnalysis();
    loadSalaryDistribution();
}

function loadSummaryCards() {
    fetch(`${analyticsData.baseUrl}/summary?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalGrossPay').textContent = formatCurrency(data.totalGrossPay);
            document.getElementById('totalEmployees').textContent = data.totalEmployees.toLocaleString();
            document.getElementById('avgNetPay').textContent = formatCurrency(data.avgNetPay);
            document.getElementById('totalDeductions').textContent = formatCurrency(data.totalDeductions);
        })
        .catch(error => console.error('Error loading summary:', error));
}

function loadGrossPayTrend() {
    fetch(`${analyticsData.baseUrl}/gross-pay-trend?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('grossPayTrendChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No data available for the selected period</div>';
                return;
            }

            const rows = [['Date', 'Gross Pay', 'Net Pay']];
            data.labels.forEach((label, idx) => {
                rows.push([label, Number(data.grossPay?.[idx] ?? 0), Number(data.netPay?.[idx] ?? 0)]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.LineChart(container);
            chart.draw(dataTable, {
                height: 450,
                legend: { position: 'top', textStyle: chartLegendTextStyle },
                colors: ['#3366CC', '#DC3912'],
                chartArea: { left: 70, top: 50, right: 30, bottom: 60, width: '100%', height: '70%' },
                vAxis: {
                    format: 'ETB #,###',
                    gridlines: { color: '#eee' },
                    textStyle: chartTextStyle,
                },
                hAxis: {
                    slantedText: true,
                    slantedTextAngle: 45,
                    textStyle: chartTextStyle,
                },
            });
        });
}

function loadBranchAnalysis() {
    fetch(`${analyticsData.baseUrl}/branch-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('branchAnalysisChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No data available for the selected period</div>';
                return;
            }

            const rows = [['Branch', 'Total Payroll']];
            data.labels.forEach((label, idx) => {
                rows.push([label, Number(data.data?.[idx] ?? 0)]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.ColumnChart(container);
            chart.draw(dataTable, {
                height: 450,
                legend: { position: 'none' },
                colors: ['#3366CC'],
                chartArea: { left: 70, top: 40, right: 30, bottom: 90, width: '100%', height: '70%' },
                vAxis: { format: 'ETB #,###', gridlines: { color: '#eee' }, textStyle: chartTextStyle },
                hAxis: { slantedText: true, slantedTextAngle: 45, textStyle: chartTextStyle },
            });
        });
}

function loadDepartmentAnalysis() {
    fetch(`${analyticsData.baseUrl}/department-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('departmentAnalysisChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No data available for the selected period</div>';
                return;
            }

            const rows = [['Department', 'Total Payroll']];
            data.labels.forEach((label, idx) => {
                rows.push([label, Number(data.data?.[idx] ?? 0)]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.PieChart(container);
            chart.draw(dataTable, {
                height: 450,
                pieHole: 0.55,
                legend: { position: 'right', textStyle: chartLegendTextStyle },
                chartArea: { left: 20, top: 30, right: 20, bottom: 20, width: '100%', height: '85%' },
            });
        });
}

function loadBenefitsAnalysis() {
    fetch(`${analyticsData.baseUrl}/benefits-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('benefitsAnalysisChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No benefits data available for this period</div>';
                return;
            }

            const rows = [['Benefit', 'Amount']];
            data.labels.forEach((label, idx) => {
                rows.push([label, Number(data.data?.[idx] ?? 0)]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.PieChart(container);
            chart.draw(dataTable, {
                height: 450,
                legend: { position: 'right', textStyle: chartLegendTextStyle },
                chartArea: { left: 20, top: 30, right: 20, bottom: 20, width: '100%', height: '85%' },
            });
        })
        .catch(error => {
            console.error('Error loading benefits analysis:', error);
            const container = document.getElementById('benefitsAnalysisChart');
            if (container) {
                container.innerHTML = '<div class="text-danger text-center py-5">Error loading benefits data</div>';
            }
        });
}

function loadTaxAnalysis() {
    fetch(`${analyticsData.baseUrl}/tax-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('taxAnalysisChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No data available for the selected period</div>';
                return;
            }

            const rows = [['Period', 'Income Tax', 'Pension']];
            data.labels.forEach((label, idx) => {
                rows.push([
                    label,
                    Number(data.incomeTax?.[idx] ?? 0),
                    Number(data.pension?.[idx] ?? 0),
                ]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.ColumnChart(container);
            chart.draw(dataTable, {
                height: 450,
                legend: { position: 'top', textStyle: chartLegendTextStyle },
                colors: ['#dc3545', '#17a2b8'],
                chartArea: { left: 70, top: 50, right: 30, bottom: 90, width: '100%', height: '70%' },
                vAxis: { format: 'ETB #,###', gridlines: { color: '#eee' }, textStyle: chartTextStyle },
                hAxis: { slantedText: true, slantedTextAngle: 45, textStyle: chartTextStyle },
            });
        });
}

function loadAbsenteeismAnalysis() {
    fetch(`${analyticsData.baseUrl}/absenteeism-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('absenteeismAnalysisChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No data available for the selected period</div>';
                return;
            }

            const rows = [['Branch', 'Absent Days']];
            data.labels.forEach((label, idx) => {
                rows.push([label, Number(data.data?.[idx] ?? 0)]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.BarChart(container);
            chart.draw(dataTable, {
                height: 450,
                legend: { position: 'none' },
                colors: ['#6c757d'],
                chartArea: { left: 140, top: 40, right: 30, bottom: 50, width: '100%', height: '75%' },
                hAxis: { minValue: 0, gridlines: { color: '#eee' }, textStyle: chartTextStyle },
                vAxis: { textStyle: chartTextStyle },
            });
        });
}

function loadOvertimeAnalysis() {
    fetch(`${analyticsData.baseUrl}/overtime-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('overtimeAnalysisChart');
            if (!container) {
                return;
            }

            if (!data || !data.labels || data.labels.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-5">No data available for the selected period</div>';
                return;
            }

            const rows = [['Date', 'Overtime Hours']];
            data.labels.forEach((label, idx) => {
                rows.push([label, Number(data.data?.[idx] ?? 0)]);
            });

            const dataTable = google.visualization.arrayToDataTable(rows);
            const chart = new google.visualization.LineChart(container);
            chart.draw(dataTable, {
                height: 450,
                legend: { position: 'none' },
                colors: ['#6f42c1'],
                chartArea: { left: 70, top: 40, right: 30, bottom: 90, width: '100%', height: '70%' },
                vAxis: { gridlines: { color: '#eee' }, textStyle: chartTextStyle },
                hAxis: { slantedText: true, slantedTextAngle: 45, textStyle: chartTextStyle },
            });
        })
        .catch(error => {
            console.error('Error loading overtime analysis:', error);
            const container = document.getElementById('overtimeAnalysisChart');
            if (container) {
                container.innerHTML = '<div class="text-danger text-center py-5">Error loading overtime data</div>';
            }
        });
}

function loadSalaryDistribution() {
    fetch(`${analyticsData.baseUrl}/salary-distribution?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('salaryDistributionBody');
            const totalBadge = document.getElementById('totalEmployeesCount');
            
            // Update total employees badge
            totalBadge.textContent = `${data.totalEmployees} Employee${data.totalEmployees !== 1 ? 's' : ''}`;
            
            if (!data.distribution || data.distribution.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i data-lucide="inbox" class="text-muted mb-2" style="width: 48px; height: 48px;"></i>
                            <p class="text-muted mb-0">No salary data available for the selected period</p>
                        </td>
                    </tr>
                `;
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
                return;
            }
            
            let html = '';
            data.distribution.forEach((item, index) => {
                // Skip ranges with 0 employees (optional - remove this if you want to show all ranges)
                // if (item.count === 0) return;
                
                // Create progress bar for visual distribution
                const maxPercentage = Math.max(...data.distribution.map(d => d.percentage));
                const barWidth = maxPercentage > 0 ? (item.percentage / maxPercentage) * 100 : 0;
                
                // Color coding based on salary range
                let barColor = 'bg-success';
                if (item.minValue >= 50000) barColor = 'bg-danger';
                else if (item.minValue >= 30000) barColor = 'bg-warning';
                else if (item.minValue >= 15000) barColor = 'bg-info';
                
                html += `
                    <tr class="${item.count === 0 ? 'opacity-50' : ''}">
                        <td class="px-4 py-3">
                            <span class="fw-semibold">${item.range}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="badge ${item.count > 0 ? 'bg-primary' : 'bg-secondary'} rounded-pill">${item.count}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="fw-semibold ${item.count > 0 ? 'text-primary' : 'text-muted'}">${item.percentage}%</span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            ${item.count > 0 ? `<span class="fw-semibold">${formatCurrency(item.avgSalary)}</span>` : '<span class="text-muted">-</span>'}
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 20px;">
                                    <div class="progress-bar ${barColor}" role="progressbar" 
                                         style="width: ${barWidth}%" 
                                         aria-valuenow="${item.percentage}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        ${item.percentage > 5 ? item.percentage + '%' : ''}
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            
            // Reinitialize lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        })
        .catch(error => {
            console.error('Error loading salary distribution:', error);
            const tbody = document.getElementById('salaryDistributionBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i data-lucide="alert-circle" class="text-danger mb-2" style="width: 48px; height: 48px;"></i>
                        <p class="text-danger mb-0">Error loading salary distribution data</p>
                    </td>
                </tr>
            `;
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'ETB',
        minimumFractionDigits: 2
    }).format(amount || 0);
}
</script>
<?= $this->endSection() ?>