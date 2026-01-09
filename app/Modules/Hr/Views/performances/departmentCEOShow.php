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
    .bg-soft-danger { background-color: #fee2e2; color: #b91c1c; }
    .bg-soft-info { background-color: #e0f2fe; color: #0369a1; }
    .bg-soft-purple { background-color: #f3e8ff; color: #7e22ce; }
    /* Typography & Tables */
    .text-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; font-weight: 700; }
    .text-value { font-weight: 600; color: #111827; font-size: 1rem; }
    .table thead th { background-color: #f8fafc; color: #475569; font-size: 0.7rem; text-transform: uppercase; border-top: none; padding: 1rem; }
    .table tbody td { padding: 1.25rem 1rem; border-bottom: 1px solid #f1f5f9; }
    /* Hover Effects */
    .list-group-item-action:hover { background-color: #f1f5f9; color: #4338ca !important; }
</style>
<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <div class="d-flex align-items-center">
                <div>
                    <a href="<?= $backLink ?? site_url(ADMIN_AREA . '/performances') ?>"
                       class="text-decoration-none text-secondary small mb-2 d-inline-block">
                        <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.back') ?>
                    </a>
                    <h2 class="fw-bold text-dark mb-0"><?= esc($performance->title) ?></h2>
                </div>
            </div>
        </div> 
        
      <?php if (!empty($assignments)): ?>
            <?php foreach ($assignments as $assignment): ?>
                <?php if($assignment->department_name == $department->title): ?>
                    <?php $hashId = $assignment->hash_id ?>
                    <?php $status = $assignment->status ?>
                <?php endif; ?>
            <?php endforeach ?>
        <?php endif ?>
        <?php if($status == 'assigned'): ?>
            <div class="col-auto">
                <button type="button" 
                        class="btn btn-primary d-flex align-items-center gap-2 rounded-pill submit-performance-btn" 
                        data-hash="<?= esc($hashId ?? '') ?>">  <!-- Make sure $performanceHashId is available in your view -->
                    <i class="bi bi-check-lg"></i> <?= lang('Hr.submit') ?>
                </button>
            </div>
        <?php endif; ?>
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
                    } ?>"><?= lang('Hr.' . $performance->status) ?></span>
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
                    <span class="text-value"><?= esc($performance->total_weight ?? '0') ?>% Allocation</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 d-flex flex-row align-items-center">
                <div class="icon-shape bg-soft-warning me-3"><i data-lucide="user-check"></i></div>
                <div>
                    <span class="text-label d-block"><?= lang('Hr.createdBy') ?></span>
                    <span class="text-value small"><?= esc($performance->creator->first_name) ?></span>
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
                <div class="d-flex align-items-center mb-3">
                    <i data-lucide="users" class="text-primary me-2"></i>
                    <h5 class="fw-bold m-0 text-dark"><?= lang('Hr.assignedEmployees') ?></h5>
                </div>
                <?php if (!empty($assignments)): ?>
                    <?php foreach ($assignments as $assignment): ?>
                        <?php if($assignment->department_name == $department->title): ?>
                            <x-admin-box>
                                <div class="card-header border-0 py-3 bg-white">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-shape bg-soft-primary icon-sm fw-bold">
                                                    <?= substr($assignment->employee_first_name, 0, 1) ?>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><?= esc($assignment->employee_first_name . ' ' . $assignment->employee_last_name) ?></h6>
                                                    <?php $assinedID = $assignment->id ?>
                                                    <div class="small text-muted">
                                                        <i data-lucide="briefcase" class="me-1" style="width:12px"></i> <?= esc($assignment->department_name) ?>
                                                        <span class="mx-2">|</span>
                                                        <i data-lucide="shield" class="me-1" style="width:12px"></i> <?= lang('Hr.supervisor') ?>: <?= esc($assignment->supervisor_first_name) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto text-end">
                                            <span class="text-label d-block" style="font-size:0.65rem"><?= lang('Hr.status') ?></span>
                                         
                                            <span class="badge rounded-pill bg-soft-<?= match($assignment->status) {
                                                'active', 'completed' => 'success',
                                                'assigned' => 'primary',
                                                'draft' => 'secondary',
                                                'in_review' => 'warning',
                                                'rejected' => 'danger',
                                                default => 'secondary'
                                            } ?>"><?= lang('Hr.' . $assignment->status) ?></span>

                                            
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
                                                <?php if($assignment->status == 'in_review' && (auth()->user()->inGroup('superadmin') ||
                                                                                                auth()->user()->inGroup('admin') ||
                                                                                                auth()->user()->inGroup('ceo'))): ?>
                                                    <th class="text-end"><?= lang('Hr.actions') ?></th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $totalTarget = 0;
                                            $totalAchieved = 0;

                                            if (!empty($assignment->goals)):
                                                foreach ($assignment->goals as $goal):
                                                    $mainWeight = (float)($goal->weight ?? 0);
                                                    $totalTarget += $mainWeight;

                                                    // Calculate effective achieved for this main goal
                                                    $effectiveAchieved = (float)($goal->score ?? 0);
                                                    $isCalculated = false;
                                                    if (!empty($goal->sub_goals)) {
                                                        $effectiveAchieved = 0;
                                                        foreach ($goal->sub_goals as $sub_goal) {
                                                            $effectiveAchieved += (float)($sub_goal->score ?? 0);
                                                        }
                                                        $isCalculated = true;
                                                    }
                                                    $totalAchieved += $effectiveAchieved;
                                            ?>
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
                                                            <span class="badge <?= $isCalculated ? 'bg-soft-success' : 'bg-soft-primary' ?> rounded-pill px-3">
                                                                <?= number_format($effectiveAchieved, 2) ?>
                                                                <?php if ($isCalculated): ?>
                                                                    <small class="ms-1 text-white-50">(<?= lang('Hr.calculated') ?>)</small>
                                                                <?php endif; ?>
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
                                                    <?php if(empty($goal->sub_goals)): ?>
                                                        <?php if ($assignment->status == 'in_review' &&
                                                                (auth()->user()->inGroup('superadmin') ||
                                                                auth()->user()->inGroup('admin') ||
                                                                auth()->user()->inGroup('ceo'))): ?>
                                                            <td class="text-end pe-4" id="actions-<?= esc($goal->hash_id) ?>">
                                                                <?php if (empty($goal->score) || $isCalculated): // Allow override even if calculated ?>
                                                                    <button class="btn btn-sm btn-outline-primary rounded-pill text-capitalize"
                                                                        hx-get="<?= url_to('performance-addScore', $goal->hash_id) ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <?= $isCalculated ? lang('Hr.overrideScore') : lang('Hr.addScore') ?>
                                                                    </button>
                                                                <?php elseif (!empty($goal->score)): ?>
                                                                    <button class="btn btn-sm btn-outline-primary rounded-pill text-capitalize"
                                                                        hx-get="<?= url_to('performance-addScore', $goal->hash_id) ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <?= lang('Hr.editScore') ?>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </td>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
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
                                                            <?php if ($assignment->status == 'in_review' &&
                                                                    (auth()->user()->inGroup('superadmin') ||
                                                                    auth()->user()->inGroup('admin') ||
                                                                    auth()->user()->inGroup('ceo'))): ?>
                                                                <td class="text-end pe-4" id="actions-<?= esc($sub_goal->hash_id) ?>">
                                                                    <?php if (empty($sub_goal->score)): ?>
                                                                        <button class="btn btn-sm btn-outline-primary rounded-pill text-capitalize"
                                                                            hx-get="<?= url_to('performance-addScoreForSubGoal', $sub_goal->hash_id) ?>"
                                                                            hx-target="#modals-container"
                                                                            hx-trigger="click"
                                                                            hx-swap="innerHTML"
                                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                            <?= lang('Hr.addScore') ?>
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <button class="btn btn-sm btn-outline-primary rounded-pill text-capitalize"
                                                                            hx-get="<?= url_to('performance-addScoreForSubGoal', $sub_goal->hash_id) ?>"
                                                                            hx-target="#modals-container"
                                                                            hx-trigger="click"
                                                                            hx-swap="innerHTML"
                                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                            <?= lang('Hr.editScore') ?>
                                                                        </button>
                                                                    <?php endif; ?>
                                                                </td>
                                                            <?php endif; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                        <tfoot class="table">
                                            <tr class="bg-light-subtle">
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center text-dark fw-bold">
                                                        <div class="icon-shape bg-white border icon-sm me-2 shadow-sm">
                                                            <i data-lucide="sigma" class="text-primary" style="width:14px"></i>
                                                        </div>
                                                        <?= lang('Hr.totalPerformance') ?>
                                                    </div>
                                                </td>
                                                <td class="text-center py-3">
                                                    <div class="text-label mb-0" style="font-size: 0.65rem;"><?= lang('Hr.totalTarget') ?></div>
                                                    <span class="fw-bold text-dark"><?= number_format($totalTarget, 2) ?>%</span>
                                                </td>
                                                <td class="text-center py-3">
                                                    <div class="text-label mb-0" style="font-size: 0.65rem;"><?= lang('Hr.cumulativeScore') ?></div>
                                                    <?php
                                                    if ($assignment->status === 'completed' && $assignment->total_score !== null) {
                                                        $averageScoreRaw = (float)$assignment->total_score;
                                                        $performanceText = $assignment->performance_rating ?? lang('Hr.lowPerformance');
                                                    } else {
                                                        $averageScoreRaw = $totalAchieved;
                                                        if ($averageScoreRaw >= 100) {
                                                            $performanceText = lang('Hr.veryHighPerformance');
                                                        } elseif ($averageScoreRaw >= 90) {
                                                            $performanceText = lang('Hr.highPerformance');
                                                        } elseif ($averageScoreRaw >= 75) {
                                                            $performanceText = lang('Hr.encampingIntermediate');
                                                        } elseif ($averageScoreRaw >= 65) {
                                                            $performanceText = lang('Hr.satisfactoryPerformance');
                                                        } else {
                                                            $performanceText = lang('Hr.lowPerformance');
                                                        }
                                                    }
                                                    ?>
                                                    <span class="fw-bold text-primary fs-6 cumulative-score">
                                                        <?= number_format($averageScoreRaw, 2) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center py-3">
                                                    <div class="text-label mb-0" style="font-size: 0.65rem;"><?= lang('Hr.performanceRating') ?></div>
                                                    <div class="small text-muted mt-1" id="performance-text">
                                                        <?= esc($performanceText) ?>
                                                    </div>
                                                </td>
                                                <?php if ($assignment->status === 'in_review' && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                                                    <td class="text-end py-3">
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-primary rounded-pill text-capitalize complete-performance-btn"
                                                                data-hash="<?= esc($assignment->hash_id) ?>"
                                                                data-total-score="<?= number_format($averageScoreRaw, 2) ?>">
                                                            <?= lang('Hr.completed') ?>
                                                        </button>
                                                    </td>
                                                <?php endif; ?>
                                                <td class="text-end pe-4 py-3"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </x-admin-box>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                <x-admin-box>
                    <div class="text-center py-4 text-muted small"><?= lang('Hr.noAssignmentsFound') ?></div>
                </x-admin-box>
                <?php endif; ?>
                <div class="mt-5">
                    <div class="d-flex align-items-center mb-3">
                    <i data-lucide="users" class="text-primary me-2"></i>
                    <h5 class="fw-bold m-0 text-dark"><?= esc($department->title.' ' ?? 'Your Department') ?> </h5>
                    <?php $department_id = $department->id ?>
                </div>
                <style>
                    /* Card Styles */
                    .employee-assign-card { border: 1px solid #eef2f6; border-radius: 1rem; transition: all 0.2s ease; margin-bottom: 1rem; overflow: hidden; }
                    .employee-assign-card:hover { border-color: #d1d5db; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
                    
                    /* Header Customization */
                    .accordion-button:not(.collapsed) {box-shadow: none; }
                    .accordion-button::after { background-size: 1rem; }
                    .accordion-button:focus { box-shadow: none; border-color: rgba(0,0,0,0.125); }

                    /* Custom Checkbox */
                    .form-check-input-lg { width: 1.5rem; height: 1.5rem; cursor: pointer; border-radius: 0.4rem; border: 2px solid #cbd5e1; }
                    .form-check-input-lg:checked { background-color: #4338ca; border-color: #4338ca; }

                    /* Sortable Task Items */
                    .sortable-item { 
                        background: #ffffff; 
                        border: 1px solid #e2e8f0; 
                        border-radius: 0.75rem !important; 
                        margin-bottom: 0.5rem; 
                        padding: 0.75rem;
                        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
                    }
                    .handle { color: #94a3b8; cursor: grab; padding: 0 10px; }
                    .handle:active { cursor: grabbing; }

                    /* Tree indentation for nested items */
                    .nested-sortable { min-height: 10px; padding-left: 2rem; border-left: 2px dashed #e2e8f0; margin-left: 1.25rem; }
                    .btn-add-task:hover { background-color: #dcfce7; border-style: solid; }
                    /* Progress Bar Styling */
                    .weight-progress-container { width: 120px; }
                    .progress-sm { height: 6px; border-radius: 10px; background-color: #f1f5f9; }
                    .weight-counter { font-size: 0.7rem; font-weight: 700; }
                    
                    /* Error State */
                    .status-over { color: #ef4444 !important; }
                    .status-perfect { color: #10b981 !important; }
                    
                    /* Previous styles... */
                    .employee-assign-card { border: 1px solid #eef2f6; border-radius: 1rem; margin-bottom: 1rem; overflow: hidden; }
                    .icon-sm { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }

                    .stat-card {
                        background: #ffffff;
                        border: 1px solid #eef2f6;
                        border-radius: 1.25rem;
                        padding: 1.5rem;
                        transition: transform 0.2s ease;
                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
                    }
                    .stat-icon {
                        width: 48px;
                        height: 48px;
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 1rem;
                    }
                    .bg-soft-success { background-color: #ecfdf5; color: #10b981; }
                    .bg-soft-indigo { background-color: #eef2ff; color: #6366f1; }

                    /* Progress bar refinement */
                    .progress { 
                        background-color: #f1f5f9; 
                        border-radius: 10px; 
                        overflow: hidden; 
                    }
                    .transition-width { transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1); }

                </style>

               <x-admin-box>
                <div class="pb-3">
                    <div class="col-md-12">
                        <div class="stat-card border-start">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="stat-icon bg-soft-success">
                                    <i data-lucide="award"></i>
                                </div>
                                <span class="badge rounded-pill bg-soft-success px-3">
                                    <?= lang('Hr.averageAchievement') ?> <?= $employeeCountForAverage > 0 ? lang('Hr.basedOnXEmployees', [$employeeCountForAverage]) : '' ?>
                                </span>
                            </div>
                            <div class="d-flex align-items-baseline">
                                <h2 class="fw-bold text-dark mb-1"><?= $averageAchieved ?></h2>
                                <span class="text-muted ms-2">%</span>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <div class="flex-grow-1 me-2">
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar <?= $averageAchieved > 100 ? 'bg-warning' : 'bg-success' ?> transition-width"
                                             style="width: <?= min($averageAchieved, 100) ?>%"></div>
                                    </div>
                                </div>
                                <span class="small fw-bold <?= $averageAchieved > 100 ? 'text-warning' : 'text-success' ?> ms-3">
                                    <?= $averageAchieved ?>%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                    $assignedIds = [];
                    foreach ($assignments as $ass)
                        { $assignedIds[] = $ass->employee_id; }
                ?>
                <?php if (!empty($employeesResult)): ?>
                    
                    <form  method="post" action="<?= $adminLink.'saveTask/'. $performance->hash_id ?>">

                        <?= csrf_field() ?> 
                        <input type="hidden" name="assigned_id" value="<?= $assinedID ?>"></input>
                        <input type="hidden" name="performance_id" value="<?= $performance->id ?>"></input>
                        <input type="hidden" name="department_id" value="<?= $department_id ?>"></input>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="badge bg-soft-info px-3 py-2 text-primary">
                                <?= lang('Hr.available') ?>: <?= count($employeesResult) - count($assignedIds) ?>
                            </span>
                        </div>

                        <div class="accordion border-0" id="employeesAccordion">
                            <?php foreach ($employeesResult as $employee): ?>
                                <?php if (!in_array($employee->id, $assignedIds)): ?>
                                    <div class="employee-assign-card bg-white mb-3 rounded shadow-sm">
                                        <div class="accordion-header d-flex align-items-center px-3 py-1" id="heading<?= $employee->id ?>">
                                            

                                            <button class="accordion-button collapsed py-3 fw-semibold border-0" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapse<?= $employee->id ?>">
                                                <div class="d-flex align-items-center w-100">
                                                    <div class="icon-shape bg-soft-primary icon-sm me-3 fw-bold">
                                                        <?= substr($employee->first_name, 0, 1) ?>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="text-dark"><?= esc($employee->first_name . ' ' . $employee->last_name) ?></div>
                                                        <div class="small text-muted fw-normal">ID: <?= esc($employee->employee_code ?? 'N/A') ?></div>
                                                    </div>
                                                        <div class="text-secondary small p-2">
                                                            <!-- Target Weight Progress -->
                                                            <div class="mb-3">
                                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                                    <span class="text-muted small"><?= lang('Hr.targetWeight') ?>:</span>
                                                                    <strong id="totalWeight<?= $employee->id ?>" class="text-primary fw-bold">0%</strong>
                                                                    <span class="text-muted">/ 100%</span>
                                                                </div>
                                                                <div class="progress" style="height: 10px;">
                                                                    <div id="progressBar<?= $employee->id ?>"
                                                                         class="progress-bar bg-primary transition-width"
                                                                         role="progressbar"
                                                                         style="width: 0%"
                                                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                                                    </div>
                                                                    <div id="progressBarOver<?= $employee->id ?>"
                                                                         class="progress-bar bg-danger"
                                                                         role="progressbar"
                                                                         style="width: 0%">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Achieved Weight Progress (NEW) -->
                                                            <div>
                                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                                    <span class="text-muted small"><?= lang('Hr.achieved') ?>:</span>
                                                                    <strong id="totalAchieved<?= $employee->id ?>" class="text-success fw-bold">0%</strong>
                                                                    <span class="text-muted">/ 100%</span>
                                                                </div>
                                                                <div class="progress" style="height: 10px;">
                                                                    <div id="progressBarAchieved<?= $employee->id ?>"
                                                                         class="progress-bar bg-success transition-width"
                                                                         role="progressbar"
                                                                         style="width: 0%"
                                                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                                                    </div>
                                                                    <div id="progressBarAchievedOver<?= $employee->id ?>"
                                                                         class="progress-bar bg-warning"
                                                                         role="progressbar"
                                                                         style="width: 0%">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </div>
                                            </button>
                                        </div>

                                        <div id="collapse<?= $employee->id ?>" class="accordion-collapse collapse" data-bs-parent="#employeesAccordion">
                                            <div class="accordion-body bg-light-subtle pt-0">
                                                <hr class="mt-0 opacity-5">

                                                <!-- Per-Employee Progress Bar -->
                                                <div class="mb-4">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                                        <label class="text-label small fw-semibold"><?= lang('Hr.goalWeightAllocation') ?></label>
                                                        
                                                    </div>

                                                    <small class="text-muted d-block mt-1 text-end">
                                                        <span class="d-none" id="progressText<?= $employee->id ?>">0</span>
                                                    </small>
                                                </div>

                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <label class="text-label small"><i data-lucide="list-checks" class="me-1" style="width:14px"></i><?= lang('Hr.tasks') ?></label>
                                                    
                                                </div>

                                                <ul class="nested-sortable list-group" id="sortable<?= $employee->id ?>">
                                                    <!-- Tasks will be added here -->
                                                </ul>

                                                <input type="hidden" name="tasks[<?= $employee->id ?>]" id="tasksHidden<?= $employee->id ?>" value="[]">
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        
                      
                    


                        <script src="https://cdnjs.cloudflare.com/ajax/libs/nestedSortable/2.0.0/jquery.mjs.nestedSortable.min.js"></script> 
                        <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
                        <script>
                            // Store existing evaluations per employee
                            const existingEvaluations = <?= json_encode($performancesEvaluation ?? []) ?>;
                            
                            // Group evaluations by employee_id
                            const evaluationsByEmployee = {};
                            existingEvaluations.forEach(eval => {
                                if (!evaluationsByEmployee[eval.employee_id]) {
                                    evaluationsByEmployee[eval.employee_id] = [];
                                }
                                evaluationsByEmployee[eval.employee_id].push(eval);
                            });

                            function refreshIcons() {
                                if (window.lucide) lucide.createIcons();
                            }
                            
                            // Update progress bar for an employee
                            function updateEmployeeProgress(empId) {
                                const pointsInputs = document.querySelectorAll(`#sortable${empId} .task-points`);
                                const achievedInputs = document.querySelectorAll(`#sortable${empId} .task-achieved-weight`);

                                let totalTarget = 0;
                                let totalAchieved = 0;

                                pointsInputs.forEach(input => {
                                    const val = parseFloat(input.value) || 0;
                                    totalTarget += val;
                                });

                                achievedInputs.forEach(input => {
                                    const val = parseFloat(input.value) || 0;
                                    totalAchieved += val;
                                });

                                // Update Target Weight Progress
                                const totalWeightEl = document.getElementById(`totalWeight${empId}`);
                                const progressBar = document.getElementById(`progressBar${empId}`);
                                const progressBarOver = document.getElementById(`progressBarOver${empId}`);

                                totalWeightEl.textContent = totalTarget + '%';

                                if (totalTarget <= 100) {
                                    progressBar.style.width = totalTarget + '%';
                                    progressBarOver.style.width = '0%';
                                    progressBar.classList.replace('bg-danger', 'bg-primary');
                                } else {
                                    progressBar.style.width = '100%';
                                    progressBarOver.style.width = (totalTarget - 100) + '%';
                                    progressBar.classList.replace('bg-primary', 'bg-danger');
                                }

                                // Update Achieved Progress (NEW)
                                const totalAchievedEl = document.getElementById(`totalAchieved${empId}`);
                                const progressBarAchieved = document.getElementById(`progressBarAchieved${empId}`);
                                const progressBarAchievedOver = document.getElementById(`progressBarAchievedOver${empId}`);

                                totalAchievedEl.textContent = totalAchieved + '%';

                                if (totalAchieved <= 100) {
                                    progressBarAchieved.style.width = totalAchieved + '%';
                                    progressBarAchievedOver.style.width = '0%';
                                    progressBarAchieved.classList.remove('bg-warning');
                                    progressBarAchieved.classList.add('bg-success');
                                } else {
                                    progressBarAchieved.style.width = '100%';
                                    progressBarAchievedOver.style.width = (totalAchieved - 100) + '%';
                                    progressBarAchieved.classList.remove('bg-success');
                                    progressBarAchieved.classList.add('bg-warning');
                                }
                            }
                            
                            // Serialize the task list (nested)
                            function serializeSortable(ul) {
                                let items = [];
                                Array.from(ul.children).forEach(li => {
                                    let textInput = li.querySelector('.task-text');
                                    let pointsInput = li.querySelector('.task-points');
                                    let achievedInput = li.querySelector('.task-achieved-weight');
                                    let childrenUl = li.querySelector('.nested-sortable');
                                    items.push({
                                        text: textInput ? textInput.value.trim() : '',
                                        points: pointsInput ? pointsInput.value : '',
                                        achieved: achievedInput ? achievedInput.value : '',
                                        children: childrenUl ? serializeSortable(childrenUl) : []
                                    });
                                });
                                return items;
                            }
                            
                            // Update hidden input for a specific employee
                            function updateHiddenTasks(empId) {
                                const rootUl = document.getElementById('sortable' + empId);
                                const hidden = document.getElementById('tasksHidden' + empId);
                                hidden.value = JSON.stringify(serializeSortable(rootUl));
                            }
                            
                            // Create task element (used for both new and existing tasks)
                            function createTaskElement(empId, taskText = '', taskPoints = '', taskAchieved = '') {
                                const li = document.createElement('li');
                                li.className = 'list-group-item sortable-item border-0 py-2';
                                li.innerHTML = `
                                    <div class="d-flex align-items-center gap-2">
                                        
                                        <input type="text" class="form-control form-control-sm task-text border-0 bg-light" placeholder="<?= lang('Hr.defineGoalTaskTitle') ?>" value="${taskText}" readonly>
                                        <div class="input-group input-group-sm" style="width: 140px;">
                                            <span class="input-group-text bg-white border-0 text-muted">%</span>
                                            <input type="number" class="form-control border-0 bg-light task-points" placeholder="<?= lang('Hr.weight') ?>" min="0" step="1" value="${taskPoints}" readonly>
                                        </div>

                                         <!-- Achieved Weight -->
                                        <div class="input-group input-group-sm" style="width: 140px;">
                                            <span class="input-group-text bg-white border-0 text-muted">%</span>
                                            <input type="number" class="form-control border-0 bg-light task-achieved-weight" placeholder="<?= lang('Hr.achievedWeight') ?>" min="0" max="100" step="1" value="${taskAchieved}" readonly>
                                        </div>
                                    </div>
                                    <ul class="nested-sortable list-group mt-2 ps-4"></ul>
                                `;
                                
                                // Initialize nested sortable
                                const nestedUl = li.querySelector('.nested-sortable');
                                initSortable(nestedUl, empId);
                                
                                // Live update on input change
                                li.querySelectorAll('.task-text, .task-points, .task-achieved-weight').forEach(input => {
                                            input.addEventListener('input', () => {
                                                updateHiddenTasks(empId);
                                                updateEmployeeProgress(empId);
                                            });
                                        });
                                
                                return li;
                            }
                            
                            // Load existing tasks for an employee
                            function loadExistingTasks(empId) {
                                const sortable = document.getElementById('sortable' + empId);
                                const evaluations = evaluationsByEmployee[empId] || [];
                                
                                evaluations.forEach(eval => {
                                    const li = createTaskElement(
                                        empId, 
                                        eval.task || '', 
                                        eval.target_weight || '', 
                                        eval.achieved_weight || ''  // new
                                    );
                                    sortable.appendChild(li);
                                });
                                
                                updateHiddenTasks(empId);
                                updateEmployeeProgress(empId);
                                refreshIcons();
                            }
                            
                            // Initialize sortable
                            function initSortable(el, empId) {
                                new Sortable(el, {
                                    group: 'nested',
                                    animation: 150,
                                    handle: '.handle',
                                    fallbackOnBody: true,
                                    swapThreshold: 0.65,
                                    onEnd: function() {
                                        updateHiddenTasks(empId);
                                        updateEmployeeProgress(empId);
                                    }
                                });
                            }
                            
                            // Initialize all existing sortables and load saved tasks
                            document.querySelectorAll('.nested-sortable').forEach(el => {
                                const empId = el.id.replace('sortable', '');
                                initSortable(el, empId);
                                loadExistingTasks(empId); // Load existing tasks
                            });
                            
                            // Add Task Button
                            document.querySelectorAll('.add-task').forEach(btn => {
                                btn.addEventListener('click', function() {
                                    const empId = this.dataset.employeeId;
                                    const sortable = document.getElementById('sortable' + empId);
                                    const li = createTaskElement(empId);
                                    sortable.appendChild(li);
                                    updateHiddenTasks(empId);
                                    updateEmployeeProgress(empId);
                                    refreshIcons();
                                });
                            });
                            
                            // Also update on any manual input (in case)
                            document.addEventListener('input', function(e) {
                                if (e.target.matches('.task-text, .task-points, .task-achieved-weight')) {
                                    const li = e.target.closest('.sortable-item');
                                    if (li) {
                                        const sortable = li.closest('.nested-sortable');
                                        if (sortable) {
                                            const empId = sortable.id.replace('sortable', '');
                                            updateHiddenTasks(empId);
                                            updateEmployeeProgress(empId);
                                        }
                                    }
                                }
                            });
                            
                            // Final serialize on submit (safety net)
                            document.querySelector('form').addEventListener('submit', function() {
                                document.querySelectorAll('.nested-sortable[id^="sortable"]').forEach(root => {
                                    const empId = root.id.replace('sortable', '');
                                    updateHiddenTasks(empId);
                                });
                            });
                            
                            refreshIcons();
                        </script>


                        <style>
                            .transition-width { transition: width 0.4s ease; }
                        </style>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="icon-shape bg-soft-secondary mx-auto mb-3"><i data-lucide="users-2"></i></div>
                            <p class="text-muted"><?= lang('Hr.noEmployeesAvailable') ?></p>
                        </div>
                    <?php endif; ?>
                </form>
            </x-admin-box>
                               
            </div>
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
                        <div class="text-center py-4 text-muted small"><?= lang('Hr.noAttachmentsFound') ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<script>
    lucide.createIcons();
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {

    // Submit Performance with Confirmation
    $('.submit-performance-btn').on('click', function(e) {
        e.preventDefault();

        const hashId = $(this).data('hash');
        if (!hashId) {
            Swal.fire('<?= lang('Hr.error') ?>', '<?= lang('Hr.performanceIdMissing') ?>', 'error');
            return;
        }

        const submitUrl = '<?= $adminLink.'submitDepartmentPerformance/'.$hashId ?>';

        Swal.fire({
            title: '<?= lang('Hr.submitPerformanceConfirmation') ?>',
            text: '<?= lang('Hr.submitPerformanceText') ?>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<?= lang('Hr.submitIt') ?>',
            cancelButtonText: '<?= lang('Hr.cancel') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: '<?= lang('Hr.submitting') ?>',
                    text: '<?= lang('Hr.pleaseWaitSubmit') ?>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const csrfTokenName = '<?= csrf_token() ?>';
                const csrfHash = '<?= csrf_hash() ?>';

                fetch(submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfTokenName,
                        'X-CSRF-TOKEN-HASH': csrfHash
                    },
                    body: JSON.stringify({
                        [csrfTokenName]: csrfHash
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '<?= lang('Hr.submittedSuccessfully') ?>',
                            text: data.message || '<?= lang('Hr.performanceSubmitted') ?>',
                            icon: 'success'
                        }).then(() => {
                            location.reload(); // Refresh to reflect new status
                        });
                    } else {
                        throw new Error(data.message || '<?= lang('Hr.somethingWentWrong') ?>');
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: '<?= lang('Hr.submissionFailed') ?>',
                        text: error.message || '<?= lang('Hr.somethingWentWrong') ?>',
                        icon: 'error'
                    });
                    console.error('Submit error:', error);
                });
            }
        });
    });

});

</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    updateCumulativeScore();
});
</script>

<script>
$(document).ready(function() {
    $('.complete-performance-btn').on('click', function(e) {
        e.preventDefault();
        
        const hashId = $(this).data('hash');
        const totalScore = $(this).data('total-score'); // Get total score from data attribute

        Swal.fire({
            title: '<?= lang('Hr.savePerformanceConfirmation') ?>',
            text: '<?= lang('Hr.savePerformanceText') ?>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<?= lang('Hr.save') ?>',
            cancelButtonText: '<?= lang('Hr.cancel') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: '<?= lang('Hr.saving') ?>',
                    text: '<?= lang('Hr.pleaseWaitSave') ?>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const csrfTokenName = '<?= csrf_token() ?>';
                const csrfHash = '<?= csrf_hash() ?>';
                const completeUrl = '<?= url_to('performance-completePerformnace', '') ?>/' + hashId;

                fetch(completeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfTokenName,
                        'X-CSRF-TOKEN-HASH': csrfHash
                    },
                    body: JSON.stringify({
                        [csrfTokenName]: csrfHash,
                        total_score: totalScore  // Send total score
                    })
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network error');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '<?= lang('Hr.saved') ?>',
                            text: data.message || '<?= lang('Hr.performanceSaved') ?>',
                            icon: 'success'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        throw new Error(data.message || '<?= lang('Hr.somethingWentWrong') ?>');
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: '<?= lang('Hr.error') ?>',
                        text: error.message || '<?= lang('Hr.somethingWentWrong') ?>',
                        icon: 'error'
                    });
                });
            }
        });
    });
});
</script>

<?php $this->endSection() ?>