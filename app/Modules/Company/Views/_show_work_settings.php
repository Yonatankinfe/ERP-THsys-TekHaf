<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Company.workSettingsDetails') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <h6 class="fw-bold mb-2"><?= lang('Company.workingDays') ?></h6>
                        <div class="d-flex flex-wrap gap-2">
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
                            foreach ($selectedDays as $day): ?>
                                <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill"><?= $days[$day] ?? $day ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2"><?= lang('Company.workHours') ?></h6>
                        <p class="mb-0">
                            <i class="fas fa-clock me-2 text-muted"></i>
                            <?= esc($workSettings->work_start_time) ?> - <?= esc($workSettings->work_end_time) ?>
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2"><?= lang('Company.breakTime') ?></h6>
                        <p class="mb-0">
                            <?php if ($workSettings->break_start_time && $workSettings->break_end_time): ?>
                                <i class="fas fa-coffee me-2 text-muted"></i>
                                <?= esc($workSettings->break_start_time) ?> - <?= esc($workSettings->break_end_time) ?>
                            <?php else: ?>
                                <i class="fas fa-times me-2 text-muted"></i>
                                <?= lang('Company.noBreakTimeSet') ?>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2"><?= lang('Company.totalWorkDays') ?></h6>
                        <p class="mb-0">
                            <i class="fas fa-calendar me-2 text-muted"></i>
                            <?= count($selectedDays) ?> <?= lang('Company.daysPerWeek') ?>
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2"><?= lang('Company.created') ?></h6>
                        <p class="mb-0">
                            <i class="fas fa-calendar-plus me-2 text-muted"></i>
                            <?= date('M d, Y \a\t g:i A', strtotime($workSettings->created_at)) ?>
                        </p>
                    </div>

                    <!-- Half-Day Settings Display -->
                    <?php 
                    $halfDaySettings = [];
                    if ($workSettings->half_day_settings) {
                        $halfDaySettings = json_decode($workSettings->half_day_settings, true) ?: [];
                    }
                    
                    if (!empty($halfDaySettings)): ?>
                    <div class="col-12">
                        <hr class="my-3">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-clock me-2 text-primary"></i>
                            Half-Day Settings
                        </h6>
                        
                        <div class="row g-3">
                            <?php 
                            $dayNames = [
                                'Mon' => 'Monday',
                                'Tue' => 'Tuesday',
                                'Wed' => 'Wednesday', 
                                'Thu' => 'Thursday',
                                'Fri' => 'Friday',
                                'Sat' => 'Saturday',
                                'Sun' => 'Sunday'
                            ];
                            
                            foreach ($halfDaySettings as $day => $config): 
                                if ($config['is_half_day']): 
                                    $startTime = strtotime($config['start_time']);
                                    $endTime = strtotime($config['end_time']);
                                    $durationHours = ($endTime - $startTime) / 3600;
                                    
                                    // Subtract break time if configured
                                    if (isset($config['break_start_time']) && isset($config['break_end_time']) && 
                                        $config['break_start_time'] && $config['break_end_time']) {
                                        $breakStart = strtotime($config['break_start_time']);
                                        $breakEnd = strtotime($config['break_end_time']);
                                        $durationHours -= ($breakEnd - $breakStart) / 3600;
                                    }
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card border-info">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-info mb-2">
                                            <i class="fas fa-calendar-day me-1"></i>
                                            <?= $dayNames[$day] ?? $day ?>
                                        </h6>
                                        <p class="card-text small mb-2">
                                            <i class="fas fa-clock me-1 text-muted"></i>
                                            <strong><?= esc($config['start_time']) ?> - <?= esc($config['end_time']) ?></strong>
                                        </p>
                                        <p class="card-text small mb-2">
                                            <i class="fas fa-hourglass-half me-1 text-muted"></i>
                                            <?= number_format($durationHours, 1) ?> hours
                                        </p>
                                        <?php if (isset($config['break_start_time']) && isset($config['break_end_time']) && 
                                                  $config['break_start_time'] && $config['break_end_time']): ?>
                                        <p class="card-text small mb-0">
                                            <i class="fas fa-coffee me-1 text-muted"></i>
                                            Break: <?= esc($config['break_start_time']) ?> - <?= esc($config['break_end_time']) ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php 
                                endif;
                            endforeach; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="col-12">
                        <hr class="my-3">
                        <div class="text-center text-muted">
                            <i class="fas fa-info-circle me-2"></i>
                            No half-day settings configured
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill"  onclick="closeModal()"><?= lang('Company.close') ?></button>
            </div>
        </div>
    </div>
</div>

<script>
function closeModal() {
    document.getElementById('modal-backdrop').remove();
    document.getElementById('modal').remove();
    document.body.classList.remove('modal-open');
}
</script>