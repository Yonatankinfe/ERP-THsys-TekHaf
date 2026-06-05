<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/departments') ?>" class="back">&larr; <?= lang('Departments.departmentTitle') ?></a>
    <h2><?= ! is_null($department->id ?? null) ? lang('Departments.editDepartment') : lang('Departments.newDepartment') ?></h2> 
</x-page-head>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"></script>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($department->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $department->id ?>">
    <?php endif; ?>

    <x-admin-box>
        <div class="tab-content p-2" id="infoTabsContent">
            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                <div class="col mb-2">
                    <div class="row g-3">

                        <!-- Title Field -->
                        <div class="col-md-4">
                            <label for="title" class="form-label"><?= lang('Departments.title') ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= old('title', $department->title ?? '') ?>" required>
                        </div>

                        <!-- Employee Autocomplete Field -->
                        <div class="col-md-4">
                            <label for="employee_autocomplete" class="form-label"><?= lang('Departments.departmentHead') ?> <span class="text-danger">*</span></label>
                            <input type="text" id="employee_autocomplete" class="form-control" placeholder="" autocomplete="off">
                            <input type="hidden" id="employee_id" name="employee_id" value="<?= old('employee_id', $department->employee_id ?? '') ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                    </div>

                    <!-- Description Field -->
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="description" class="form-label"><?= lang('Departments.description') ?></label>
                            <textarea class="form-control" name="description" rows="3"><?= old('description', $department->description ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mt-4 pt-3">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                    <?= lang('Departments.save') ?>
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
// Build safe autocomplete data
var availableEmployees = [
    <?php if (!empty($employeesAll)): ?>
        <?php foreach ($employeesAll as $e): 
            $fullName = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
            $code     = $e->employee_code ?? '';
            $label    = $fullName . ($code ? " ($code)" : '');
        ?>
            { label: "<?= esc($label, 'js') ?>", value: "<?= $e->employee_id ?>" },
        <?php endforeach; ?>
    <?php endif; ?>
];
</script>

<script>
$(document).ready(function() {
    $("#employee_autocomplete").autocomplete({
        source: availableEmployees,
        minLength: 1,  
        delay: 100,
        select: function(event, ui) {
            $("#employee_autocomplete").val(ui.item.label);
            $("#employee_id").val(ui.item.value);
            return false;
        },
        focus: function(event, ui) {
            $("#employee_autocomplete").val(ui.item.label);
            return false;
        }
    });

    // Pre-fill name when editing a department
    const currentId = "<?= old('employee_id', $department->employee_id ?? '') ?>";
    if (currentId) {
        const selected = availableEmployees.find(emp => emp.value == currentId);
        if (selected) {
            $("#employee_autocomplete").val(selected.label);
        }
    }

    // Optional: Clear hidden ID if user deletes text
    $("#employee_autocomplete").on("input", function() {
        if ($(this).val() === "") {
            $("#employee_id").val("");
        }
    });

    // Client-side validation before submit
    $("form").on("submit", function(e) {
        if (!$("#employee_id").val()) {
            $("#employee_autocomplete").addClass("is-invalid");
            e.preventDefault();
            alert("Please select an employee from the list.");
            return false;
        }
    });
});
</script>
<?php $this->endSection() ?>