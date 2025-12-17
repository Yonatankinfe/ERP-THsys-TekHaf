<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/branches') ?>" class="back">&larr; <?= lang('Branches.branchTitle') ?></a>
    <h2><?= ! is_null($branch->id ?? null) ? lang('Branches.editBranches') : lang('Branches.newBranches') ?></h2> 
</x-page-head>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"></script>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($branch->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $branch->id ?>">
    <?php endif; ?>
    <x-admin-box>
        <div class="px-4">

            <div class="row mb-2">
                <div class="col-md-6">
                    <label for="branch_name" class="form-label"><?= lang('Branches.name')?><span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="branch_name" name="branch_name" value="<?= old('branch_name', $branch->branch_name ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="employee_autocomplete" class="form-label"><?= lang('Branches.branchOfficer') ?> <span class="text-danger">*</span></label>
                    <input type="text" id="employee_autocomplete" class="form-control" placeholder="" autocomplete="off">
                    <input type="hidden" id="employee_id" name="employee_id" value="<?= old('employee_id', $branch->employee_id ?? '') ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="col mb-2">
                <!-- Description Field -->
                <div class="row-md-8 mb-2">
                    <label for="description" class="form-label"><?= lang('Branches.description') ?></label>
                    <textarea class="form-control" name="description" rows="3"><?= old('description', $branch->description ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </x-admin-box>
   
    <x-admin-box>
    <div class="px-4">
            <div class="row g-6 mb-4">
                <!-- Status -->
                <div class="col-md-5">
                    <label for="status" class=" ">
                        <?= lang('Branches.status') ?><span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" <?= old('status', $branch->status ?? '') === 'active' ? 'selected' : '' ?>>
                            <?= lang('Branches.active') ?>
                        </option>
                        <option value="not_active" <?= old('status', $branch->status ?? '') === 'not_active' ? 'selected' : '' ?>>
                            <?= lang('Branches.inActive') ?>
                        </option>
                    </select>
                </div>

                <!-- Opening Date -->
                <div class="col-md-5">
                    <label for="opening_date" class=" ">
                        <?= lang('Branches.openingDate') ?><span class="text-danger">*</span>
                    </label>
                    <?php
                        $dob = old('opening_date', $branch->opening_date ?? '');
                        [$y, $m, $d] = $dob ? explode('-', $dob) : ['', '', ''];
                        $currentYear = date('Y');
                        $months = [
                            1 => 'January', 2 => 'February', 3 => 'March',
                            4 => 'April', 5 => 'May', 6 => 'June',
                            7 => 'July', 8 => 'August', 9 => 'September',
                            10 => 'October', 11 => 'November', 12 => 'December',
                        ];
                    ?>
                    <div class="d-flex gap-2">
                        <select id="dob_day" class="form-select w-auto" required>
                            <option value="">Day</option>
                            <?php for($i = 1; $i <= 31; $i++): ?>
                                <option value="<?= $i ?>" <?= (int)$d === $i ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>

                        <select id="dob_month" class="form-select w-auto" required>
                            <option value="">Month</option>
                            <?php foreach($months as $num => $name): ?>
                                <option value="<?= $num ?>" <?= (int)$m === $num ? 'selected' : '' ?>><?= $name ?></option>
                            <?php endforeach; ?>
                        </select>

                        <select id="dob_year" class="form-select w-auto" required>
                            <option value="">Year</option>
                            <?php for($yr = $currentYear; $yr >= $currentYear - 100; $yr--): ?>
                                <option value="<?= $yr ?>" <?= (int)$y === $yr ? 'selected' : '' ?>><?= $yr ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <input type="hidden" id="date_of_birth" name="opening_date" value="<?= esc($dob) ?>">
                </div>
            </div>

            <div class="row g-6 mb-4">
                <!-- Phone Number -->
                <div class="col-md-5">
                    <label for="phone_number" class=" "><?= lang('Branches.phoneNumber') ?>
                    <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">+251</span>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?= old('phone_number', $branch->phone_number ?? '') ?>">
                    </div>
                </div>
                
                 <!-- Country -->
                <div class="col-md-5">
                    <label for="country" class=" ">
                        <?= lang('Branches.country') ?><span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="country" name="country" value="<?= old('country', $branch->country ?? '') ?>">
                </div>
            </div>

            <div class="row g-6 mb-4">
                <!-- Postal Address -->
                <div class="col-md-5">
                    <label for="postalAddressNumber" class=""><?= lang('Branches.postalAddress') ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?= lang('Branches.poBox') ?></span>
                        <input type="text" class="form-control" id="postalAddressNumber" name="postal_code" value="<?= old('postal_code', $branch->postal_code ?? '') ?>">
                    </div>
                </div>
                <!-- Email -->
                <div class="col-md-5">
                    <label for="email" class=""><?= lang('Branches.email') ?></label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $branch->email ?? '') ?>">
                </div>
               
            </div>

            <div class="row g-7 mb-4">
                <!-- Address -->
                <div class="col-md-5">
                    <label for="address" class=" "><?= lang('Branches.address') ?></label>
                    <input type="text" class="form-control" id="address" name="address" value="<?= old('address', $branch->address ?? '') ?>">
                </div>

                <!-- City -->
                <div class="col-md-5">
                    <label for="city" class=" "><?= lang('Branches.city') ?></label>
                    <input type="text" class="form-control" id="city" name="city" value="<?= old('city', $branch->city ?? '') ?>">
                </div>
            </div>
        </div>


    <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill">
            <?= lang('Employees.save') ?>
        </button>
    </div>
