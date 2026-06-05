<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog  modal-dialog-scrollable">
    <form id="approvalForm" method="post" action="<?= $adminLink . 'savePlan' ?>">
      <?= csrf_field() ?> <!-- Move outside the loop to avoid duplicates -->
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="approveModalLabel"><?= lang('Departments.approve') ?></h5>
          <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
          <style>
            .stat-card {
              background-color: #f8f9fa;
              border: 1px solid #e9ecef;
              border-radius: 0.375rem;
              padding: 0.75rem 1rem;
              display: flex;
              justify-content: space-between;
              align-items: center;
            }
            .stat-card .stat-label {
              display: flex;
              align-items: center;
              gap: 0.5rem;
              color: #6c757d;
            }
            .stat-card .stat-value {
              font-size: 1.25rem;
              font-weight: 700;
              color: #0d6efd;
            }
            .stat-card .stat-value.is-invalid {
              color: #dc3545;
            }
            .balance-error {
              color: #dc3545;
              font-size: 0.875em;
              display: none;
              margin-top: 0.25rem;
            }
            .input-group-icon {
              position: relative;
            }
            .input-group-icon .form-control {
              padding-left: 2.5rem;
            }
            .input-group-icon .icon {
              position: absolute;
              top: 50%;
              left: 0.75rem;
              transform: translateY(-50%);
              color: #6c757d;
            }
            .date-range-row {
              display: flex;
              align-items: center;
              gap: 0.75rem;
            }
            .date-range-row .date-inputs {
              flex-grow: 1;
            }
            .flatpickr-input {
              width: 100%;
            }
          </style>

          <!-- Include Flatpickr CSS and JS -->
          <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
          <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

          <div class="accordion" id="planAccordion">
            <?php foreach ($employeesToPlan as $index => $emp): ?>
              <?php $name = $emp->user->first_name . ' ' . $emp->user->last_name; ?>
              <div class="accordion-item">
                <h2 class="accordion-header" id="heading<?= $index ?>">
                  <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $index ?>">
                    <?= lang('Hr.planFor') ?> <?= esc($name) ?>
                  </button>
                </h2>
                <div id="collapse<?= $index ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="heading<?= $index ?>" data-bs-parent="#planAccordion">
                  <div class="accordion-body">
                      <input type="hidden" class="emp_id" value="<?= $emp->id ?>"> <!-- For JS to access emp_id -->
                      <input type="hidden" name="plans[<?= $emp->id ?>][employee_id]" value="<?= $emp->id ?>">
                      <input type="hidden" id="balance_hidden<?= $index ?>" value="<?= $emp->balance ?>">

                      <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.leaveBalance') ?></label>
                        <div class="stat-card">
                          <div class="stat-label"><i data-lucide="wallet"></i><span>Available Days</span></div>
                          <span class="stat-value"><?= $emp->balance ?></span>
                        </div>
                      </div>

                      <div id="dateRanges<?= $index ?>">
                        <div class="date-range-row mb-2">
                          <div class="date-inputs row g-2">
                            <div class="col-md-6">
                              <label class="form-label"><?= lang('Hr.startDate') ?></label>
                              <div class="input-group-icon">
                                <i class="icon" data-lucide="calendar-arrow-right"></i>
                                <input type="text" name="plans[<?= $emp->id ?>][start_dates][]" class="form-control flatpickr" required onchange="calculateTotalDays(<?= $index ?>)">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label"><?= lang('Hr.endDate') ?></label>
                              <div class="input-group-icon">
                                <i class="icon" data-lucide="calendar-arrow-left"></i>
                                <input type="text" name="plans[<?= $emp->id ?>][end_dates][]" class="form-control flatpickr" required onchange="calculateTotalDays(<?= $index ?>)">
                              </div>
                            </div>
                          </div>
                          <button type="button" class="btn-close" aria-label="Remove" onclick="removeDateRange(this, <?= $index ?>)"></button>
                        </div>
                      </div>

                      <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 mb-4 rounded-pill" onclick="addDateRange(<?= $index ?>)">
                        <i data-lucide="plus-circle" style="width:16px; height:16px;"></i> Add Date Range
                      </button>

                      <div class="mb-4">
                        <label class="form-label"><?= lang('Hr.summary') ?></label>
                        <div class="stat-card">
                          <div class="stat-label"><i data-lucide="sigma"></i><span>Total Days Planned</span></div>
                          <input type="hidden" name="plans[<?= $emp->id ?>][total_days]" id="total_days_hidden<?= $index ?>">
                          <span id="total_days_display<?= $index ?>" class="stat-value">0</span>
                        </div>
                        <div id="error_message<?= $index ?>" class="balance-error">
                          <i data-lucide="alert-triangle" style="width:14px; height:14px; vertical-align: text-bottom;"></i> <?= lang('Hr.totalPlannedDaysExceedAvailableBalance') ?>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <script>
            // Ensure Lucide icons are rendered on initial load
            if (typeof lucide !== 'undefined') {
              lucide.createIcons();
            }

            // Initialize Flatpickr on all inputs with class 'flatpickr'
            document.querySelectorAll('.flatpickr').forEach(input => {
              flatpickr(input, {
                dateFormat: 'Y-m-d',
                allowInput: true,
                onChange: function(selectedDates, dateStr, instance) {
                  instance.element.dispatchEvent(new Event('change'));
                }
              });
            });

            /**
             * Adds a new date range row with a remove button.
             * @param {number} index - The index of the employee accordion.
             */
            function addDateRange(index) {
              const container = document.getElementById('dateRanges' + index);
              const empId = document.querySelector('#collapse' + index + ' .emp_id').value; // Get emp_id from hidden field
              const newRange = document.createElement('div');
              newRange.className = 'date-range-row mb-2';
              newRange.innerHTML = `
                <div class="date-inputs row g-2">
                  <div class="col-md-6">
                    <label class="form-label visually-hidden">Start Date</label>
                    <div class="input-group-icon">
                      <i class="icon" data-lucide="calendar-arrow-right"></i>
                      <input type="text" name="plans[${empId}][start_dates][]" class="form-control flatpickr" required onchange="calculateTotalDays(${index})">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label visually-hidden">End Date</label>
                    <div class="input-group-icon">
                      <i class="icon" data-lucide="calendar-arrow-left"></i>
                      <input type="text" name="plans[${empId}][end_dates][]" class="form-control flatpickr" required onchange="calculateTotalDays(${index})">
                    </div>
                  </div>
                </div>
                <button type="button" class="btn-close" aria-label="Remove" onclick="removeDateRange(this, ${index})"></button>
              `;
              container.appendChild(newRange);

              // Initialize Flatpickr for new inputs
              newRange.querySelectorAll('.flatpickr').forEach(input => {
                flatpickr(input, {
                  dateFormat: 'Y-m-d',
                  allowInput: true,
                  onChange: function(selectedDates, dateStr, instance) {
                    instance.element.dispatchEvent(new Event('change'));
                  }
                });
              });

              // Render the newly added icons
              if (typeof lucide !== 'undefined') {
                lucide.createIcons();
              }
            }

            /**
             * Removes a date range row and recalculates the total.
             * @param {HTMLElement} button - The remove button that was clicked.
             * @param {number} index - The index of the employee accordion.
             */
            function removeDateRange(button, index) {
              button.closest('.date-range-row').remove();
              calculateTotalDays(index);
            }

            /**
             * Calculates total leave days and provides instant validation feedback.
             * @param {number} index - The index of the employee accordion.
             */
            function calculateTotalDays(index) {
              const container = document.getElementById('dateRanges' + index);
              const startInputs = container.querySelectorAll('input[name^="plans["][name$="[start_dates][]"]'); // Updated selector for nested names
              const endInputs = container.querySelectorAll('input[name^="plans["][name$="[end_dates][]"]'); // Updated selector for nested names
              let total = 0;

              for (let i = 0; i < startInputs.length; i++) {
                const startStr = startInputs[i].value;
                const endStr = endInputs[i].value;
                if (startStr && endStr) {
                  const start = new Date(startStr);
                  const end = new Date(endStr);
                  if (end >= start) {
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    total += diffDays;
                  }
                }
              }

              const totalDisplay = document.getElementById('total_days_display' + index);
              const totalHiddenInput = document.getElementById('total_days_hidden' + index);
              totalDisplay.textContent = total;
              totalHiddenInput.value = total;

              // Validation against balance
              const balance = parseFloat(document.getElementById('balance_hidden' + index).value) || 0;
              const errorMsg = document.getElementById('error_message' + index);

              if (total > balance) {
                totalDisplay.classList.add('is-invalid');
                errorMsg.style.display = 'block';
              } else {
                totalDisplay.classList.remove('is-invalid');
                errorMsg.style.display = 'none';
              }
            }
          </script>
        </div>
        <div class="modal-footer border-0">
          <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
          <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
        </div>
      </div>
    </form>
  </div>
</div>