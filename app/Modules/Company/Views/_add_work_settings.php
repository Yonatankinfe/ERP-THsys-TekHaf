<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header  border-0">
                <h5 class="modal-title"><?= lang('Company.addWorkSettings') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <form action="<?= site_url(ADMIN_AREA . '/settings/company/addWorkSettings') ?>" method="post">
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
                                foreach ($days as $key => $day): ?>
                                    <div class="col-md-4 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="working_days[]" value="<?= $key ?>" id="<?= $key ?>" <?= in_array($key, ['Mon', 'Tue', 'Wed', 'Thu', 'Fri']) ? 'checked' : '' ?>>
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
                            <input type="time" class="form-control" id="work_start_time" name="work_start_time" value="08:30" required>
                        </div>

                        <div class="col-md-6">
                            <label for="work_end_time" class="form-label"><?= lang('Company.workEndTime') ?></label>
                            <input type="time" class="form-control" id="work_end_time" name="work_end_time" value="17:00" required>
                        </div>

                        <div class="col-md-6">
                            <label for="break_start_time" class="form-label"><?= lang('Company.breakStartTime') ?></label>
                            <input type="time" class="form-control" id="break_start_time" name="break_start_time" value="12:30">
                        </div>

                        <div class="col-md-6">
                            <label for="break_end_time" class="form-label"><?= lang('Company.breakEndTime') ?></label>
                            <input type="time" class="form-control" id="break_end_time" name="break_end_time" value="13:30">
                        </div>

                        <!-- Half-Day Settings Section -->
                        <div class="col-12">
                            <hr class="my-4">
                            <h6 class="mb-3">
                                <i data-lucide="clock" class="me-2"></i>
                                <?= lang('Company.halfDaySettings') ?>
                                <small class="text-muted">(<?= lang('Company.halfDaySettingsDesc') ?>)</small>
                            </h6>
                            
                            <div class="accordion" id="halfDayAccordion">
                                <?php foreach ($days as $key => $day): ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?= $key ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $key ?>" aria-expanded="false" aria-controls="collapse<?= $key ?>">
                                            <div class="form-check me-3">
                                                <input class="form-check-input" type="checkbox" name="half_day_<?= $key ?>" id="half_day_<?= $key ?>" onchange="toggleHalfDaySettings('<?= $key ?>')">
                                                <label class="form-check-label" for="half_day_<?= $key ?>">
                                                    <?= $day ?> - Half day
                                                </label>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $key ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $key ?>" data-bs-parent="#halfDayAccordion">
                                        <div class="accordion-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="half_day_start_<?= $key ?>" class="form-label"><?= lang('Company.startTime') ?></label>
                                                    <input type="time" class="form-control" id="half_day_start_<?= $key ?>" name="half_day_start_<?= $key ?>" value="08:30" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="half_day_end_<?= $key ?>" class="form-label"><?= lang('Company.endTime') ?></label>
                                                    <input type="time" class="form-control" id="half_day_end_<?= $key ?>" name="half_day_end_<?= $key ?>" value="12:30" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="half_day_break_start_<?= $key ?>" class="form-label">breakStart (Optional)</label>
                                                    <input type="time" class="form-control" id="half_day_break_start_<?= $key ?>" name="half_day_break_start_<?= $key ?>" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="half_day_break_end_<?= $key ?>" class="form-label">breakEnd (Optional)</label>
                                                    <input type="time" class="form-control" id="half_day_break_end_<?= $key ?>" name="half_day_break_end_<?= $key ?>" disabled>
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
                    <button type="submit" class="btn btn-outline-primary "><?= lang('Company.saveWorkSettings') ?></button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="closeModal()"><?= lang('Company.cancel') ?></button>

                </div>
            </form>
        </div>
    </div>
</div>