</x-admin-box>

</form>  


<?php $this->section('scripts') ?>
<script>
// Build the autocomplete data from PHP
var availableEmployees = [
    <?php if (!empty($employeesAll ?? [])): ?>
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

    // Pre-fill when editing
    const currentId = "<?= old('employee_id', $branch->employee_id ?? '') ?>";
    if (currentId) {
        const selected = availableEmployees.find(emp => emp.value == currentId);
        if (selected) {
            $("#employee_autocomplete").val(selected.label);
        }
    }

    // Clear hidden field if input is cleared
    $("#employee_autocomplete").on("input", function() {
        if ($(this).val() === "") {
            $("#employee_id").val("");
        }
    });

    // Validation
    $("form").on("submit", function(e) {
        if (!$("#employee_id").val()) {
            $("#employee_autocomplete").addClass("is-invalid");
            e.preventDefault();
            alert("Please select a branch officer from the list.");
        }
    });
});
</script>
<?php $this->endSection() ?>
   
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const daySelect   = document.getElementById('dob_day');
        const monthSelect = document.getElementById('dob_month');
        const yearSelect  = document.getElementById('dob_year');
        const hiddenInput = document.getElementById('date_of_birth');
        const initialDay  = <?= $d ? (int)$d : 'null' ?>;

        function daysInMonth(y,m){ return new Date(y,m,0).getDate(); }

        function updateDayOptions(){
            const y = parseInt(yearSelect.value,10),
                m = parseInt(monthSelect.value,10);
            if(!y||!m) return;
            const count = daysInMonth(y,m);
            const prev  = initialDay;
            daySelect.innerHTML = '<option value=""></option>';
            for(let i=1;i<=count;i++){
                const opt = document.createElement('option');
                opt.value = i; opt.text = i;
                if(i===prev) opt.selected = true;
                daySelect.appendChild(opt);
            }
        }

        function updateHidden(){
            const d=daySelect.value.padStart(2,'0'),
                m=monthSelect.value.padStart(2,'0'),
                y=yearSelect.value;
            if(d&&m&&y) hiddenInput.value = `${y}-${m}-${d}`;
        }

        [monthSelect,yearSelect].forEach(el=>
            el.addEventListener('change',()=>{
                updateDayOptions();
                updateHidden();
            })
        );
        daySelect.addEventListener('change', updateHidden);

        updateDayOptions();
        updateHidden();
    });
</script>   

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<?php $this->endSection() ?>