<?php $selected_category = old('category', $grievance->category ?? ''); ?>
<?php $is_other = ($selected_category !== '' && !in_array($selected_category, [
    lang('Hr.categoryWorkplaceHarassment'),
    lang('Hr.categoryDiscrimination'),
    lang('Hr.categoryUnfairTreatment'),
    lang('Hr.categoryPayAndBenefits'),
    lang('Hr.categoryHealthAndSafety'),
    lang('Hr.categoryPromotion'),
    lang('Hr.categoryCareerDevelopment'),
    lang('Hr.categoryLeaveAndAttendance')
])); ?>
<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/hr/grievances') ?>" class="back">&larr; <?= lang('Hr.grievanceTitle') ?></a>
    <h2><?= !is_null($grievance->id ?? null) ? lang('Hr.editgrievance') : lang('Hr.newgrievance') ?></h2> 
</x-page-head>
<form action="<?= $adminLink . 'save' ?>" method="post" enctype="multipart/form-data" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (!is_null($grievance->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $grievance->id ?>">
    <?php endif; ?>
    <input type="hidden" name="category" id="category_hidden" value="<?= esc($selected_category) ?>">

    <x-admin-box>
        <div class="row g-3">
            <div class="col-md-12">
                <div class="form-floating position-relative">
                    <input 
                        type="text" 
                        class="form-control" 
                        id="subject" 
                        name="subject" 
                        value="<?= old('subject', $grievance->subject ?? '') ?>" 
                        placeholder="<?= lang('Hr.subjectPlaceholder') ?>" 
                        maxlength="50" 
                        required
                    >
                    <label for="subject">
                        <i data-lucide="tag" class="me-1 text-success"></i><?= lang('Hr.subject') ?> <span class="text-danger">*</span>
                    </label>
                    <div class="invalid-feedback"><?= lang('Hr.subjectRequired') ?></div>
                    
                    <!-- Character Counter -->
                    <small class="position-absolute end-0 bottom-0 me-3 mb-1 text-muted" 
                        id="subject-char-count" 
                        style="font-size: 0.75rem;">
                        <span id="subject-current">0</span>/50
                    </small>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const subjectInput = document.getElementById('subject');
                        const currentCount = document.getElementById('subject-current');
                        // Initialize count
                        currentCount.textContent = subjectInput.value.length;

                        // Update count on input
                        subjectInput.addEventListener('input', function () {
                            const length = this.value.length;
                            currentCount.textContent = length;

                            // Visual warning when close to limit
                            if (length > 40) {
                                currentCount.parentElement.classList.remove('text-muted');
                                currentCount.parentElement.classList.add('text-warning');
                            } else {
                                currentCount.parentElement.classList.remove('text-warning');
                                currentCount.parentElement.classList.add('text-muted');
                            }

                            if (length === 50) {
                                currentCount.parentElement.classList.remove('text-warning');
                                currentCount.parentElement.classList.add('text-danger');
                            }
                        });

                        if (typeof lucide !== 'undefined') {
                            lucide.createIcons();
                        }
                    });
                </script>
            </div>
            <input type="hidden" name="employee" value="<?= $employee->id ?? '' ?>">
            <div class="col-md-6">
                <div class="form-floating">
                    <select class="form-select" id="category" required>
                        <option <?= empty($selected_category) ? 'selected' : '' ?> disabled></option>
                        <option value="<?= lang('Hr.categoryWorkplaceHarassment') ?>" <?= $selected_category === lang('Hr.categoryWorkplaceHarassment') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryWorkplaceHarassment') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryDiscrimination') ?>" <?= $selected_category === lang('Hr.categoryDiscrimination') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryDiscrimination') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryUnfairTreatment') ?>" <?= $selected_category === lang('Hr.categoryUnfairTreatment') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryUnfairTreatment') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryPayAndBenefits') ?>" <?= $selected_category === lang('Hr.categoryPayAndBenefits') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryPayAndBenefits') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryHealthAndSafety') ?>" <?= $selected_category === lang('Hr.categoryHealthAndSafety') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryHealthAndSafety') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryPromotion') ?>" <?= $selected_category === lang('Hr.categoryPromotion') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryPromotion') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryCareerDevelopment') ?>" <?= $selected_category === lang('Hr.categoryCareerDevelopment') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryCareerDevelopment') ?>
                        </option>
                        <option value="<?= lang('Hr.categoryLeaveAndAttendance') ?>" <?= $selected_category === lang('Hr.categoryLeaveAndAttendance') ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryLeaveAndAttendance') ?>
                        </option>
                        <option value="other" <?= $is_other ? 'selected' : '' ?>>
                            <?= lang('Hr.categoryOther') ?>
                        </option>
                    </select>
                    <label for="category">
                        <i data-lucide="layers" class="me-1 text-info"></i><?= lang('Hr.category') ?> <span class="text-danger">*</span>
                    </label>
                    <div class="invalid-feedback"><?= lang('Hr.categoryRequired') ?></div>
                </div>
                <div class="mt-3 <?= $is_other ? '' : 'd-none' ?>" id="customCategoryDiv">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="custom_category_input" name="custom_category" value="<?= $is_other ? esc($selected_category) : '' ?>" placeholder="<?= lang('Hr.customCategory') ?>">
                        <label for="custom_category_input">
                            <i data-lucide="edit-3" class="me-1 text-primary"></i><?= lang('Hr.customCategory') ?> <span class="text-danger">*</span>
                        </label>
                        <div class="invalid-feedback"><?= lang('Hr.customCategoryRequired') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <?php if ($documentName && $documentPath): ?>
                    <div id="document-alert" class="alert alert-info d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <i data-lucide="file-text" class="me-1 text-primary"></i>
                            <strong><?= lang('Hr.document') ?>:</strong> <?= esc($documentName) ?>
                            <small class="text-muted d-block"><?= lang('Hr.file') ?>: <?= esc(basename($documentPath)) ?></small>
                        </div>
                        <div>
                            <a href="<?= base_url($documentPath) ?>" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm">
                                <i data-lucide="eye" class="me-1"></i><?= lang('Hr.view') ?>
                            </a>
                            <button type="button" id="remove-document" class="btn btn-outline-danger rounded-pill btn-sm ms-2">
                                <i data-lucide="trash" class="me-1"></i><?= lang('Hr.remove') ?>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <div id="document-upload" class="form-floating mb-3 <?= $documentName && $documentPath ? 'd-none' : '' ?>">
                    <input class="form-control" type="file" id="document" name="document">
                    <label for="document">
                        <i data-lucide="file" class="me-1 text-primary"></i>
                        <?= lang('Hr.document') ?> <small class="text-muted">(<?= lang('Hr.optional') ?>)</small>
                    </label>
                    <small class="form-text text-muted"><?= lang('Hr.allowedFileTypes') ?>, <?= lang('Hr.maxFileSize') ?></small>
                </div>

                <input type="hidden" name="document_path" id="document_path" value="<?= esc($documentPath ?? '') ?>">
            </div>

            <script>
                <?php if ($documentName && $documentPath): ?>
                document.getElementById('remove-document').addEventListener('click', function() {
                    document.getElementById('document-alert').classList.add('d-none');
                    document.getElementById('document-upload').classList.remove('d-none');
                    document.getElementById('document_path').value = '';
                });
                <?php endif; ?>
            </script>

            <div class="col-12">
                <label for="description" class="form-label">
                    <?= lang('Hr.description') ?> <span class="text-danger">*</span>
                    <small class="text-muted d-block"></small>
                </label>
                <div id="description"></div>
                <input type="hidden" id="description_hidden" name="description" required value="<?= old('description', $grievance->description ?? '') ?>">
                <div class="invalid-feedback d-none" id="description_error"><?= lang('Hr.descriptionRequired') ?></div>
            </div>

            <div class="col-12 text-end mt-4 pt-3">
                <button type="submit" class="btn btn-primary btn rounded-pill">
                    <?= lang('Hr.save') ?>
                </button>
                <a href="<?= site_url(ADMIN_AREA . '/hr/grievances') ?>" class="btn btn-outline-secondary btn rounded-pill ms-2">
                    <?= lang('Hr.cancel') ?>
                </a>
            </div>
        </div>
    </x-admin-box> 
