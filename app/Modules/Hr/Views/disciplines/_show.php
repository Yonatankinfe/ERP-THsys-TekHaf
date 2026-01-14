<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="disciplineModalLabel"><?= lang('Hr.caseDetails') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Hr.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <?php
                // --- Helper PHP Logic ---
                $employee = null;
                foreach ($employeesAll as $e) {
                    if ($e->employee_id == $discipline->employee_id) {
                        $employee = $e;
                        break;
                    }
                }
                
                $fullName = $employee ? trim($employee->first_name . ' ' . $employee->last_name) : 'N/A';
                $caseID = $discipline->case_id ?? 'N/A';

                $offenceTypeText = ucfirst(str_replace('_', ' ', $discipline->offence_type ?? 'N/A'));
                
                $severityClass = match($discipline->severity) {
                    'low' => 'bg-success-subtle text-success-emphasis',
                    'medium' => 'bg-warning-subtle text-warning-emphasis',
                    'high' => 'bg-danger-subtle text-danger-emphasis',
                    'critical' => 'bg-dark text-white',
                    default => 'bg-secondary-subtle text-secondary-emphasis'
                };
                $severityText = ucfirst($discipline->severity ?? 'N/A');
                
                $statusClass = match($discipline->status) {
                    'pending' => 'bg-warning-subtle text-warning-emphasis',
                    'under_investigation' => 'bg-info-subtle text-info-emphasis',
                    'resolved' => 'bg-success-subtle text-success-emphasis',
                    'appealed' => 'bg-secondary-subtle text-secondary-emphasis',
                    'closed' => 'bg-danger-subtle text-danger-emphasis',
                    default => 'bg-secondary-subtle text-secondary-emphasis'
                };
                $statusText = ucfirst(str_replace('_', ' ', $discipline->status ?? 'N/A'));
                
                $dateOfIncident = $discipline->date_of_incident ? date('M j, Y', strtotime($discipline->date_of_incident)) : 'N/A';
                $dateReported = $discipline->date_reported ? date('M j, Y', strtotime($discipline->date_reported)) : 'N/A';
                
                $policyViolated = $discipline->policy_violated ?? 'N/A';
                $description = nl2br(esc($discipline->description ?? ''));
                $findingsSummary = nl2br(esc($discipline->findings_summary ?? ''));
                $actionDetails = nl2br(esc($discipline->action_details ?? ''));
                ?>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary-subtle text-primary-emphasis rounded-3 p-2 me-3">
                                <i data-lucide="shield-alert" style="width:24px; height:24px;"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0"><?= esc($fullName) ?></h5>
                                <small class="text-muted"><?= lang('Hr.caseDetails') ?></small>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.employeeCode') ?></label>
                                <p class="fw-medium mb-0"><?= esc($caseID) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.offenceType') ?></label>
                                <p class="fw-medium mb-0"><?= esc($offenceTypeText) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.severity') ?></label>
                                <p class="mb-0">
                                    <span class="badge <?= $severityClass ?> rounded-pill"><?= esc($severityText) ?></span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.status') ?></label>
                                <p class="mb-0">
                                    <span class="badge <?= $statusClass ?> rounded-pill"><?= esc($statusText) ?></span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.dateReported') ?></label>
                                <p class="fw-medium mb-0"><?= esc($dateReported) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.dateOfIncident') ?></label>
                                <p class="fw-medium mb-0"><?= esc($dateOfIncident) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <ul class="nav nav-pills nav-fill mb-3" id="disciplineTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details-tab-pane" type="button" role="tab" aria-controls="details-tab-pane" aria-selected="true">
                            <i data-lucide="file-text" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Hr.tabDetails') ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="investigation-tab" data-bs-toggle="tab" data-bs-target="#investigation-tab-pane" type="button" role="tab" aria-controls="investigation-tab-pane" aria-selected="false">
                            <i data-lucide="search" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Hr.tabInvestigation') ?>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="disciplineTabContent">
                    <div class="tab-pane fade show active" id="details-tab-pane" role="tabpanel" aria-labelledby="details-tab" tabindex="0">
                        <div class="card border-0">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted"><?= lang('Hr.description') ?></h6>
                                <p><?= $discipline->description  ?></p>
                            </div>
                        </div>
                        <?php if ($policyViolated !== 'N/A' && !empty($policyViolated)): ?>
                        <div class="card border-0 mt-3">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted"><?= lang('Hr.policyViolated') ?></h6>
                                <p class="card-text fw-medium"><?= esc($policyViolated) ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane fade" id="investigation-tab-pane" role="tabpanel" aria-labelledby="investigation-tab" tabindex="0">
                        <div class="card border-0">
                            <div class="card-body">
                                <?php if ($findingsSummary): ?>
                                <h6 class="card-subtitle mb-2 text-muted"><?= lang('Hr.findingsSummary') ?></h6>
                                <p class="card-text"><?= esc($findingsSummary) ?></p>
                                <?php endif; ?>
                                
                                <?php if ($actionDetails): ?>
                                <h6 class="card-subtitle mb-2 text-muted <?= $findingsSummary ? 'mt-3' : '' ?>"><?= lang('Hr.actionDetails') ?></h6>
                                <p class="card-text"><?= $actionDetails ?></p>
                                <?php endif; ?>
                                
                                <?php if (!$findingsSummary && !$actionDetails): ?>
                                <p class="text-muted"><?= lang('Hr.noInvestigationData') ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>