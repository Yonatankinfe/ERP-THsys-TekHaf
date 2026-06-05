<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<?php $this->section('scripts') ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<?php $this->endSection() ?>

<x-page-head>
    <div class="row">
        <div class="col d-flex align-items-center">
            <h2 class="mb-0" style="line-height: 38px;"><?= lang('DocumentsReports.pageTitle') ?></h2>
        </div>
        <div class="col-auto">
            <form action="<?= url_to('documents-reports-list') ?>" method="post">
                <?= csrf_field() ?>
                <div class="d-flex align-items-center gap-2" style="height: 38px;">
                    <!-- Date range picker -->
                    <div class="input-group" style="width: auto;">
                        <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="start_date" 
                            id="start_date" 
                            placeholder="<?= lang('DocumentsReports.startDatePlaceholder') ?>" 
                            readonly 
                            required 
                            value="<?= old('start_date', $startDate ?? '') ?>"
                            style="width: 120px;"
                        >
                        <span class="input-group-text">to</span>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="end_date" 
                            id="end_date" 
                            placeholder="<?= lang('DocumentsReports.endDatePlaceholder') ?>" 
                            readonly 
                            required 
                            value="<?= old('end_date', $endDate ?? '') ?>"
                            style="width: 120px;"
                        >
                    </div>
                    
                    <!-- Document Type Filter -->
                    <select name="document_type_id" class="form-select" style="width: 160px; height: 38px;">
                        <option value=""><?= lang('DocumentsReports.allDocumentTypes') ?></option>
                        <?php if (! empty($documentTypes)) : ?>
                            <?php foreach ($documentTypes as $type) : ?>
                                <option 
                                    value="<?= esc($type->id) ?>"
                                    <?= isset($selectedTypeId) && (int) $selectedTypeId === (int) $type->id ? 'selected' : '' ?>
                                >
                                    <?= esc($type->name) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    
                    <!-- Only Mine Checkbox -->
                    <div class="form-check form-check-inline mb-0">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            name="only_mine" 
                            id="only_mine" 
                            value="1"
                            <?= ! empty($onlyMine) ? 'checked' : '' ?>
                        >
                        <label class="form-check-label" for="only_mine" style="white-space: nowrap;">
                            <?= lang('DocumentsReports.onlyMyDocuments') ?>
                        </label>
                    </div>
                    
                    <!-- Only Pinned Checkbox -->
                    <div class="form-check form-check-inline mb-0">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            name="only_pinned" 
                            id="only_pinned" 
                            value="1"
                            <?= ! empty($onlyPinned) ? 'checked' : '' ?>
                        >
                        <label class="form-check-label" for="only_pinned" style="white-space: nowrap;">
                            <?= lang('DocumentsReports.onlyPinned') ?>
                        </label>
                    </div>
                    
                    <!-- Generate Button -->
                    <button type="submit" class="btn btn-primary" style="white-space: nowrap; height: 38px;">
                        <i class="fa-solid fa-chart-line"></i> 
                        <?= lang('DocumentsReports.generateReport') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-page-head>

