<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <form method="post" action="<?= $adminLink . 'exit-questionnaire/save/' . ($exit['hash_id'] ?? $exit['id']) ?>">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.exitQuestionnaireTitle') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.name') ?></label>
                        <div class="form-control-plaintext fw-semibold">
                            <?= esc($employeeName) ?>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.exitType') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['exit_type'] ?? '') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.lastWorkingDate') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['last_working_date'] ?? '') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="exit_questionnaire_text">
                            <?= lang('Hr.exitQuestionnaireLabel') ?>
                        </label>
                        <textarea
                            id="exit_questionnaire_text"
                            name="answer_text"
                            class="form-control summernote"
                            rows="10"
                        ><?= isset($questionnaire['answer_text']) ? esc($questionnaire['answer_text'], 'raw') : '' ?></textarea>
                        <div class="form-text">
                            <?= lang('Hr.exitQuestionnaireHelp') ?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Hr.saveExitQuestionnaire') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    $(function () {
        if (typeof $.fn.summernote !== 'undefined') {
            $('#exit_questionnaire_text').summernote({
                height: 250,
                tabsize: 2,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        }
    });
</script>
