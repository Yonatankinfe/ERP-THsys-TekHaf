<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<style>
    
    /* Icon Wrapper Styling */
    .icon-shape {

        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.75rem;
        margin-right: 12px;
    }
    .icon-sm { width: 32px; height: 32px; border-radius: 0.5rem; }

    /* Modern Soft Colors */
    .bg-soft-primary { background-color: #e0e7ff; color: #4338ca; }
    .bg-soft-success { background-color: #dcfce7; color: #15803d; }
    .bg-soft-warning { background-color: #fef9c3; color: #a16207; }
    .bg-soft-danger  { background-color: #fee2e2; color: #b91c1c; }
    .bg-soft-info    { background-color: #e0f2fe; color: #0369a1; }
    .bg-soft-purple  { background-color: #f3e8ff; color: #7e22ce; }

    /* Typography & Tables */
    .text-label { font-size: 0.75rem;  letter-spacing: 0.05em; color: #6b7280; font-weight: 700; }
    .text-value { font-weight: 600; color: #111827; font-size: 1rem; }
    .table thead th { background-color: #f8fafc; color: #475569; font-size: 0.7rem;  border-top: none; padding: 1rem; }
    .table tbody td { padding: 1.25rem 1rem; border-bottom: 1px solid #f1f5f9; }
    
    /* Hover Effects */
    .list-group-item-action:hover { background-color: #f1f5f9; color: #4338ca !important; }
</style>


<x-page-head>

       <div class="row align-items-center">
        <div class="d-flex align-items-center">
            <div class="col">
                <a href="<?= $backLink ?? site_url(ADMIN_AREA . '/performances') ?>"
                   class="text-decoration-none text-secondary small mb-2 d-inline-block">
                    <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.back') ?>
                </a>
                <h2 class="fw-bold text-dark mb-0"><?= esc($performance->title) ?></h2>
            </div>

            <!-- Button pushed to right -->
           <?php if (
                        auth()->user()->inGroup('ceo') ||
                        auth()->user()->inGroup('superadmin') ||
                        auth()->user()->inGroup('admin')
                    ): ?>
                        <div class="col-auto ms-auto">
                            <div class="d-flex gap-2">
                                <?php if($performance->status !== 'completed'): ?>
                                    <a class="btn btn-primary d-flex align-items-center rounded-pill"
                                    href="<?= $adminLink . 'newGoal/' . esc($performance->hash_id) ?>">
                                        <?= lang('Hr.newGoal') ?>
                                    </a>
                                <?php endif; ?>
                        
                                <?php if($performance->status !== 'completed'): ?>
                                    <button class="btn btn-primary d-flex align-items-center rounded-pill" 
                                            data-hash-id="<?= $performance->hash_id ?>" 
                                            onclick="confirmClosePerformance(this)">
                                        <?= lang('Hr.closePerformance') ?>
                                    </button>
                                <?php endif; ?>

                                <a class="btn btn-primary d-flex align-items-center rounded-pill"
                                   href="<?= url_to('performance-overView', $performance->hash_id) ?>">
                                    <?= lang('Hr.overview') ?>
                                </a>

                            </div>
                        </div>
            <?php endif; ?>
        </div>
    </div>

        
</x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 d-flex flex-row align-items-center">
                <div class="icon-shape bg-soft-info me-3"><i data-lucide="loader"></i></div>
                <div>
                    <span class="text-label d-block"><?= lang('Hr.status') ?></span>
                    <span class="badge rounded-pill bg-soft-<?= match($performance->status) {
                        'active', 'approved' => 'success',
                        'completed' => 'primary',
                        'draft' => 'secondary',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'secondary'
                    } ?>"><?= lang('Hr.status' . ucfirst($performance->status)) ?></span>
                </div>
                
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 d-flex flex-row align-items-center">
                <div class="icon-shape bg-soft-purple me-3"><i data-lucide="calendar"></i></div>
                <div>
                    <span class="text-label d-block"><?= lang('Hr.timeline') ?></span>
                    <span class="text-value small"><?= esc($performance->start_date ? date('M j', strtotime($performance->start_date)) : '-') ?> - <?= esc($performance->end_date ? date('M j, Y', strtotime($performance->end_date)) : '-') ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 d-flex flex-row align-items-center">
                <div class="icon-shape bg-soft-success me-3"><i data-lucide="pie-chart"></i></div>
                <div>
                    <span class="text-label d-block"><?= lang('Hr.weight') ?></span>
                    <span class="text-value"><?= esc($performance->total_weight ?? '0') ?>% <?= lang('Hr.weightAllocation') ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 d-flex flex-row align-items-center">
                <div class="icon-shape bg-soft-warning me-3"><i data-lucide="user-check"></i></div>
                <div>
                    <span class="text-label d-block"><?= lang('Hr.createdBy') ?></span>

                    <span class="text-value small"><?= esc($performance->creator->first_name ?? 'N/A') ?></span>
                </div>
            </div>
        </div>
    </div>


    <div class="card border-0 shadow-sm mb-5" style="border-radius: 16px;">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i data-lucide="align-left" class="me-2 text-primary" style="width:18px"></i><?= lang('Hr.performanceDescription') ?></h6>
            <p class="text-muted mb-0" style="line-height: 1.6;"><?= $performance->description ?></p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9">
             <?php if (!empty($assignments)): ?>
                <div class="d-flex align-items-center mb-3">
                    <i data-lucide="users" class="text-primary me-2"></i>
                    <h5 class="fw-bold m-0 text-dark"><?= lang('Hr.assignedEmployees') ?></h5>
                </div>
            <?php endif; ?>
                
                <?php if (!empty($assignments)): ?>
                    <?php foreach ($assignments as $assignment): ?>
                        <x-admin-box>
                            <div class="card-header border-0 py-3 bg-white">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-shape bg-soft-primary icon-sm fw-bold">
                                                <?= substr($assignment->department_name, 0, 1) ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold"><?= esc(mb_strtoupper($assignment->department_name)) ?></h6>
                                                <div class="small text-muted">
                                                    <i data-lucide="briefcase" class="me-1" style="width:12px"></i> <?= esc($assignment->employee_first_name . ' ' . $assignment->employee_last_name) ?> 
                                                    <!-- <span class="mx-2">|</span> -->
                                                    <!--<i data-lucide="shield" class="me-1" style="width:12px"></i> lang('Hr.supervisor') ?>:  //esc($assignment->supervisor_first_name) ?> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-auto text-end">
                                        <span class="text-label fw-bold d-block" style="font-size:0.65rem"><?= lang('Hr.performanceRating') ?></span>
                                        <span class="fw-bold text-primary fs-5"><?= esc(ucfirst(str_replace('_', ' ', $assignment->performance_rating ?? lang('Hr.notAvailable')))) ?>
                                            
                                        </span>
                                        <span class="badge rounded-pill bg-soft-<?= match($assignment->status) {
                                                'active', 'completed' => 'success',
                                                'assigned' => 'primary',
                                                'draft' => 'secondary',
                                                'in_review' => 'warning',
                                                'rejected' => 'danger',
                                                default => 'secondary'
                                            } ?>"><?= lang('Hr.status' . str_replace('_', '', ucwords($assignment->status, '_'))) ?>
                                        </span>
                                    </div>
                                    <div class="p-2 row-auto text-end">
                                        <?php if(!empty($assignment->department_hash_id)): ?>
                                            <?php if(!empty($performance->hash_id)): ?>
                                                <a href="<?= esc(url_to('performance-showDepartmentCEO',$assignment->department_hash_id,$performance->hash_id)) ?>" class="btn btn-sm btn-outline-primary rounded-pill text-capitalize">
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4"><?= lang('Hr.goalDescription') ?></th>
                                            <th class="text-center"><?= lang('Hr.target') ?></th>
                                            <th class="text-center"><?= lang('Hr.score') ?></th>
                                            <th><?= lang('Hr.comments') ?></th>
                                            <th class="text-end pe-4"><?= lang('Hr.evidence') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($assignment->goals)): ?>
                                            <?php foreach ($assignment->goals as $goal): ?>
                                                <tr data-goal-id="<?= esc($goal->hash_id) ?>">
                                                    <td class="ps-4">
                                                        <div class="fw-bold text-dark d-flex align-items-center">
                                                            <i data-lucide="target" class="text-muted me-2" style="width:16px"></i>
                                                            <?= esc($goal->title) ?>
                                                        </div>
                                                    </td>
                                                    <td class="text-center fw-medium"><?= esc($goal->weight ?? '-') ?>%</td>
                                                    <td class="text-center">
                                                            <?php if(empty($goal->sub_goals)): ?>
                                                                <span class="badge bg-soft-primary rounded-pill px-3" id="score-display-<?= esc($goal->hash_id) ?>">
                                                                    <?= esc($goal->score ?? '-') ?>
                                                                </span>
                                                            <?php endif ?>
                                                    </td>
                                                    <td class="small text-muted" id="comment-display-<?= esc($goal->hash_id) ?>">
                                                        <?= esc($goal->reason ?? lang('Hr.noComments')) ?>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <?php if (!empty($goal->evaluation->documents)): ?>
                                                            <div class="dropdown">
                                                                <button class="btn btn-sm btn-light border rounded-circle icon-sm" data-bs-toggle="dropdown">
                                                                    <i data-lucide="paperclip" style="width:16px"></i>
                                                                </button>
                                                                <ul class="dropdown-menu shadow border-0">
                                                                    <?php foreach ($goal->evaluation->documents as $doc): ?>
                                                                        <li>
                                                                            <a class="dropdown-item small" href="<?= base_url($doc->path) ?>" target="_blank">
                                                                                <i data-lucide="file" class="me-2" style="width:14px"></i>
                                                                                <?= esc($doc->title ?? lang('Hr.viewFile')) ?>
                                                                            </a>
                                                                        </li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php if (!empty($goal->sub_goals)): ?>
                                                    <?php foreach ($goal->sub_goals as $sub_goal): ?>
                                                        <tr data-sub-goal-id="<?= esc($sub_goal->hash_id) ?>">
                                                            <td class="ps-5">
                                                                <div class="text-dark d-flex align-items-center">
                                                                    <i data-lucide="corner-down-right" class="text-muted me-2" style="width:16px"></i>
                                                                    <?= esc($sub_goal->task) ?>
                                                                </div>
                                                            </td>
                                                            <td class="text-center fw-medium"><?= esc($sub_goal->weight ?? '-') ?>%</td>
                                                            <td class="text-center">
                                                                <span class="badge bg-soft-primary rounded-pill px-3" id="score-display-<?= esc($sub_goal->hash_id) ?>">
                                                                    <?= esc($sub_goal->score ?? '-') ?>
                                                                </span>
                                                            </td>


                                                            <td class="small text-muted">
                                                                <?= esc($sub_goal->reason ?? lang('Hr.noComments')) ?>
                                                            </td>
                                                            <td class="text-end pe-4">
                                                                <span class="text-muted">-</span>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </x-admin-box>
                    <?php endforeach; ?>
                <?php endif; ?>           
            </div>

        

        <div class="col-lg-3">
            <div class="d-flex align-items-center mb-3">
                <i data-lucide="folder-open" class="text-primary me-2"></i>
                <h5 class="fw-bold m-0 text-dark"><?= lang('Hr.referenceDocuments') ?></h5>
            </div>
            <div class="card">
                <div class="card-body p-2">
                    <?php if (!empty($performanceDocument)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($performanceDocument as $doc): ?>
                                <a href="<?= base_url($doc->path) ?>" target="_blank" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center py-2 mb-1">
                                    <div class="icon-shape bg-soft-danger icon-sm me-2">
                                        <i data-lucide="file-text" style="width:16px"></i>
                                    </div>
                                    <span class="text-truncate small fw-medium"><?= esc($doc->title ?? $doc->document_number) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted small"><?= lang('Hr.noAttachments') ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="pr-2 pt-2">
            
                <?php if (!empty($assignments)): ?>
                    <x-admin-box>
                    <div class="card border-0 mb-4">
                        <div class="col-md-16 py-4">
                            <div class="position-relative">
                                <!-- Main filter bar -->
                                <div class="d-flex justify-content-end">
                                    <!-- Combined Search Input with Integrated Filter Button -->
                                    <div class="position-relative w-100 w-sm-50 w-lg-40">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                            <input type="search" id="search-filter" class="form-control border-start-0" placeholder="<?= lang('Hr.searchPlaceholder') ?>">
                                            <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Hr.filter') ?>">
                                                <i class="fas fa-sliders-h"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden Filter Panel -->
                                <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                                    <div class="card shadow-lg">
                                        <div class="card-body p-4">
                                            <div class="row g-3">
                                                <!-- Status Filter -->
                                                <div class="col-md-6">
                                                    <label for="status-filter" class=""><?= lang('Hr.statusFilter') ?></label>
                                                    <select id="status-filter" class="form-select">
                                                        <option value=""><?= lang('Hr.all') ?></option>
                                                        <option value="active"><?= lang('Hr.statusActive') ?></option>
                                                        <option value="completed"><?= lang('Hr.statusCompleted') ?></option>
                                                        <option value="assigned"><?= lang('Hr.statusAssigned') ?></option>
                                                        <option value="draft"><?= lang('Hr.statusDraft') ?></option>
                                                        <option value="in_review"><?= lang('Hr.statusInReview') ?></option>
                                                        <option value="rejected"><?= lang('Hr.statusRejected') ?></option>
                                                    </select>
                                                </div>
                                                <!-- Score Filter -->
                                                <div class="col-md-6">
                                                    <label for="score-filter" class=""><?= lang('Hr.scoreFilter') ?></label>
                                                    <select id="score-filter" class="form-select">
                                                        <option value=""><?= lang('Hr.all') ?></option>
                                                        <option value="91-100"><?= lang('Hr.score91to100') ?></option>
                                                        <option value="81-90"><?= lang('Hr.score81to90') ?></option>
                                                        <option value="71-80"><?= lang('Hr.score71to80') ?></option>
                                                        <option value="61-70"><?= lang('Hr.score61to70') ?></option>
                                                        <option value="51-60"><?= lang('Hr.score51to60') ?></option>
                                                        <option value="41-50"><?= lang('Hr.score41to50') ?></option>
                                                        <option value="31-40"><?= lang('Hr.score31to40') ?></option>
                                                        <option value="21-30"><?= lang('Hr.score21to30') ?></option>
                                                        <option value="11-20"><?= lang('Hr.score11to20') ?></option>
                                                        <option value="1-10"><?= lang('Hr.score1to10') ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end gap-2 p-2">
                                                <button id="clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="departments-table">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2"><?= lang('Hr.department') ?></th>
                                     <th class="px-3 py-2 text-center"><?= lang('Hr.score') ?></th>
                                    <th class="px-3 py-2"><?= lang('Hr.status') ?></th>
                                    <th class="px-3 py-2 text-end"><?= lang('Hr.actions') ?></th>
                                </tr>
                            </thead>
                            <tbody class="p-2">   
                                <?php foreach ($assignments as $assignment): ?>
                                    <?php
                                        $score = $score = is_numeric($assignment->total_score) ? min(100, max(0, (float)$assignment->total_score)) : 0;
                                        $angle = $score * 3.6;
                                        $scoreColor = '#35dc5fff';
                                    ?>
                                    <tr data-status="<?= esc($assignment->status) ?>" data-score="<?= esc($score) ?>">
                                        <td class="px-3 py-2">
                                            <div class="fw-bold text-dark"><?= esc($assignment->department_name) ?></div>
                                            <div class="small text-muted">
                                                <i data-lucide="briefcase" class="me-1" style="width:12px"></i> <?= lang('Hr.head') ?>: <?= esc($assignment->employee_first_name . ' ' . $assignment->employee_last_name) ?>
                                            </div>
                                            <div class="small text-muted">
                                                <i data-lucide="shield" class="me-1" style="width:12px"></i> <?= lang('Hr.supervisor') ?>: <?= esc($assignment->supervisor_first_name) ?>
                                            </div>
                                        </td>
                                        
                                        <td class="px-3 py-2 text-center">
                                            <?php if ($assignment->total_score !== null && is_numeric($assignment->total_score)): ?>
                                                <div class="d-inline-flex justify-content-center align-items-center rounded-circle" style="width: 50px; height: 50px; background: conic-gradient(<?= $scoreColor ?> <?= $angle ?>deg, #e9ecef 0deg);">
                                                    <div class="d-flex justify-content-center align-items-center rounded-circle bg-white" style="width: 40px; height: 40px;">
                                                        <span class="fw-bold" style="color: <?= $scoreColor ?>; font-size: 0.8rem;"><?= round($score) ?>%</span>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="fw-bold text-primary fs-5"><?= lang('Hr.notAvailable') ?></span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="px-3 py-2">
                                            <span class="badge rounded-pill bg-soft-<?= match($assignment->status) {
                                                'active', 'completed' => 'success',
                                                'assigned' => 'primary',
                                                'draft' => 'secondary',
                                                'in_review' => 'warning',
                                                'rejected' => 'danger',
                                                default => 'secondary'
                                            } ?>"><?= lang('Hr.status' . str_replace('_', '', ucwords($assignment->status, '_'))) ?></span>
                                        </td>
                                        <td class="text-end px-3 py-2">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <?php if(!empty($assignment->department_hash_id)): ?>
                                                            <?php if(!empty($performance->hash_id)): ?>
                                                                <a href="<?= url_to('performance-showDepartmentCEO',$assignment->department_hash_id,$performance->hash_id) ?>"
                                                                    class="dropdown-item">
                                                                    <i class="fas fa-eye me-2"></i>
                                                                        <?= lang('Hr.view')  ?>
                                                                    </a>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </x-admin-box>
                <?php endif; ?>
            

            <script>
            $(document).ready(function() {
                const table = $('#departments-table').DataTable({
                    "searching": true,
                    "dom": 'lrtip',
                    "responsive": true,
                    "autoWidth": false
                });

                // Search filter
                $('#search-filter').on('keyup', function() {
                    table.search(this.value).draw();
                });

                // Status filter
                $('#status-filter').on('change', function() {
                    const status = $(this).val();
                    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                        if (!status) return true;
                        const rowStatus = $(table.row(dataIndex).node()).attr('data-status');
                        return rowStatus === status;
                    });
                    table.draw();
                    $.fn.dataTable.ext.search.pop();
                });

                // Score filter
                $('#score-filter').on('change', function() {
                    const range = $(this).val();
                    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                        if (!range) return true;
                        const score = parseFloat($(table.row(dataIndex).node()).attr('data-score')) || 0;
                        const [min, max] = range.split('-').map(Number);
                        return score >= min && score <= max;
                    });
                    table.draw();
                    $.fn.dataTable.ext.search.pop();
                });

                // Correct selectors
                const filterToggleButton = $('#filter-toggle-button');
                const filterPanel = $('#filter-panel');
                const clearButton = $('#clear-filters-button');

                // Toggle filter panel
                const toggleFilterPanel = () => {
                    filterPanel.toggleClass('d-none');
                };

                // Toggle on button click
                filterToggleButton.on('click', function(event) {
                    event.stopPropagation();
                    toggleFilterPanel();
                });

                // Clear filters
                clearButton.on('click', function() {
                    $('#search-filter').val('');
                    $('#status-filter').val('');
                    $('#score-filter').val('');
                    $.fn.dataTable.ext.search.length = 0;
                    table.search('').columns().search('').draw();
                    toggleFilterPanel();
                });

                // Close panel if clicking outside
                $(document).on('click', function(event) {
                    if (!filterPanel.hasClass('d-none') &&
                        !filterPanel.is(event.target) &&
                        filterPanel.has(event.target).length === 0 &&
                        !filterToggleButton.is(event.target) &&
                        filterToggleButton.has(event.target).length === 0) {
                        toggleFilterPanel();
                    }
                });
            });
            </script>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    
    function confirmClosePerformance(button) {
    const hashId = button.getAttribute('data-hash-id');
    const closeUrl = '<?= url_to('performance-closePerfomance', '') ?>' + '/' + hashId; // Adjust if your route expects the hash in a different way

    Swal.fire({
        title: '<?= lang('Hr.confirmCloseTitle') ?>',
        text: '<?= lang('Hr.confirmCloseText') ?>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: '<?= lang('Hr.confirmCloseButton') ?>'
    }).then((result) => {
        if (result.isConfirmed) {
            // Make AJAX request
            fetch(closeUrl, {
                method: 'POST', // Or 'POST' if you change the server method to expect POST
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // For CodeIgniter to detect AJAX
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('<?= lang('Hr.closeSuccess') ?>', data.message, 'success');
                    // Optionally reload the page or update UI (e.g., location.reload())
                } else {
                    Swal.fire('<?= lang('Hr.closeError') ?>', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('<?= lang('Hr.closeError') ?>', 'Something went wrong!', 'error');
            });
        }
    });
}
</script>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

<?php $this->endSection() ?>