</form>  

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
$(document).ready(function() {
    lucide.createIcons();

    // Initial set for hidden if other
    if ($('#category').val() === 'other') {
        $('#category_hidden').val($('#custom_category_input').val());
    }

    // Category change handler
    $('#category').change(function() {
        var val = $(this).val();
        if (val === 'other') {
            $('#customCategoryDiv').removeClass('d-none');
            $('#category_hidden').val($('#custom_category_input').val());
            // Set focus to custom category input
            setTimeout(function() {
                $('#custom_category_input').focus();
            }, 100);
        } else {
            $('#customCategoryDiv').addClass('d-none');
            $('#custom_category_input').val('');
            $('#category_hidden').val(val);
        }
    });

    // Custom category input handler
    $('#custom_category_input').on('input', function() {
        $('#category_hidden').val($(this).val());
    });

    // Summernote for description
    $('#description').summernote({
        height: 200,
        tabsize: 2,
        placeholder: '<?= lang('Hr.descriptionPlaceholder') ?>',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onChange: function(contents) {
                $('#description_hidden').val(contents);
            }
        }
    });

    const descriptionContent = '<?= addslashes(old('description', $grievance->description ?? '')) ?>';
    if (descriptionContent) {
        $('#description').summernote('code', descriptionContent);
        $('#description_hidden').val(descriptionContent);
    }

    // Form validation on submit
    $('form').on('submit', function(e) {
        let isValid = true;
        $('.is-invalid').removeClass('is-invalid');

        // Check category
        var catVal = $('#category').val();
        if (catVal === '' || (catVal === 'other' && !$('#custom_category_input').val().trim())) {
            isValid = false;
            if (catVal === '') {
                $('#category').addClass('is-invalid');
            } else {
                $('#custom_category_input').addClass('is-invalid');
            }
        }

        // Check description
        const descHidden = $('#description_hidden');
        if (!descHidden.val().trim() || $('#description').summernote('isEmpty')) {
            isValid = false;
            $('#description_error').removeClass('d-none');
        } else {
            $('#description_error').addClass('d-none');
        }

        // Check subject
        if (!$('#subject').val().trim()) {
            isValid = false;
            $('#subject').addClass('is-invalid');
        }

        // Check other required fields
        $('input[required]:not(#description_hidden):not(#category_hidden)').each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            $('.is-invalid').first().focus();
        }
    });

    // Real-time validation for custom category when other is selected
    $('#custom_category_input').on('blur', function() {
        if ($('#category').val() === 'other' && !$(this).val().trim()) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Clear validation on input
    $('input, select, textarea').on('input change', function() {
        $(this).removeClass('is-invalid');
    });
});
</script>
<?php $this->endSection() ?>