<div class="modal fade" id="itemSpecsModal" tabindex="-1" aria-labelledby="itemSpecsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header px-5 position-relative modal-shape-header bg-shape border-0">
                <div class="position-relative z-1 d-flex flex-column">
                    <h5 class="modal-title fw-semibold" id="itemSpecsModalLabel">
                        <i class="fas fa-sliders-h me-2 text-primary"></i>
                        <?= lang('Items.specifications') ?>
                    </h5>
                </div>
                <div>
                    <button
                        type="button"
                        class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body py-4 px-5" id="itemSpecsBody">
                <p class="text-muted mb-0"><?= lang('Items.loadingSpecifications') ?></p>
            </div>
        </div>
    </div>
</div>

<style>
    #itemSpecsModal .specs-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #6c757d;
        border-bottom-color: #dee2e6;
        font-weight: 600;
    }

    #itemSpecsModal .specs-table tbody td {
        font-size: 0.82rem;
        color: #343a40;
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
        vertical-align: middle;
        border-top-color: #f1f3f5;
    }

    #itemSpecsModal .specs-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    #itemSpecsModal .specs-table {
        table-layout: fixed;
    }

    #itemSpecsModal .specs-table th:nth-child(1),
    #itemSpecsModal .specs-table td:nth-child(1) {
        width: 35%;
    }

    #itemSpecsModal .specs-table th:nth-child(2),
    #itemSpecsModal .specs-table td:nth-child(2) {
        width: 20%;
    }

    #itemSpecsModal .specs-table th:nth-child(3),
    #itemSpecsModal .specs-table td:nth-child(3) {
        width: 45%;
    }

    #itemSpecsModal .specs-table td:nth-child(3) input.form-control {
        width: 100%;
    }

    #itemSpecsModal [data-copy-specs-wrapper="1"] .position-relative,
    #itemSpecsModal [data-copy-specs-wrapper="1"] .input-group,
    #itemSpecsModal #copyFromItemSuggestions {
        max-width: 240px;
    }

    #itemSpecsModal #copyFromItemSuggestions {
        overflow-x: hidden;
    }

    #itemSpecsModal #copyFromItemSearch {
        font-size: 0.75rem;
    }

    #itemSpecsModal #copyFromItemSuggestions .dropdown-item {
        display: block;
        width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.75rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var specsModal = document.getElementById('itemSpecsModal');
        if (!specsModal) {
            return;
        }

        function setupCopySpecsSearch() {
            var body = document.getElementById('itemSpecsBody');
            if (!body) {
                return;
            }

            var wrapper = body.querySelector('[data-copy-specs-wrapper="1"]');
            if (!wrapper) {
                return;
            }

            var input    = wrapper.querySelector('#copyFromItemSearch');
            var hidden   = wrapper.querySelector('#copyFromItemId');
            var dropdown = wrapper.querySelector('#copyFromItemSuggestions');

            if (!input || !hidden || !dropdown) {
                return;
            }

            var items = [];
            var dataAttr = input.getAttribute('data-copy-items');
            if (dataAttr) {
                try {
                    items = JSON.parse(dataAttr);
                } catch (e) {
                    items = [];
                }
            }

            function closeDropdown() {
                dropdown.classList.add('d-none');
                dropdown.classList.remove('show');
                dropdown.innerHTML = '';
            }

            function showSuggestions(term) {
                var q = (term || '').trim().toLowerCase();
                dropdown.innerHTML = '';

                if (!q) {
                    closeDropdown();
                    return;
                }

                var matches = items.filter(function (item) {
                    return (item.text || '').toLowerCase().indexOf(q) !== -1;
                }).slice(0, 10);

                if (!matches.length) {
                    closeDropdown();
                    return;
                }

                matches.forEach(function (item) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'dropdown-item small';
                    btn.textContent = item.text;
                    btn.setAttribute('data-id', item.id);
                    dropdown.appendChild(btn);
                });

                dropdown.classList.remove('d-none');
                dropdown.classList.add('show');
            }

            input.addEventListener('input', function () {
                hidden.value = '';
                showSuggestions(input.value);
            });

            input.addEventListener('focus', function () {
                if (input.value && dropdown.classList.contains('d-none')) {
                    showSuggestions(input.value);
                }
            });

            dropdown.addEventListener('click', function (event) {
                var btn = event.target.closest('.dropdown-item');
                if (!btn) {
                    return;
                }

                var id = btn.getAttribute('data-id') || '';
                var text = btn.textContent || '';

                input.value = text;
                hidden.value = id;
                closeDropdown();

                if (id) {
                    var changeEvt = new Event('change', { bubbles: true });
                    hidden.dispatchEvent(changeEvt);
                }
            });
        }

        function closeCopySpecsDropdownOnOutsideClick(event) {
            var wrapper = document.querySelector('[data-copy-specs-wrapper="1"]');
            if (!wrapper) {
                return;
            }

            if (!wrapper.contains(event.target)) {
                var dropdown = wrapper.querySelector('#copyFromItemSuggestions');
                if (!dropdown) {
                    return;
                }

                dropdown.classList.add('d-none');
                dropdown.classList.remove('show');
                dropdown.innerHTML = '';
            }
        }

        setupCopySpecsSearch();

        document.body.addEventListener('htmx:afterSwap', function (event) {
            if (!event.detail || !event.detail.target) {
                return;
            }

            var target = event.detail.target;
            if (target && target.id === 'itemSpecsBody') {
                setupCopySpecsSearch();
            }
        });

        document.addEventListener('click', closeCopySpecsDropdownOnOutsideClick);

        document.body.addEventListener('click', function (event) {
            var btn = event.target.closest('.js-item-specs-link');
            if (!btn) {
                return;
            }

            var itemId = btn.getAttribute('data-item-id');
            var categoryName = btn.getAttribute('data-category-name') || '';

            if (!itemId) {
                return;
            }

            var body = document.getElementById('itemSpecsBody');
            if (body) {
                body.innerHTML = '<p class="text-muted mb-0"><?= esc(lang('Items.loadingSpecifications'), 'js') ?></p>';
            }

            var modal = bootstrap.Modal.getOrCreateInstance(specsModal);
            modal.show();
        });

        document.body.addEventListener('htmx:beforeRequest', function (event) {
            if (!event.detail || !event.detail.elt) {
                return;
            }

            var elt = event.detail.elt;
            if (elt.id !== 'itemSpecsForm') {
                return;
            }

            var controls = elt.querySelectorAll('input, button');
            controls.forEach(function (el) {
                el.disabled = true;
            });
        });

        document.body.addEventListener('htmx:afterRequest', function (event) {
            if (!event.detail || !event.detail.elt) {
                return;
            }

            var elt = event.detail.elt;
            if (elt.id !== 'itemSpecsForm') {
                return;
            }

            var controls = elt.querySelectorAll('input, button');
            controls.forEach(function (el) {
                el.disabled = false;
            });
        });
    });
</script>