<div class="row mb-3">
    <div class="col-12 col-lg-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?= lang('DocumentsReports.documentsInRange') ?><br/><br/>
                    <span class="h2">
                        <?= (int) ($totalInRange ?? 0) ?>
                    </span>
                </h6>
                <p class="mb-0 text-muted">
                    <?= esc($rangeLabel) ?> (<?= esc($startDate) ?> <?= lang('DocumentsReports.verticalBar') ?? '|' ?> <?= esc($endDate) ?>)
                </p>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?= lang('DocumentsReports.pinnedDocuments') ?><br/><br/>
                    <span class="h2">
                        <?= (int) ($pinnedCount ?? 0) ?>
                    </span>
                </h6>
                <p class="mb-0 text-muted">
                    <?= lang('DocumentsReports.withinSelectedRange') ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?= lang('DocumentsReports.documentTypesInRange') ?><br/><br/>
                    <span class="h2">
                        <?= (int) ($distinctTypesCount ?? 0) ?>
                    </span>
                </h6>
                <p class="mb-0 text-muted">
                    <?= lang('DocumentsReports.basedOnUploadedDocumentsInThisPeriod') ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7 mb-3">
        <x-admin-box>
            <h5>
                <i class="fas fa-chart-line fa-fw me-1"></i>
                <?= lang('DocumentsReports.documentsOverTime') ?> (<?= esc($rangeLabel) ?>)
            </h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">
                    <div id="documents_by_date_line_chart" style="min-height: 450px; width: 100%;"></div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <div class="col-md-5 mb-3">
        <x-admin-box>
            <h5>
                <i class="fas fa-chart-column fa-fw me-1"></i>
                <?= lang('DocumentsReports.documentsByTypeTop') ?>
            </h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">
                    <div id="documents_by_type_bar_chart" style="min-height: 450px; width: 100%;"></div>
                </div>
            </div>
        </x-admin-box>
    </div>

  
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <x-admin-box>
            <h5>
                <i class="fas fa-chart-column fa-fw me-1"></i>
                <?= lang('DocumentsReports.storageByDocumentTypeTop') ?>
            </h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">
                    <div id="documents_by_file_type_bar_chart" style="min-height: 350px; width: 100%;"></div>
                </div>
            </div>
            <div class="table-responsive mt-3">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th><?= lang('DocumentsReports.type') ?></th>
                            <th>
                                <?= lang('DocumentsReports.storageUsage') ?>
                                (<?= esc($storageUnitLabel ?? '') ?>)
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($documentsByFileTypeTable ?? [])) : ?>
                            <?php foreach ($documentsByFileTypeTable as $type => $bytes) : ?>
                                <tr>
                                    <td><?= esc($type) ?></td>
                                    <td><?= number_format(((int) $bytes) / $storageDivisor, 2) . ' ' . esc($storageUnitLabel ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="2" class="text-center"><?= lang('DocumentsReports.noDocumentsForSelectedPeriod') ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </x-admin-box>
    </div>

    <div class="col-md-6 mb-3">
        <x-admin-box>
            <h5>
                <i class="fas fa-chart-column fa-fw me-1"></i>
                <?= lang('DocumentsReports.documentsByEmployeeTop') ?>
            </h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">
                    <div id="documents_by_owner_type_bar_chart" style="min-height: 350px; width: 100%;"></div>
                </div>
            </div>
            <div class="table-responsive mt-3">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th><?= lang('DocumentsReports.employee') ?></th>
                            <th><?= lang('DocumentsReports.documents') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($documentsByOwnerTypeTable ?? [])) : ?>
                            <?php foreach ($documentsByOwnerTypeTable as $ownerType => $count) : ?>
                                <tr>
                                    <td><?= esc($ownerType) ?></td>
                                    <td><?= (int) $count ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="2" class="text-center">No documents for the selected period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </x-admin-box>
    </div>

    <div class="col-md-12 mb-3">
        <x-admin-box>
            <h5>
                <i class="fas fa-thumbtack fa-fw me-1"></i>
                <?= lang('DocumentsReports.mostPinnedDocumentsTop') ?>
            </h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">
                    <div id="most_pinned_documents_bar_chart" style="min-height: 350px; width: 100%;"></div>
                </div>
            </div>
            <div class="table-responsive mt-3">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th><?= lang('DocumentsReports.title') ?></th>
                            <th><?= lang('DocumentsReports.type') ?></th>
                            <th><?= lang('DocumentsReports.usersPinned') ?></th>
                            <th><?= lang('DocumentsReports.link') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($mostPinnedDocuments)) : ?>
                            <?php foreach ($mostPinnedDocuments as $doc) : ?>
                                <tr>
                                    <td><?= esc($doc->title ?? $doc->document_number ?? 'Untitled') ?></td>
                                    <td><?= esc($doc->document_type ?? 'Unspecified') ?></td>
                                    <td><?= isset($doc->pin_count) ? (int) $doc->pin_count : 0 ?></td>
                                    <td>
                                        <?php if (! empty($doc->url)) : ?>
                                            <a href="<?= esc($doc->url) ?>" target="_blank" rel="noopener noreferrer">View</a>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center"><?= lang('DocumentsReports.noPinnedDocumentsForSelectedPeriod') ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </x-admin-box>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-3">
        <x-admin-box>
            <h5>
                <i class="fas fa-clock fa-fw me-1"></i>
                <?= lang('DocumentsReports.recentDocuments') ?>
            </h5>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th><?= lang('DocumentsReports.title') ?></th>
                            <th><?= lang('DocumentsReports.type') ?></th>
                            <th><?= lang('DocumentsReports.employee') ?></th>
                            <th><?= lang('DocumentsReports.fileType') ?></th>
                            <th><?= lang('DocumentsReports.uploadedAt') ?></th>
                            <th><?= lang('DocumentsReports.pinned') ?></th>
                            <th><?= lang('DocumentsReports.link') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($recentDocuments)) : ?>
                            <?php foreach ($recentDocuments as $doc) : ?>
                                <tr>
                                    <td><?= esc($doc->title ?? $doc->document_number ?? 'Untitled') ?></td>
                                    <td><?= esc($doc->document_type ?? 'Unspecified') ?></td>
                                    <td><?= esc($doc->uploader_name ?? 'Unspecified') ?></td>
                                    <td><?= esc($doc->file_extension ?? 'Unspecified') ?></td>
                                    <td><?= esc($doc->uploaded_at ?? '') ?></td>
                                    <td><?= ! empty($doc->is_pinned) ? 'Yes' : 'No' ?></td>
                                    <td>
                                        <?php if (! empty($doc->url)) : ?>
                                            <a href="<?= esc($doc->url) ?>" target="_blank" rel="noopener noreferrer">View</a>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center"><?= lang('DocumentsReports.noDocumentsForSelectedPeriod') ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </x-admin-box>
    </div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    google.charts.load('current', {packages: ['line']});
    google.charts.setOnLoadCallback(drawDocumentsByDateChart);

    function drawDocumentsByDateChart() {
        var rawData = <?= $documentLineChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        }

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            chart: {
                title: '<?= lang('DocumentsReports.documentsOverTime') ?>',
                subtitle: '<?= lang('DocumentsReports.documentsOverTimeSubtitle') ?>'
            },
            width: '100%',
            height: 430,
            legend: { position: 'none' },
            series: {
                0: { color: '#3366CC' }
            },
            hAxis: {
                title: ''
            },
            vAxis: {
                title: '<?= lang('DocumentsReports.documentsAxisTitle') ?>'
            }
        };

        var chart = new google.charts.Line(document.getElementById('documents_by_date_line_chart'));
        chart.draw(data, google.charts.Line.convertOptions(options));
    }

    $(window).resize(function () {
        drawDocumentsByDateChart();
    });
