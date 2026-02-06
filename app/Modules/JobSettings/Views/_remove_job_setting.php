<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Remove Job Settings</h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5>Are you sure?</h5>
                    <p class="text-muted mb-2">
                        This will remove the current job evaluation settings for the company.
                    </p>
                    <?php if (! empty($jobSettings)) : ?>
                        <p class="small mb-0">
                            External total:
                            <strong>
                                <?= number_format(
                                    (float) (($jobSettings->external_interview_weight ?? 0)
                                        + ($jobSettings->external_written_exam_weight ?? 0)
                                        + ($jobSettings->external_technical_exam_weight ?? 0)),
                                    2
                                ) ?>%
                            </strong><br>
                            Internal total:
                            <strong>
                                <?= number_format(
                                    (float) (($jobSettings->internal_exam_weight ?? 0)
                                        + ($jobSettings->internal_interview_weight ?? 0)
                                        + ($jobSettings->internal_performance_weight ?? 0)
                                        + ($jobSettings->internal_personnel_file_weight ?? 0)),
                                    2
                                ) ?>%
                            </strong>
                        </p>
                    <?php endif; ?>
                    <p class="text-danger small mt-3 mb-0">
                        This action cannot be undone.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <form action="#" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Remove Job Settings</button>
                </form>
            </div>
        </div>
    </div>
</div>