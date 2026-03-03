<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <form
            method="post"
            action="<?= esc($action) ?>"
            enctype="multipart/form-data"
            hx-post="<?= esc($action) ?>"
            hx-target="#modals-container"
            hx-swap="innerHTML"
            hx-encoding="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="exitModalLabel"><?= lang('Hr.exitApplicationForm') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body border-0">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name"><?= lang('Hr.name') ?></label>
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                readonly
                                value="<?= old('name', $fullName ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="exit_type"><?= lang('Hr.exitType') ?></label>
                            <?php $selectedExitType = old('exit_type', $exit['exit_type'] ?? 'resignation'); ?>
                            <select class="form-select" id="exit_type" name="exit_type">
                                <option value="resignation" <?= $selectedExitType === 'resignation' ? 'selected' : '' ?>>
                                    <?= lang('Hr.exitTypeResignation') ?>
                                </option>
                                <option value="termination" <?= $selectedExitType === 'termination' ? 'selected' : '' ?>>
                                    <?= lang('Hr.exitTypeTermination') ?>
                                </option>
                                <option value="retirement" <?= $selectedExitType === 'retirement' ? 'selected' : '' ?>>
                                    <?= lang('Hr.exitTypeRetirement') ?>
                                </option>
                                <option value="end_of_contract" <?= $selectedExitType === 'end_of_contract' ? 'selected' : '' ?>>
                                    <?= lang('Hr.exitTypeEndOfContract') ?>
                                </option>
                                <option value="other" <?= $selectedExitType === 'other' ? 'selected' : '' ?>>
                                    <?= lang('Hr.exitTypeOther') ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="last_working_date"><?= lang('Hr.lastWorkingDate') ?></label>
                            <input
                                type="date"
                                class="form-control"
                                id="last_working_date"
                                name="last_working_date"
                                value="<?= old('last_working_date', $exit['last_working_date'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label for="reason_text"><?= lang('Hr.reason') ?></label>
                            <textarea
                                class="form-control"
                                id="reason_text"
                                name="reason_text"
                                rows="5"><?= old('reason_text', $exit['reason_text'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 mt-3">
                            <label for="letter_file"><?= lang('Hr.letterFile') ?></label>
                            <input
                                type="file"
                                class="form-control"
                                id="letter_file"
                                name="letter_file"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <?php if (! empty($exit['letter_file'] ?? null)): ?>
                                <?php
                                    $storedPath     = $exit['letter_file'];
                                    $normalizedPath = str_replace('\\', '/', $storedPath);
                                    if (strpos($normalizedPath, 'public/') === 0) {
                                        $normalizedPath = substr($normalizedPath, strlen('public/'));
                                    }
                                ?>
                                <small class="text-muted d-block mt-1">
                                    <a href="<?= base_url($normalizedPath) ?>" target="_blank">
                                        <?= basename($normalizedPath) ?>
                                    </a>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Hr.submitExitRequest') ?>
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
            $('#reason_text').summernote({
                height: 200,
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