</script>

<script>
    google.charts.load('current', {packages: ['corechart']});
    google.charts.setOnLoadCallback(drawDocumentsByTypeChart);
    google.charts.setOnLoadCallback(drawDocumentsByFileTypeChart);
    google.charts.setOnLoadCallback(drawDocumentsByOwnerTypeChart);
    google.charts.setOnLoadCallback(drawDocumentsByDepartmentChart);
    google.charts.setOnLoadCallback(drawEmployeesByDepartmentChart);
    google.charts.setOnLoadCallback(drawMostPinnedDocumentsChart);

    function drawDocumentsByTypeChart() {
        var rawData = <?= $documentsByTypeChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        } 
        

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            pieHole: 0.4,
            legend: { position: 'right' },
            chartArea: {width: '80%', height: '80%'},
            slices: {},
        };

        var chart = new google.visualization.PieChart(document.getElementById('documents_by_type_bar_chart'));
        chart.draw(data, options);
    }

    function drawDocumentsByFileTypeChart() {
        var rawData = <?= $documentsByFileTypeChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        }

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            pieHole: 0.4,
            legend: { position: 'right' },
            chartArea: {width: '80%', height: '80%'},
            slices: {},
        };

        var chart = new google.visualization.PieChart(document.getElementById('documents_by_file_type_bar_chart'));
        chart.draw(data, options);
    }

    function drawDocumentsByOwnerTypeChart() {
        var rawData = <?= $documentsByOwnerTypeChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        }

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            legend: { position: 'none' },
            chartArea: {width: '80%', height: '70%'},
            colors: ['#109618'],
            vAxis: {
                title: 'Documents'
            },
            hAxis: {
                title: '<?= lang('DocumentsReports.employeeAxisTitle') ?>'
            }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('documents_by_owner_type_bar_chart'));
        chart.draw(data, options);
    }

    function drawDocumentsByDepartmentChart() {
        var rawData = <?= $documentsByDepartmentChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        }

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            legend: { position: 'none' },
            chartArea: {width: '80%', height: '70%'},
            colors: ['#990099'],
            vAxis: {
                title: 'Documents'
            },
            hAxis: {
                title: '<?= lang('DocumentsReports.departmentAxisTitle') ?>'
            }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('documents_by_department_bar_chart'));
        chart.draw(data, options);
    }

    function drawEmployeesByDepartmentChart() {
        var rawData = <?= $employeesByDepartmentChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        }

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            legend: { position: 'none' },
            chartArea: {width: '80%', height: '70%'},
            colors: ['#3366CC'],
            vAxis: {
                title: '<?= lang('DocumentsReports.employeeAxisTitle') ?>'
            },
            hAxis: {
                title: 'Department'
            }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('employees_by_department_bar_chart'));
        chart.draw(data, options);
    }

    function drawMostPinnedDocumentsChart() {
        var rawData = <?= $pinnedDocumentsChartData ?? '[]' ?>;

        if (!Array.isArray(rawData) || rawData.length <= 1) {
            return;
        }

        var data = google.visualization.arrayToDataTable(rawData);

        var options = {
            legend: { position: 'none' },
            chartArea: {width: '80%', height: '70%'},
            colors: ['#FF9900'],
            vAxis: {
                title: '<?= lang('DocumentsReports.usersWhoPinnedAxisTitle') ?>'
            },
            hAxis: {
                title: '<?= lang('DocumentsReports.documentAxisTitle') ?>'
            }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('most_pinned_documents_bar_chart'));
        chart.draw(data, options);
    }

    $(window).resize(function () {
        drawDocumentsByTypeChart();
        drawDocumentsByFileTypeChart();
        drawDocumentsByOwnerTypeChart();
        drawDocumentsByDepartmentChart();
        drawEmployeesByDepartmentChart();
        drawMostPinnedDocumentsChart();
    });
</script>

<script>
    flatpickr('#start_date', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        maxDate: '<?= $today ?>',
        disableMobile: true,
        locale: {
            firstDayOfWeek: 1
        }
    });

    flatpickr('#end_date', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        maxDate: '<?= $today ?>',
        disableMobile: true,
        locale: {
            firstDayOfWeek: 1
        }
    });
</script>

<?php $this->endSection() ?>
