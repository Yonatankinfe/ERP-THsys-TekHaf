<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Job Settings</h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php if (! empty($jobSettings)) : ?>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <h6 class="fw-semibold mb-3">External Job Evaluation</h6>
                            <dl class="row mb-0">
                                <dt class="col-7">Interview</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->external_interview_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7">Written Exam</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->external_written_exam_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7">Technical Exam</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->external_technical_exam_weight ?? 0), 2) ?>%
                                </dd>
                            </dl>
                        </div>

                        <div class="col-lg-6">
                            <h6 class="fw-semibold mb-3">Internal Job Evaluation</h6>
                            <dl class="row mb-0">
                                <dt class="col-7">Exam / Technical / Written</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_exam_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7">Interview</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_interview_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7">Performance</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_performance_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7">Personnel File Quality</dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_personnel_file_weight ?? 0), 2) ?>%
                                </dd>
                            </dl>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="text-center text-muted py-4">
                        <p class="mb-1">No job settings configured.</p>
                        <p class="small mb-0">Use the “Add Job Settings” button to create them.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
</div>