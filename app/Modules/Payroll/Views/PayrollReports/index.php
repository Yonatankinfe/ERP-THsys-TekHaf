<?php 
/**
 * DEPRECATED: This view is no longer used for payroll period reports.
 * All payroll reporting functionality has been migrated to PayrollPeriods/payroll_sheets.php
 * 
 * This page is now available for repurposing for other reporting features.
 * 
 * Migration Date: November 7, 2025
 */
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
    min-height: 320px;
}

.large-chart-container {
    position: relative;
    height: 100%;
    min-height: 400px;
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
</style>

<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                    <i data-lucide="bar-chart-3" class="text-primary" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <h1 class="h3 mb-1">Payroll Analytics Dashboard</h1>
                    <p class="text-muted mb-0">Comprehensive payroll insights and trends</p>
                </div>
            </div>
        </div>
    </div>

 <!-- Modern Date Range Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-3">
                    <i data-lucide="calendar-range" class="text-primary me-2" style="width: 20px; height: 20px;"></i>
                    <h6 class="mb-0 fw-semibold">Select Time Period</h6>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary period-btn active" data-months="3">
                        <i data-lucide="calendar" class="me-2" style="width: 16px; height: 16px;"></i>
                        3 Months
                    </button>
                    <button type="button" class="btn btn-outline-primary period-btn" data-months="6">
                        <i data-lucide="calendar" class="me-2" style="width: 16px; height: 16px;"></i>
                        6 Months
                    </button>
                    <button type="button" class="btn btn-outline-primary period-btn" data-months="12">
                        <i data-lucide="calendar" class="me-2" style="width: 16px; height: 16px;"></i>
                        1 Year
                    </button>
                    <button type="button" class="btn btn-outline-primary period-btn" data-months="24">
                        <i data-lucide="calendar" class="me-2" style="width: 16px; height: 16px;"></i>
                        2 Years
                    </button>
                    <button type="button" class="btn btn-outline-secondary period-btn" id="customPeriodBtn">
                        <i data-lucide="settings" class="me-2" style="width: 16px; height: 16px;"></i>
                        Custom
                    </button>
                </div>
                
                <!-- Custom Date Range -->
                <div id="customDateRange" class="row g-3 mt-3 p-3 bg-light rounded" style="display: none;">
                    <div class="col-md-5">
                        <label for="startDate" class="form-label small fw-semibold">From Date</label>
                        <input type="date" class="form-control form-control-sm" id="startDate" name="start_date">
                    </div>
                    <div class="col-md-5">
                        <label for="endDate" class="form-label small fw-semibold">To Date</label>
                        <input type="date" class="form-control form-control-sm" id="endDate" name="end_date" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-primary btn-sm w-100" id="applyCustomRange">
                            Apply
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class=" rounded p-3 text-center">
                    <small class="opacity-90 d-block">Currently Viewing</small>
                    <span class="fw-semibold" id="currentRangeDisplay"><?= date('M j, Y', strtotime('-3 months')) ?> - <?= date('M j, Y') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card analytics-card stat-card gross-pay h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper">
                            <i data-lucide="dollar-sign" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <p class="metric-label mb-1">Total Gross Pay</p>
                            <h4 class="metric-value mb-0" id="totalGrossPay">Loading...</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card analytics-card stat-card employees h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper">
                            <i data-lucide="users" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <p class="metric-label mb-1">Employees Paid</p>
                            <h4 class="metric-value mb-0" id="totalEmployees">Loading...</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card analytics-card stat-card net-pay h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper">
                            <i data-lucide="trending-up" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <p class="metric-label mb-1">Avg. Net Pay</p>
                            <h4 class="metric-value mb-0" id="avgNetPay">Loading...</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card analytics-card stat-card deductions h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper">
                            <i data-lucide="alert-circle" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <p class="metric-label mb-1">Total Deductions</p>
                            <h4 class="metric-value mb-0" id="totalDeductions">Loading...</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="row g-4">
        <!-- Gross Pay Trend Chart -->
        <div class="col-12">
            <div class="card analytics-card">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="trending-up" class="text-primary me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Gross Pay Trend Over Time</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="grossPayTrendChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Branch Analysis -->
        <div class="col-lg-6">
            <div class="card analytics-card h-100">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="git-branch" class="text-success me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Payroll by Branch</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="branchAnalysisChart" height="280"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Analysis -->
        <div class="col-lg-6">
            <div class="card analytics-card h-100">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="briefcase" class="text-info me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Payroll by Department</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="large-chart-container">
                        <canvas id="departmentAnalysisChart" height="400"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Benefits Analysis -->
        <div class="col-lg-6">
            <div class="card analytics-card h-100">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="gift" class="text-warning me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Benefits Distribution</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="large-chart-container">
                        <canvas id="benefitsAnalysisChart" height="400"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tax Analysis -->
        <div class="col-lg-6">
            <div class="card analytics-card h-100">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="percent" class="text-danger me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Tax & Pension Deductions</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="taxAnalysisChart" height="280"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absenteeism Analysis -->
        <div class="col-lg-6">
            <div class="card analytics-card h-100">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="user-x" class="text-secondary me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Absenteeism by Branch</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="absenteeismAnalysisChart" height="280"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overtime Analysis -->
        <div class="col-lg-6">
            <div class="card analytics-card h-100">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center">
                        <i data-lucide="clock" class="text-purple me-2" style="width: 20px; height: 20px;"></i>
                        <h5 class="mb-0 fw-semibold">Overtime Trends</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="overtimeAnalysisChart" height="280"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Salary Range Distribution Table -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card analytics-card">
                <div class="card-header chart-header py-3 px-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i data-lucide="bar-chart-2" class="text-success me-2" style="width: 20px; height: 20px;"></i>
                            <h5 class="mb-0 fw-semibold">Salary Range Distribution</h5>
                        </div>
                        <span class="badge bg-success" id="totalEmployeesCount">Loading...</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="salaryDistributionTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3" style="width: 25%;">Salary Range (ETB)</th>
                                    <th class="px-4 py-3 text-center" style="width: 15%;">Employees</th>
                                    <th class="px-4 py-3 text-center" style="width: 15%;">Percentage</th>
                                    <th class="px-4 py-3 text-end" style="width: 20%;">Avg. Salary</th>
                                    <th class="px-4 py-3" style="width: 25%;">Distribution</th>
                                </tr>
                            </thead>
                            <tbody id="salaryDistributionBody">
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2 text-muted">Loading salary distribution...</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const analyticsData = {
    baseUrl: '<?= site_url(ADMIN_AREA . '/payroll/reports/analytics') ?>',
    currentMonths: 3, // Default to 3 months
    startDate: '<?= date('Y-m-d', strtotime('-3 months')) ?>',
    endDate: '<?= date('Y-m-d') ?>'
};

