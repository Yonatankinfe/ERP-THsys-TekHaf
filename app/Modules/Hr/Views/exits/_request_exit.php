<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-sm-down">
        <form
            id="exit-request-form"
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

                <div class="modal-body">
                    <style>
                        @media (max-width: 576px) {
                            .odoo-stepper {
                                flex-wrap: nowrap;
                            }
                            .odoo-stepper .step {
                                min-width: 90px;
                                padding: 8px 12px 8px 20px;
                                font-size: 0.85rem;
                            }
                        }
                    </style>
                    <?php
                        $status = strtolower((string) (($exit['status'] ?? null) ?: 'draft'));
                    ?>
                    <div class="mb-3 overflow-auto" style="max-width: 100%;">
                        <ul class="odoo-stepper flex-nowrap" style="min-width: max-content;">
                            <li class="step <?= $status === 'draft' ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                            <li class="step <?= in_array($status, ['submitted', 'pending_approval', 'interview_pending'], true) ? 'active' : '' ?>"><?= lang('Hr.statusSubmitted') ?></li>
                            <li class="step <?= $status === 'pending_approval' ? 'active' : '' ?>"><?= lang('Hr.statusPendingApproval') ?></li>
                            <li class="step <?= in_array($status, ['interview_pending', 'interview_completed'], true) ? 'active' : '' ?>"><?= lang('Hr.statusExitInterview') ?></li>
                            <li class="step <?= $status === 'clearing' ? 'active' : '' ?>"><?= lang('Hr.statusClearing') ?></li>
                            <li class="step <?= $status === 'completed' ? 'active' : '' ?>"><?= lang('Hr.statusCompleted') ?></li>
                            <li class="step <?= in_array($status, ['terminated', 'rejected'], true) ? 'active' : '' ?>"><?= lang('Hr.statusTerminated') ?> / <?= lang('Hr.statusRejected') ?></li>
                        </ul>
                    </div>
                    <?php if (! empty($formError ?? null)): ?>
                        <div class="alert alert-danger">
                            <?= esc((string) $formError) ?>
                        </div>
                    <?php endif; ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name"><?= lang('Hr.name') ?></label>
                            <?php if (! empty($canSelectEmployee ?? null)): ?>
                                <?php
                                    $selectedEmployeeHashId = old('employee_hash_id', $selectedEmployeeHashId ?? ($employee->hash_id ?? ''));
                                ?>
                                <input type="hidden" name="employee_hash_id" id="employee_hash_id" value="<?= esc($selectedEmployeeHashId) ?>">
                                <select class="form-select employee-search" id="employee_select" name="employee_select">
                                    <option value="">Select Employee</option>
                                    <?php foreach (($employees ?? []) as $emp): ?>
                                        <?php
                                            $empFirst = trim((string) ($emp->first_name ?? ''));
                                            $empLast  = trim((string) ($emp->last_name ?? ''));
                                            $empName  = trim($empFirst . ' ' . $empLast);
                                            $empCode  = trim((string) ($emp->employee_code ?? ''));
                                            $label    = $empName;
                                            if ($empCode !== '') {
                                                $label .= ' (' . $empCode . ')';
                                            }
                                        ?>
                                        <option
                                            value="<?= esc($emp->hash_id ?? '') ?>"
                                            <?= $selectedEmployeeHashId === ($emp->hash_id ?? '') ? 'selected' : '' ?>
                                            data-employee-code="<?= esc($empCode) ?>">
                                            <?= esc($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    readonly
                                    value="<?= old('name', $fullName ?? '') ?>">
                            <?php endif; ?>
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
                                type="text"
                                class="form-control"
                                id="last_working_date"
                                name="last_working_date"
                                autocomplete="off"
                                placeholder="YYYY-MM-DD"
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
                    <button id="exit-request-submit-btn" type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Hr.submitExitRequest') ?>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #exit-request-submit-btn[disabled] {
        opacity: .6;
        cursor: not-allowed;
    }

    #exit-request-submit-btn .htmx-indicator {
        display: none;
    }

    #exit-request-submit-btn[disabled] .htmx-indicator,
    #exit-request-submit-btn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    document.addEventListener('htmx:beforeRequest', function (evt) {
        var form = evt.target;
        if (!form || form.id !== 'exit-request-form') {
            return;
        }

        var btn = document.getElementById('exit-request-submit-btn');
        if (btn) {
            btn.disabled = true;
        }
    });

    document.addEventListener('htmx:afterRequest', function (evt) {
        var form = evt.target;
        if (!form || form.id !== 'exit-request-form') {
            return;
        }

        var btn = document.getElementById('exit-request-submit-btn');
        if (btn) {
            btn.disabled = false;
        }
    });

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

        var employeeSelect = document.getElementById('employee_select');
        if (employeeSelect && typeof TomSelect !== 'undefined' && !employeeSelect.tomselect) {
            new TomSelect(employeeSelect, {
                controlClass: 'ts-control form-control',
                copyClassesToDropdown: false,
                allowEmptyOption: true,
                create: false,
                onChange: function (value) {
                    var hidden = document.getElementById('employee_hash_id');
                    if (hidden) {
                        hidden.value = value || '';
                    }
                }
            });
        }
    });

    (function () {
        if (typeof flatpickr === 'undefined') {
            return;
        }

        var el = document.getElementById('last_working_date');
        if (!el) {
            return;
        }

        if (el._flatpickr) {
            el._flatpickr.destroy();
        }

        flatpickr(el, {
            enableTime: false,
            dateFormat: 'Y-m-d',
            disableMobile: true,
            allowInput: true,
        });
    })();
</script>
