<div class="modal fade" id="categorySpecsModal" tabindex="-1" aria-labelledby="categorySpecsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-0 pb-2">
                <div class="d-flex flex-column">
                    <h5 class="modal-title fw-semibold" id="categorySpecsModalLabel">
                        <i class="fas fa-sliders-h me-2 text-primary"></i>
                        <?= lang('Items.specifications') ?>
                    </h5>
                    <small class="text-muted">
                        <?= lang('Items.forCategory') ?>
                        <span class="badge bg-primary" id="specsCategoryName"></span>
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="categorySpecsBody">
                <p class="text-muted mb-0"><?= lang('Items.selectCategoryToManageSpecifications') ?></p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Scoped to specs modal tables */
    #categorySpecsModal .specs-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #6c757d;
        border-bottom-color: #dee2e6;
        font-weight: 600;
    }

    #categorySpecsModal .specs-table tbody td {
        font-size: 0.82rem;
        color: #343a40;
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
        vertical-align: middle;
        border-top-color: #f1f3f5;
    }

    #categorySpecsModal .specs-table tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var specsModal = document.getElementById('categorySpecsModal');
        if (!specsModal) {
            return;
        }

        var specsBody = document.getElementById('categorySpecsBody');
        var specsCategoryName = document.getElementById('specsCategoryName');
        var specsBaseUrl = '<?= site_url(ADMIN_AREA . '/items/categories') ?>';

        document.querySelectorAll('.category-specs-link').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();

                var categoryId = this.getAttribute('data-category-id');
                var categoryName = this.getAttribute('data-category-name') || '';

                if (!categoryId) {
                    return;
                }

                specsCategoryName.textContent = categoryName;
                specsBody.innerHTML = '<p class="text-muted mb-0"><?= esc(lang('Items.loadingSpecifications')) ?></p>';

                var modal = new bootstrap.Modal(specsModal);
                modal.show();

                fetch(specsBaseUrl + '/' + categoryId + '/specs')
                    .then(function (response) {
                        return response.text();
                    })
                    .then(function (html) {
                        specsBody.innerHTML = html;
                    })
                    .catch(function () {
                        specsBody.innerHTML = '<p class="text-danger mb-0"><?= esc(lang('Items.couldNotLoadSpecifications')) ?></p>';
                    });
            });
        });

        var confirmModalEl = document.getElementById('specsConfirmModal');
        var confirmModal = confirmModalEl ? new bootstrap.Modal(confirmModalEl) : null;
        var confirmBtn = document.getElementById('specsConfirmDeleteBtn');
        var pendingDeleteForm = null;

        function submitSpecsForm(form) {
            var action = form.getAttribute('action');
            var method = (form.getAttribute('method') || 'post').toUpperCase();

            var formData = new FormData(form);

            fetch(action, {
                method: method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
            })
                .then(function (response) {
                    return response.text();
                })
                .then(function (html) {
                    var content = document.getElementById('categorySpecsContent');
                    if (content) {
                        if (typeof form.reset === 'function') {
                            form.reset();
                        }

                        content.innerHTML = html;
                    }
                })
                .catch(function () {
                    alert('<?= esc(lang('Items.couldNotSaveChanges')) ?>');
                });
        }

        document.body.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form.classList.contains('js-specs-form')) {
                return;
            }

            event.preventDefault();

            var actionType = form.getAttribute('data-specs-action') || '';

            if (actionType === 'delete-parameter' || actionType === 'delete-group') {
                pendingDeleteForm = form;
                if (confirmModal) {
                    confirmModal.show();
                } else if (confirm('<?= esc(lang('Items.removeConfirmText')) ?>')) {
                    submitSpecsForm(form);
                }
                return;
            }

            submitSpecsForm(form);
        });

        if (confirmBtn && confirmModal) {
            confirmBtn.addEventListener('click', function () {
                if (pendingDeleteForm) {
                    submitSpecsForm(pendingDeleteForm);
                    pendingDeleteForm = null;
                }
                confirmModal.hide();
            });
        }

        document.body.addEventListener('click', function (event) {
            var btn = event.target.closest('.js-edit-parameter');
            if (!btn) {
                return;
            }

            event.preventDefault();

            var paramId = btn.getAttribute('data-id');
            var name = btn.getAttribute('data-name') || '';
            var unit = btn.getAttribute('data-unit') || '';
            var groupId = btn.getAttribute('data-group-id') || '0';

            if (!groupId || groupId === '0') {
                var collapseEl = document.getElementById('addGeneralParameterForm');
                var form = collapseEl ? collapseEl.querySelector('form') : null;
                if (!form) {
                    return;
                }

                var nameInput = document.getElementById('general_parameter_name');
                var unitInput = document.getElementById('general_measurement_unit');
                if (nameInput) nameInput.value = name;
                if (unitInput) unitInput.value = unit;

                var idInput = form.querySelector('input[name="parameter_id"]');
                if (!idInput) {
                    idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'parameter_id';
                    form.appendChild(idInput);
                }
                idInput.value = paramId;

                var bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                bsCollapse.show();
            } else {
                var collapseId = 'addParameterFormGroup' + groupId;
                var collapseElGroup = document.getElementById(collapseId);
                var formGroup = collapseElGroup ? collapseElGroup.querySelector('form') : null;
                if (!formGroup) {
                    return;
                }

                var nameInputGroup = formGroup.querySelector('input[name="parameter_name"]');
                var unitInputGroup = formGroup.querySelector('input[name="measurement_unit"]');
                if (nameInputGroup) nameInputGroup.value = name;
                if (unitInputGroup) unitInputGroup.value = unit;

                var idInputGroup = formGroup.querySelector('input[name="parameter_id"]');
                if (!idInputGroup) {
                    idInputGroup = document.createElement('input');
                    idInputGroup.type = 'hidden';
                    idInputGroup.name = 'parameter_id';
                    formGroup.appendChild(idInputGroup);
                }
                idInputGroup.value = paramId;

                var bsCollapseGroup = bootstrap.Collapse.getOrCreateInstance(collapseElGroup, { toggle: false });
                bsCollapseGroup.show();
            }
        });

        document.body.addEventListener('click', function (event) {
            var btn = event.target.closest('.js-edit-group');
            if (!btn) {
                return;
            }

            event.preventDefault();

            var groupId = btn.getAttribute('data-group-id');
            var name = btn.getAttribute('data-group-name') || '';
            var order = btn.getAttribute('data-group-order') || '';

            var collapseEl = document.getElementById('addGroupForm');
            var form = collapseEl ? collapseEl.querySelector('form') : null;
            if (!form) {
                return;
            }

            var nameInput = document.getElementById('group_name');
            var orderInput = document.getElementById('group_display_order');
            if (nameInput) nameInput.value = name;
            if (orderInput) orderInput.value = order;

            var idInput = form.querySelector('input[name="group_id"]');
            if (!idInput) {
                idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'group_id';
                form.appendChild(idInput);
            }
            idInput.value = groupId;

            var bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
            bsCollapse.show();
        });
    });
</script>

<div class="modal fade" id="specsConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title mb-0"><?= lang('Items.removeParameter') ?></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-0 small"><?= lang('Items.removeConfirmText') ?></p>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal"><?= lang('Items.cancel') ?></button>
                <button type="button" class="btn btn-sm btn-danger" id="specsConfirmDeleteBtn"><?= lang('Items.remove') ?></button>
            </div>
        </div>
    </div>
</div>
