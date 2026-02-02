<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Company.editWorkSettings') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <form action="<?= site_url(ADMIN_AREA . '/settings/company/editWorkSettings/' . $workSettings->id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label"><?= lang('Company.workingDays') ?></label>
                            <div class="row">
                                <?php
                                $days = [
                                    'Mon' => lang('Company.monday'),
                                    'Tue' => lang('Company.tuesday'),
                                    'Wed' => lang('Company.wednesday'),
                                    'Thu' => lang('Company.thursday'),
                                    'Fri' => lang('Company.friday'),
                                    'Sat' => lang('Company.saturday'),
                                    'Sun' => lang('Company.sunday')
                                ];
                                $selectedDays = explode(',', $workSettings->working_days);
                                foreach ($days as $key => $day): ?>
                                    <div class="col-md-4 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="working_days[]" value="<?= $key ?>" id="<?= $key ?>" <?= in_array($key, $selectedDays) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="<?= $key ?>">
                                                <?= $day ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="work_start_time" class="form-label"><?= lang('Company.workStartTime') ?></label>
                            <input type="time" class="form-control" id="work_start_time" name="work_start_time" value="<?= esc($workSettings->work_start_time) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="work_end_time" class="form-label"><?= lang('Company.workEndTime') ?></label>
                            <input type="time" class="form-control" id="work_end_time" name="work_end_time" value="<?= esc($workSettings->work_end_time) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="break_start_time" class="form-label"><?= lang('Company.breakStartTime') ?></label>
                            <input type="time" class="form-control" id="break_start_time" name="break_start_time" value="<?= esc($workSettings->break_start_time) ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="break_end_time" class="form-label"><?= lang('Company.breakEndTime') ?></label>
                            <input type="time" class="form-control" id="break_end_time" name="break_end_time" value="<?= esc($workSettings->break_end_time) ?>">
                        </div>

                        <!-- Half-Day Settings Section -->
                        <div class="col-12">
                            <hr class="my-4">
                            <h6 class="mb-3">
                                <i data-lucide="clock" class="me-2"></i>
                                 <?= lang('Company.halfDaySettings') ?>
                                <small class="text-muted">(<?= lang('Company.halfDaySettingsDesc') ?>)</small>
                            </h6>
                            
                            <?php 
                            $halfDaySettings = [];
                            if ($workSettings->half_day_settings) {
                                $halfDaySettings = json_decode($workSettings->half_day_settings, true) ?: [];
                            }
                            ?>
                            
                            <div class="accordion" id="halfDayAccordion">
                                <?php foreach ($days as $key => $day): 
                                    $isHalfDay = isset($halfDaySettings[$key]) && $halfDaySettings[$key]['is_half_day'];
                                    $dayConfig = $halfDaySettings[$key] ?? [];
                                ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?= $key ?>">
                                        <button class="accordion-button <?= $isHalfDay ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $key ?>" aria-expanded="<?= $isHalfDay ? 'true' : 'false' ?>" aria-controls="collapse<?= $key ?>">
                                            <div class="form-check me-3">
                                                <input class="form-check-input" type="checkbox" name="half_day_<?= $key ?>" id="half_day_<?= $key ?>" <?= $isHalfDay ? 'checked' : '' ?> onchange="toggleHalfDaySettings('<?= $key ?>')">
                                                <label class="form-check-label" for="half_day_<?= $key ?>">
                                                    <?= $day ?> - Half Day
                                                </label>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $key ?>" class="accordion-collapse collapse <?= $isHalfDay ? 'show' : '' ?>" aria-labelledby="heading<?= $key ?>" data-bs-parent="#halfDayAccordion">
                                        <div class="accordion-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="half_day_start_<?= $key ?>" class="form-label"><?= lang('Company.startTime') ?></label>
                                                    <input type="time" class="form-control" id="half_day_start_<?= $key ?>" name="half_day_start_<?= $key ?>" value="<?= esc($dayConfig['start_time'] ?? '08:30') ?>" <?= $isHalfDay ? '' : 'disabled' ?>>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="half_day_end_<?= $key ?>" class="form-label"><?= lang('Company.endTime') ?></label>
                                                    <input type="time" class="form-control" id="half_day_end_<?= $key ?>" name="half_day_end_<?= $key ?>" value="<?= esc($dayConfig['end_time'] ?? '12:30') ?>" <?= $isHalfDay ? '' : 'disabled' ?>>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="half_day_break_start_<?= $key ?>" class="form-label">Break Start (Optional)</label>
                                                    <input type="time" class="form-control" id="half_day_break_start_<?= $key ?>" name="half_day_break_start_<?= $key ?>" value="<?= esc($dayConfig['break_start_time'] ?? '') ?>" <?= $isHalfDay ? '' : 'disabled' ?>>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="half_day_break_end_<?= $key ?>" class="form-label">Break End (Optional)</label>
                                                    <input type="time" class="form-control" id="half_day_break_end_<?= $key ?>" name="half_day_break_end_<?= $key ?>" value="<?= esc($dayConfig['break_end_time'] ?? '') ?>" <?= $isHalfDay ? '' : 'disabled' ?>>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
                    <button type="submit" class="btn btn-primary"><?= lang('Company.updateWorkSettings') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleHalfDaySettings(day) {
    const checkbox = document.getElementById(`half_day_${day}`);
    const startTime = document.getElementById(`half_day_start_${day}`);
    const endTime = document.getElementById(`half_day_end_${day}`);
    const breakStart = document.getElementById(`half_day_break_start_${day}`);
    const breakEnd = document.getElementById(`half_day_break_end_${day}`);
    
    if (checkbox.checked) {
        startTime.disabled = false;
        endTime.disabled = false;
        breakStart.disabled = false;
        breakEnd.disabled = false;
        
        // Auto-expand the accordion
        const collapse = document.getElementById(`collapse${day}`);
        const bsCollapse = new bootstrap.Collapse(collapse, { show: true });
    } else {
        startTime.disabled = true;
        endTime.disabled = true;
        breakStart.disabled = true;
        breakEnd.disabled = true;
        
        // Auto-collapse the accordion
        const collapse = document.getElementById(`collapse${day}`);
        const bsCollapse = new bootstrap.Collapse(collapse, { hide: true });
    }
}

function closeModal() {
    document.getElementById('modal-backdrop').remove();
    document.getElementById('modal').remove();
    document.body.classList.remove('modal-open');
}
</script>