// Enhanced color palettes
const colorPalettes = {
    vibrant: [
        'rgba(255, 99, 132, 0.8)',    // Pink
        'rgba(54, 162, 235, 0.8)',    // Blue
        'rgba(255, 206, 86, 0.8)',    // Yellow
        'rgba(75, 192, 192, 0.8)',    // Teal
        'rgba(153, 102, 255, 0.8)',   // Purple
        'rgba(255, 159, 64, 0.8)',    // Orange
        'rgba(199, 199, 199, 0.8)',   // Gray
        'rgba(83, 102, 255, 0.8)',    // Indigo
        'rgba(40, 159, 64, 0.8)',     // Green
        'rgba(210, 105, 30, 0.8)'     // Chocolate
    ],
    pastel: [
        'rgba(255, 182, 193, 0.8)',   // Light Pink
        'rgba(173, 216, 230, 0.8)',   // Light Blue
        'rgba(255, 255, 153, 0.8)',   // Light Yellow
        'rgba(144, 238, 144, 0.8)',   // Light Green
        'rgba(221, 160, 221, 0.8)',   // Plum
        'rgba(255, 218, 185, 0.8)',   // Peach
        'rgba(176, 224, 230, 0.8)',   // Powder Blue
        'rgba(245, 222, 179, 0.8)',   // Wheat
        'rgba(152, 251, 152, 0.8)',   // Pale Green
        'rgba(255, 228, 225, 0.8)'    // Misty Rose
    ],
    professional: [
        'rgba(74, 144, 226, 0.8)',    // Corporate Blue
        'rgba(59, 179, 118, 0.8)',    // Corporate Green
        'rgba(237, 125, 49, 0.8)',    // Corporate Orange
        'rgba(165, 103, 205, 0.8)',   // Corporate Purple
        'rgba(217, 80, 138, 0.8)',    // Corporate Pink
        'rgba(123, 192, 67, 0.8)',    // Corporate Lime
        'rgba(86, 170, 251, 0.8)',    // Corporate Sky Blue
        'rgba(255, 140, 66, 0.8)',    // Corporate Coral
        'rgba(57, 204, 204, 0.8)',    // Corporate Turquoise
        'rgba(157, 114, 171, 0.8)'    // Corporate Lavender
    ]
};

// Chart instances
let charts = {};

