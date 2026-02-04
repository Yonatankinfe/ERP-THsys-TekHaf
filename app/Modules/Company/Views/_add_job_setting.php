<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Company.addJobSettings') ?></h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <form action="<?= site_url(ADMIN_AREA . '/settings/company/job-settings/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body border-0">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <h6 class="fw-semibold mb-3"><?= lang('Company.externalJobEvaluation') ?></h6>
                            <p class="text-muted small mb-3">
                                <?= lang('Company.externalJobEvaluationDesc') ?>
                            </p>

                            <div class="mb-3">
                                <label for="external_interview_weight" class="form-label"><?= lang('Company.interview') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="external_interview_weight"
                                       name="external_interview_weight"
                                       value="<?= esc(old('external_interview_weight', $jobSettings->external_interview_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="external_written_exam_weight" class="form-label"><?= lang('Company.writtenExam') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="external_written_exam_weight"
                                       name="external_written_exam_weight"
                                       value="<?= esc(old('external_written_exam_weight', $jobSettings->external_written_exam_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="external_technical_exam_weight" class="form-label"><?= lang('Company.technicalExam') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="external_technical_exam_weight"
                                       name="external_technical_exam_weight"
                                       value="<?= esc(old('external_technical_exam_weight', $jobSettings->external_technical_exam_weight ?? '')) ?>">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <h6 class="fw-semibold mb-3"><?= lang('Company.internalJobEvaluation') ?></h6>
                            <p class="text-muted small mb-3">
                                <?= lang('Company.internalJobEvaluationDesc') ?>
                            </p>

                            <div class="mb-3">
                                <label for="internal_exam_weight" class="form-label"><?= lang('Company.writtenExam') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="internal_exam_weight"
                                       name="internal_exam_weight"
                                       value="<?= esc(old('internal_exam_weight', $jobSettings->internal_exam_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="internal_technical_exam_weight" class="form-label"><?= lang('Company.technicalExam') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="internal_technical_exam_weight"
                                       name="internal_technical_exam_weight"
                                       value="<?= esc(old('internal_technical_exam_weight', $jobSettings->internal_technical_exam_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="internal_interview_weight" class="form-label"><?= lang('Company.interview') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="internal_interview_weight"
                                       name="internal_interview_weight"
                                       value="<?= esc(old('internal_interview_weight', $jobSettings->internal_interview_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="internal_performance_weight" class="form-label"><?= lang('Company.performance') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="internal_performance_weight"
                                       name="internal_performance_weight"
                                       value="<?= esc(old('internal_performance_weight', $jobSettings->internal_performance_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="internal_tenure_weight" class="form-label"><?= lang('Company.experienceTenure') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="internal_tenure_weight"
                                       name="internal_tenure_weight"
                                       value="<?= esc(old('internal_tenure_weight', $jobSettings->internal_tenure_weight ?? '')) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="internal_personnel_file_weight" class="form-label"><?= lang('Company.personnelFileQuality') ?> (%)</label>
                                <input type="number"
                                       min="0" max="100" step="0.01"
                                       class="form-control"
                                       id="internal_personnel_file_weight"
                                       name="internal_personnel_file_weight"
                                       value="<?= esc(old('internal_personnel_file_weight', $jobSettings->internal_personnel_file_weight ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <?php if (session('errors')): ?>
                        <div class="alert alert-danger mt-3">
                            <?php foreach (session('errors') as $error): ?>
                                <div><?= esc($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-outline-primary rounded-pill"><?= lang('Company.save') ?></button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>