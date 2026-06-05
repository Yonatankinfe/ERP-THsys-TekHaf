<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="resolutionForm" method="post" action="<?= $adminLink . 'finalAppealDecision/' . esc($grievance->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resolveModalLabel"><?= lang('Hr.finalDecision') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Hr.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="final_decision"><?= lang('Hr.finalDecision') ?></label>
                        <input type="text" class="form-control" id="final_decision" name="final_decision" required>
                    </div>

                    <div class="mb-3">
                        <label for="resolution_date"><?= lang('Hr.resolutionDate') ?></label>
                        <input type="date" class="form-control" id="resolution_date" name="resolution_date" required>
                    </div>

                    <div>
                        <ul class="nav nav-underline mb-3" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-normal" id="action-tab" data-bs-toggle="tab" data-bs-target="#action-tab-pane" type="button" role="tab" aria-controls="action-tab-pane">
                                    <?= lang('Hr.actionTaken') ?>
                                </button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-normal" id="comment-tab" data-bs-toggle="tab" data-bs-target="#comment-tab-pane" type="button" role="tab" aria-controls="comment-tab-pane">
                                    <?= lang('Hr.hrComment') ?>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="action-tab-pane" role="tabpanel" aria-labelledby="action-tab" tabindex="0">
                                <div class="form-floating">
                                    <textarea class="form-control" id="action_taken" name="action_taken" style="height: 120px"></textarea>
                                    <label for="action_taken"></label>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="comment-tab-pane" role="tabpanel" aria-labelledby="comment-tab" tabindex="0">
                                <div class="form-floating">
                                    <textarea class="form-control" id="comment" name="comment" style="height: 120px"></textarea>
                                    <label for="comment"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.resolve') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
flatpickr("#resolution_date", {
    enableTime: false,
    dateFormat: "Y-m-d",
    disableMobile: "true",
    "locale": {
        "firstDayOfWeek": 1
    },
});
</script>