document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // Initialize with default 3 months
    loadAllCharts();

    // Period button click handlers
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const months = this.getAttribute('data-months');
            
            if (months) {
                // Hide custom date range for preset periods
                document.getElementById('customDateRange').style.display = 'none';
                
                // Calculate dates based on months
                analyticsData.currentMonths = parseInt(months);
                analyticsData.endDate = new Date().toISOString().split('T')[0];
                analyticsData.startDate = calculateStartDate(months);
                
                // Update display
                updateDateRangeDisplay();
                
                // Reload charts
                loadAllCharts();
            } else if (this.id === 'customPeriodBtn') {
                // Show custom date range
                document.getElementById('customDateRange').style.display = 'flex';
            }
        });
    });

    // Custom range apply handler
    document.getElementById('applyCustomRange').addEventListener('click', function() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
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
        analyticsData.currentMonths = null; // Custom range
        
        updateDateRangeDisplay();
        loadAllCharts();
        
        // Hide custom date range after applying
        document.getElementById('customDateRange').style.display = 'none';
    });

    // Set default end date to today
    document.getElementById('endDate').value = new Date().toISOString().split('T')[0];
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
    document.getElementById('currentRangeDisplay').textContent = display;
}

function formatDate(date) {
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric' 
    });
}

function loadAllCharts() {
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
            const ctx = document.getElementById('grossPayTrendChart').getContext('2d');
            if (charts.grossPayTrend) charts.grossPayTrend.destroy();
            
            charts.grossPayTrend = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Gross Pay',
                        data: data.grossPay,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.15)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }, {
                        label: 'Net Pay',
                        data: data.netPay,
                        borderColor: '#17a2b8',
                        backgroundColor: 'rgba(23, 162, 184, 0.15)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#17a2b8',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            display: true, 
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: { size: 12, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: (context) => `${context.dataset.label}: ${formatCurrency(context.parsed.y)}`
                            }
                        }
                    },
                    scales: {
                        x: { 
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { 
                                font: { size: 11 },
                                callback: (value) => 'ETB ' + value.toLocaleString()
                            }
                        }
                    }
                }
            });
        });
}

function loadBranchAnalysis() {
    fetch(`${analyticsData.baseUrl}/branch-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('branchAnalysisChart').getContext('2d');
            if (charts.branchAnalysis) charts.branchAnalysis.destroy();
            
            charts.branchAnalysis = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Total Payroll',
                        data: data.data,
                        backgroundColor: colorPalettes.professional.slice(0, data.labels.length),
                        borderColor: colorPalettes.professional.map(color => color.replace('0.8', '1')),
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: (context) => formatCurrency(context.parsed.y)
                            }
                        }
                    },
                    scales: {
                        x: { 
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { 
                                font: { size: 11 },
                                callback: (value) => 'ETB ' + value.toLocaleString()
                            }
                        }
                    }
                }
            });
        });
}

function loadDepartmentAnalysis() {
    fetch(`${analyticsData.baseUrl}/department-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('departmentAnalysisChart').getContext('2d');
            if (charts.departmentAnalysis) charts.departmentAnalysis.destroy();
            
            charts.departmentAnalysis = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.data,
                        backgroundColor: colorPalettes.vibrant.slice(0, data.labels.length),
                        borderColor: colorPalettes.vibrant.map(color => color.replace('0.8', '1')),
                        borderWidth: 2,
                        borderRadius: 8,
                        spacing: 4,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '55%',
                    plugins: {
                        legend: { 
                            position: 'right',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { size: 12, weight: '600' },
                                color: '#2c3e50'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: (context) => `${context.label}: ${formatCurrency(context.parsed)}`
                            }
                        }
                    }
                }
            });
        });
}

