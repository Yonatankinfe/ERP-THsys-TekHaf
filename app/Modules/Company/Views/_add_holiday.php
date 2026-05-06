<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">
            
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
                        <i data-lucide="calendar"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Company.manage_holidays') ?></h5>
                        <small class="text-muted"><?= lang('Company.manage_holidays_subtitle') ?></small>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" 
                        onclick="closeModal()" aria-label="<?= lang('Branches.close') ?>"></button>
            </div>

            <!-- Response area for HTMX alerts -->
            <div id="modal-response"></div>

            <form id="holidayForm"
                  hx-post="<?= site_url(ADMIN_AREA . '/settings/company/holidays-add') ?>"
                  hx-target="#modal-response"
                  hx-swap="innerHTML"
                  hx-disabled-elt="#saveBtn"
                  hx-indicator="#loading-spinner">

                <?= csrf_field() ?>

                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" id="holiday_name" name="holiday_name" class="form-control rounded-4 shadow-none" placeholder="Holiday Name">
                                        <label class="text-muted"><?= lang('Company.holiday_name') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="date" id="holiday_date" name="holiday_date" class="form-control rounded-4 shadow-none">
                                        <label class="text-muted"><?= lang('Company.holiday_date') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select id="holiday_type" name="holiday_type" class="form-select rounded-4 shadow-none">
                                            <option value="religion"><?= lang('Company.holiday_type_religion') ?></option>
                                            <option value="national"><?= lang('Company.holiday_type_national') ?></option>
                                            <option value="cultural"><?= lang('Company.holiday_type_cultural') ?></option>
                                            <option value="public"><?= lang('Company.holiday_type_public') ?></option>
                                            <option value="other"><?= lang('Company.holiday_type_other') ?></option>
                                        </select>
                                        <label class="text-muted"><?= lang('Company.holiday_type') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea id="holiday_description" class="form-control rounded-4 shadow-none" name="holiday_description" style="height: 80px"></textarea>
                                        <label class="text-muted"><?= lang('Company.holiday_description_optional') ?></label>
                                    </div>
                                </div>
                            </div>

                            <div id="form_error" class="alert alert-danger rounded-4 small mt-3 py-2 px-3 d-none border-0"></div>

                            <div class="mt-4 text-end">
                                <button type="button" id="addBtn" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold" onclick="addHoliday()">
                                    <?= lang('Company.add_holiday') ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h6 class="fw-bold text-secondary mb-3 px-1"><?= lang('Company.added_holidays') ?></h6>
                        <div class="accordion" id="holiday_list"></div>
                    </div>
                </div>

                <div id="hidden_inputs"></div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="saveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span id="loading-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Company.save') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()">
                        <?= lang('Company.cancel') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
    lucide.createIcons();

    // Flatpickr (unchanged)
    flatpickr("#holiday_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: true,
        locale: { firstDayOfWeek: 1 }
    });

    let holidays = [];
    let editIndex = null;

    function addHoliday() {
        const name = document.getElementById('holiday_name').value.trim();
        const date = document.getElementById('holiday_date').value;
        const type = document.getElementById('holiday_type').value;
        const description = document.getElementById('holiday_description').value.trim();

        const errorBox = document.getElementById('form_error');

        if (!name || !date) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = "<strong>Oops!</strong> Please provide both a holiday name and date.";
            return;
        }

        errorBox.classList.add('d-none');

        const holiday = { name, date, type, description };

        if (editIndex !== null) {
            holidays[editIndex] = holiday;
            editIndex = null;
        } else {
            holidays.push(holiday);
        }

        holidays.sort((a, b) => new Date(a.date) - new Date(b.date));
        renderHolidays();
        clearInputs();
        updateButton();
    }

    function renderHolidays() {
        const list = document.getElementById('holiday_list');
        const hidden = document.getElementById('hidden_inputs');

        if (holidays.length === 0) {
            list.innerHTML = `
                <div class="text-center p-4 border border-dashed rounded-4 text-muted bg-white">
                    <p class="mb-0">No holidays added yet. Let's add some!</p>
                </div>`;
            hidden.innerHTML = '';
            return;
        }

        list.innerHTML = '';
        hidden.innerHTML = '';

        holidays.forEach((h, index) => {
            const dateObj = new Date(h.date);
            const displayDate = dateObj.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });

            list.innerHTML += `
                <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-white text-dark fw-bold px-4 py-3 shadow-none" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse${index}">
                            <span class="text-primary me-2">•</span> ${h.name}
                            <span class="badge bg-light text-secondary ms-auto fw-normal rounded-pill px-3 py-2 border">${displayDate} - ${h.type}</span>
                        </button>
                    </h2>
                    <div id="collapse${index}" class="accordion-collapse collapse bg-white border-top" data-bs-parent="#holiday_list">
                        <div class="accordion-body px-4 py-3">
                            <p class="text-secondary mb-3 small">
                                ${h.description || '<em>No description provided for this holiday.</em>'}
                            </p>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="editHoliday(${index})">Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="removeHoliday(${index})">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>`;

            hidden.innerHTML += `
                <input type="hidden" name="holidays[${index}][name]" value="${escapeHtml(h.name)}">
                <input type="hidden" name="holidays[${index}][date]" value="${h.date}">
                <input type="hidden" name="holidays[${index}][type]" value="${h.type}">
                <input type="hidden" name="holidays[${index}][description]" value="${escapeHtml(h.description)}">
            `;
        });
    }

    function removeHoliday(index) { holidays.splice(index, 1); renderHolidays(); }
    function editHoliday(index) {
        const h = holidays[index];
        document.getElementById('holiday_name').value = h.name;
        document.getElementById('holiday_date').value = h.date;
        document.getElementById('holiday_type').value = h.type;
        document.getElementById('holiday_description').value = h.description || '';
        editIndex = index;
        updateButton();
        document.querySelector('.modal-body').scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearInputs() {
        document.getElementById('holiday_name').value = '';
        document.getElementById('holiday_date').value = '';
        document.getElementById('holiday_type').value = 'religion';
        document.getElementById('holiday_description').value = '';
    }

    function updateButton() {
        const btn = document.getElementById('addBtn');
        if (editIndex !== null) {
            btn.textContent = 'Update Holiday';
            btn.classList.replace('btn-outline-primary', 'btn-warning');
        } else {
            btn.textContent = '<?= lang('Company.add_holiday') ?>';
            btn.classList.replace('btn-warning', 'btn-outline-primary');
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    // HTMX events
    document.addEventListener("htmx:beforeRequest", () => {
        document.getElementById('loading-spinner').style.display = 'inline-block';
    });

    document.addEventListener("htmx:afterRequest", () => {
        document.getElementById('loading-spinner').style.display = 'none';
    });

    document.addEventListener("DOMContentLoaded", renderHolidays);
</script>

<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);

                
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
                if (typeof closeModal === 'function') {
                    closeModal();
                    }
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);


        }
        
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>