function loadBenefitsAnalysis() {
    fetch(`${analyticsData.baseUrl}/benefits-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('benefitsAnalysisChart').getContext('2d');
            if (charts.benefitsAnalysis) charts.benefitsAnalysis.destroy();
            
            // Check if there's data
            if (!data.labels || data.labels.length === 0) {
                // Display "No data" message on canvas
                ctx.font = '16px Arial';
                ctx.fillStyle = '#6c757d';
                ctx.textAlign = 'center';
                ctx.fillText('No benefits data available for this period', ctx.canvas.width / 2, ctx.canvas.height / 2);
                return;
            }
            
            charts.benefitsAnalysis = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.data,
                        backgroundColor: colorPalettes.pastel.slice(0, data.labels.length),
                        borderColor: colorPalettes.pastel.map(color => color.replace('0.8', '1')),
                        borderWidth: 2,
                        borderRadius: 8,
                        spacing: 3,
                        hoverOffset: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'right',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { size: 12, weight: '600' },
                                color: '#2c3e50'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: (context) => `${context.label}: ${formatCurrency(context.parsed)}`
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error loading benefits analysis:', error);
            const ctx = document.getElementById('benefitsAnalysisChart').getContext('2d');
            ctx.font = '16px Arial';
            ctx.fillStyle = '#dc3545';
            ctx.textAlign = 'center';
            ctx.fillText('Error loading benefits data', ctx.canvas.width / 2, ctx.canvas.height / 2);
        });
}

function loadTaxAnalysis() {
    fetch(`${analyticsData.baseUrl}/tax-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('taxAnalysisChart').getContext('2d');
            if (charts.taxAnalysis) charts.taxAnalysis.destroy();
            
            charts.taxAnalysis = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Income Tax',
                        data: data.incomeTax,
                        backgroundColor: 'rgba(220, 53, 69, 0.8)',
                        borderColor: '#dc3545',
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    }, {
                        label: 'Pension',
                        data: data.pension,
                        backgroundColor: 'rgba(23, 162, 184, 0.8)',
                        borderColor: '#17a2b8',
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: { size: 12, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: (context) => `${context.dataset.label}: ${formatCurrency(context.parsed.y)}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { 
                                font: { size: 11 },
                                callback: (value) => 'ETB ' + value.toLocaleString()
                            }
                        }
                    }
                }
            });
        });
}

function loadAbsenteeismAnalysis() {
    fetch(`${analyticsData.baseUrl}/absenteeism-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('absenteeismAnalysisChart').getContext('2d');
            if (charts.absenteeismAnalysis) charts.absenteeismAnalysis.destroy();
            
            charts.absenteeismAnalysis = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Absent Days',
                        data: data.data,
                        backgroundColor: 'rgba(108, 117, 125, 0.8)',
                        borderColor: '#6c757d',
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: (context) => context.parsed.x + ' days'
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { 
                                font: { size: 11 },
                                callback: (value) => value + ' days'
                            }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        }
                    }
                }
            });
        });
}

function loadOvertimeAnalysis() {
    console.log('=== OVERTIME ANALYSIS DEBUG ===');
    console.log('Start Date:', analyticsData.startDate);
    console.log('End Date:', analyticsData.endDate);
    console.log('Request URL:', `${analyticsData.baseUrl}/overtime-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`);
    
    fetch(`${analyticsData.baseUrl}/overtime-analysis?start_date=${analyticsData.startDate}&end_date=${analyticsData.endDate}`)
        .then(response => {
            console.log('Response Status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Raw Response Data:', data);
            console.log('Labels:', data.labels);
            console.log('Hours:', data.hours);
            console.log('Pay:', data.pay);
            console.log('Employee Count:', data.employeeCount);
            
            // Check for empty or zero data
            if (!data.labels || data.labels.length === 0) {
                console.warn('⚠️ No labels found in response');
            }
            if (!data.pay || data.pay.every(p => p === 0)) {
                console.warn('⚠️ All overtime pay values are ZERO');
            }
            if (!data.hours || data.hours.every(h => h === 0)) {
                console.warn('⚠️ All overtime hours values are ZERO');
            }
            
            // Log each period's data
            if (data.labels && data.labels.length > 0) {
                console.log('Period-by-period breakdown:');
                data.labels.forEach((label, index) => {
                    console.log(`  ${label}:`, {
                        hours: data.hours[index],
                        pay: data.pay[index],
                        employees: data.employeeCount[index]
                    });
                });
            }
            
            const ctx = document.getElementById('overtimeAnalysisChart').getContext('2d');
            if (charts.overtimeAnalysis) charts.overtimeAnalysis.destroy();
            
            charts.overtimeAnalysis = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Overtime Hours',
                        data: data.hours,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.15)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y',
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }, {
                        label: 'Overtime Pay',
                        data: data.pay,
                        borderColor: '#fd7e14',
                        backgroundColor: 'rgba(253, 126, 20, 0.15)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y1',
                        pointBackgroundColor: '#fd7e14',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: { size: 12, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#2c3e50',
                            bodyColor: '#2c3e50',
                            borderColor: 'rgba(0, 0, 0, 0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    if (context.datasetIndex === 0) {
                                        return context.dataset.label + ': ' + context.parsed.y + ' hrs';
                                    } else {
                                        return context.dataset.label + ': ' + formatCurrency(context.parsed.y);
                                    }
                                }
                            }
                        }
                    },
                    scales: {
                        x: { 
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { font: { size: 11 } }
                        },
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: { display: true, text: 'Hours', color: '#667eea', font: { weight: '600' } },
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { color: '#667eea', font: { size: 11 } }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: { display: true, text: 'Pay (ETB)', color: '#fd7e14', font: { weight: '600' } },
                            grid: { drawOnChartArea: false },
                            ticks: { 
                                color: '#fd7e14', 
                                font: { size: 11 },
                                callback: (value) => 'ETB ' + value.toLocaleString()
                            }
                        }
                    }
                }
            });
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