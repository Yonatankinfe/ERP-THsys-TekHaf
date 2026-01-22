<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
    <h2>Documents</h2>
</x-page-head>

<style>
    .documents-grid {
        margin-top: 0.5rem;
    }

    .documents-toolbar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .documents-toolbar .btn {
        padding: 0.25rem 0.5rem;
    }

    .documents-toolbar .btn i {
        pointer-events: none;
    }

    .document-card {
        border-radius: 6px;
        border: 1px solid #e5e9f2;
        transition: box-shadow 0.15s ease, transform 0.15s ease;
        overflow: visible;
        position: relative;
        z-index: 0;
    }

    .document-card:hover,
    .document-card:focus-within {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
        z-index: 10;
    }

    .document-card .card-body {
        padding: 1.25rem 1rem 0.75rem;
    }

    .document-card-icon {
        font-size: 1.75rem;
        color: #6c7a89;
    }

    .document-card-title {
        font-size: 1rem;
        font-weight: 600;
        color: #34495e;
    }

    .document-card-number {
        font-size: 0.8rem;
        color: #95a5a6;
    }

    .document-card-meta {
        font-size: 0.8rem;
        color: #7f8c8d;
    }

    .document-card-footer {
        border-top: 1px solid #ecf0f1;
        padding-top: 0.5rem;
        margin-top: 0.5rem;
    }

    .document-card-actions .btn {
        padding-inline: 0.5rem;
        border: none;
        background-color: transparent;
        box-shadow: none;
    }

    .document-card .dropdown-menu {
        z-index: 1050;
    }

    .document-card .document-card-actions {
        position: absolute;
        top: 0.35rem;
        right: 0.35rem;
    }

    .documents-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #7f8c8d;
        border-bottom-color: #ecf0f1;
    }

    .documents-table tbody td {
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .documents-table-row {
        cursor: pointer;
    }

    .documents-table-row:hover {
        background-color: #f8f9fa;
    }

    .documents-clear-btn {
        border-radius: 999px;
        font-size: 0.8rem;
        padding: 0.4rem 0.75rem;
        color: #6c757d;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .documents-clear-btn:hover,
    .documents-clear-btn:focus {
        background-color: #e9ecef;
        color: #495057;
        box-shadow: 0 0 0 0.08rem rgba(108, 117, 125, 0.35);
    }

    .documents-table-name {
        font-weight: 500;
        color: #343a40;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 260px;
        display: inline-block;
    }

    .documents-table-owner-badge {
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 999px;
        background-color: #f1f3f5;
        color: #495057;
    }

    .documents-table-type-badge {
        font-size: 0.75rem;
        border-radius: 999px;
    }

    .documents-table td .documents-table-date {
        font-size: 0.8rem;
        color: #868e96;
    }

    .documents-search-wrapper {
        position: relative;
        max-width: 640px;
        margin: 0 auto 0.75rem;
    }

    .documents-search-input {
        border-radius: 999px;
        padding-left: 2.5rem;
        border-color: transparent;
        background-color: #f1f3f5;
        box-shadow: none;
    }

    .documents-search-input::placeholder {
        color: #adb5bd;
    }

    .documents-search-input:focus {
        background-color: #ffffff;
        border-color: #4dabf7;
        box-shadow: 0 0 0 0.08rem rgba(13, 110, 253, 0.25);
    }

    .documents-search-icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        pointer-events: none;
        font-size: 0.9rem;
    }

    .documents-filters-row {
        margin-bottom: 0.75rem;
    }

    .documents-filter-pill {
        border-radius: 999px !important;
        font-size: 0.8rem;
        padding: 0.25rem 1.5rem 0.25rem 0.75rem;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #495057;
        min-width: 130px;
    }

    .documents-filter-pill:focus {
        border-color: #4dabf7;
        box-shadow: 0 0 0 0.08rem rgba(13, 110, 253, 0.25);
    }
</style>

<x-admin-box>
    <div class="documents-toolbar">
        <div class="btn-group btn-group-sm" role="group" aria-label="View mode">
            <button type="button" class="btn btn-outline-secondary active" id="view-toggle-cards">
                <i class="fas fa-th-large"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary" id="view-toggle-list">
                <i class="fas fa-list"></i>
            </button>
        </div>
    </div>

    <!-- <form
        id="documents-filter-form"
        action="<?= site_url(ADMIN_AREA . '/documents') ?>"
        method="get"
        class="mb-3"
        >
        <div class="row justify-content-center mb-2">
            <div class="col-12 col-lg-8">
                <div class="documents-search-wrapper">
                    <span class="documents-search-icon">
                        <i class="fas fa-search"></i>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="<?= esc($search ?? '') ?>"
                        class="form-control documents-search-input"
                        placeholder="Search documents"
                    >
                </div>
            </div>
        </div>

        <div class="row documents-filters-row justify-content-center g-2">
            <div class="col-auto">
                <select name="owner" class="form-select documents-filter-pill">
                    <option value="">All owners</option>
                    <?php if (! empty($ownerTypes)) : ?>
                        <?php foreach ($ownerTypes as $owner) : ?>
                            <option value="<?= esc($owner->document_types) ?>" <?= (isset($selectedOwner) && $selectedOwner === $owner->document_types) ? 'selected' : '' ?>>
                                <?= esc($owner->document_types) ?>
                            </option>
                        <?php endforeach ?>
                    <?php endif ?>
                </select>
            </div>

            <div class="col-auto">
                <select name="document_type_id" class="form-select documents-filter-pill">
                    <option value="">All types</option>
                    <?php if (! empty($documentTypes)) : ?>
                        <?php foreach ($documentTypes as $type) : ?>
                            <option value="<?= esc($type->id) ?>" <?= (isset($selectedTypeId) && (int) $selectedTypeId === (int) $type->id) ? 'selected' : '' ?>>
                                <?= esc($type->name) ?>
                            </option>
                        <?php endforeach ?>
                    <?php endif ?>
                </select>
            </div>

            <div class="col-auto">
                <input
                    type="date"
                    name="from"
                    value="<?= esc($fromDate ?? '') ?>"
                    class="form-control documents-filter-pill"
                >
            </div>

            <div class="col-auto">
                <input
                    type="date"
                    name="to"
                    value="<?= esc($toDate ?? '') ?>"
                    class="form-control documents-filter-pill"
                >
            </div>

            <div class="col-auto">
                <button
                    type="button"
                    id="documents-filter-clear"
                    class="btn documents-clear-btn d-flex align-items-center justify-content-center"
                >
                    <i class="fas fa-times-circle me-1"></i>
                    <span><?= lang('DocumentType.clear')  ?></span>
                </button>
            </div>
        </div>
    </form> -->

    <?php if (! empty($documents)) : ?>
        <div
            id="documents-cards-view"
            class="row g-3 documents-grid documents-view"
        >
            <?php foreach ($documents as $document) : ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div
                        class="card h-100 shadow-sm document-card"
                        data-document-url="<?= ! empty($document->url) ? esc($document->url) : '' ?>"
                    >
                        <div class="card-body d-flex flex-column text-center">
                            <div class="mb-2">
                                <i class="fas fa-file-alt document-card-icon"></i>
                            </div>

                            <h5 class="card-title document-card-title mb-1">
                                <?= esc($document->title ?? $document->document_type ?? 'Document') ?>
                            </h5>

                            <?php if (! empty($document->document_number)) : ?>
                                <div class="document-card-number mb-3">
                                    <?= esc($document->document_number) ?>
                                </div>
                            <?php else : ?>
                                <div class="mb-2"></div>
                            <?php endif ?>

                            <div class="document-card-meta mb-3">
                                <?php if (! empty($document->document_types)) : ?>
                                    <div>
                                        Owner: <?= esc($document->document_types) ?>
                                        <?php if (! empty($document->type_id)) : ?>
                                            (#<?= esc($document->type_id) ?>)
                                        <?php endif ?>
                                    </div>
                                <?php endif ?>

                                <?php if (! empty($document->uploaded_at)) : ?>
                                    <div>Uploaded: <?= esc($document->uploaded_at) ?></div>
                                <?php endif ?>

                                <?php if (! empty($document->document_type)) : ?>
                                    <div>Type: <?= esc($document->document_type) ?></div>
                                <?php endif ?>
                            </div>

                            <div class="mt-auto document-card-footer d-flex justify-content-between align-items-center">
                                <div class="text-start">
                                    <?php
                                        $badgeText  = $document->document_type ?? '';
                                        $badgeClass = 'bg-secondary';

                                        $typeLabel = strtolower(trim((string) $badgeText));
                                        if ($typeLabel === 'quality') {
                                            $badgeClass = 'bg-primary';
                                        } elseif ($typeLabel === 'safety') {
                                            $badgeClass = 'bg-danger';
                                        } elseif ($typeLabel === 'environment' || $typeLabel === 'environmental') {
                                            $badgeClass = 'bg-success';
                                        } elseif ($typeLabel === 'production' || $typeLabel === 'commercial') {
                                            $badgeClass = 'bg-warning text-dark';
                                        }
                                    ?>

                                    <?php if (! empty($badgeText)) : ?>
                                        <span class="badge <?= esc($badgeClass) ?>">
                                            <?= esc($badgeText) ?>
                                        </span>
                                    <?php endif ?>
                                </div>

                                <div class="document-card-actions btn-group">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        title="Actions"
                                    >
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <?php if (! empty($document->url)) : ?>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="<?= esc($document->url) ?>"
                                                    target="_blank"
                                                >
                                                                                                        <?= lang('DocumentType.view')  ?>

                                                </a>
                                            </li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="<?= esc($document->url) ?>"
                                                    download
                                                >
                                                    <?= lang('DocumentType.download')  ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                        <?php else : ?>
                                            <li>
                                                <span class="dropdown-item disabled">                                                    <?= lang('DocumentType.view')  ?>
</span>
                                            </li>
                                            <li>
                                                <span class="dropdown-item disabled">                                                    <?= lang('DocumentType.download')  ?>
</span>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                        <?php endif ?>
                                        <li>
                                            <a
                                                class="dropdown-item"
                                                href="#"
                                                hx-get="<?= site_url(ADMIN_AREA . '/documents/edit-modal/' . esc($document->hash_id)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                                                                    <?= lang('DocumentType.edit')  ?>

                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a
                                                class="dropdown-item text-danger"
                                                href="#"
                                                hx-get="<?= site_url(ADMIN_AREA . '/documents/delete-modal/' . esc($document->hash_id)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>

        <div id="documents-list-view" class="documents-view d-none">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 documents-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Number</th>
                            <th>Owner</th>
                            <th>Type</th>
                            <th>Uploaded</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document) : ?>
                            <?php
                                $listTypeText  = $document->document_type ?? '';
                                $listTypeClass = 'bg-secondary';

                                $typeLabel = strtolower(trim((string) $listTypeText));
                                if ($typeLabel === 'quality') {
                                    $listTypeClass = 'bg-primary';
                                } elseif ($typeLabel === 'safety') {
                                    $listTypeClass = 'bg-danger';
                                } elseif ($typeLabel === 'environment' || $typeLabel === 'environmental') {
                                    $listTypeClass = 'bg-success';
                                } elseif ($typeLabel === 'production' || $typeLabel === 'commercial') {
                                    $listTypeClass = 'bg-warning text-dark';
                                }
                            ?>
                            <tr
                                class="documents-table-row"
                                data-document-url="<?= ! empty($document->url) ? esc($document->url) : '' ?>"
                            >
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-alt text-muted me-2"></i>
                                        <span class="documents-table-name">
                                            <?= esc($document->title ?? $document->document_type ?? 'Document') ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <?= ! empty($document->document_number) ? esc($document->document_number) : '&mdash;' ?>
                                </td>
                                <td>
                                    <?php if (! empty($document->document_types)) : ?>
                                        <span class="badge documents-table-owner-badge">
                                            <?= esc($document->document_types) ?>
                                        </span>
                                    <?php else : ?>
                                        &mdash;
                                    <?php endif ?>
                                </td>
                                <td>
                                    <?php if (! empty($listTypeText)) : ?>
                                        <span class="badge documents-table-type-badge <?= esc($listTypeClass) ?>">
                                            <?= esc($listTypeText) ?>
                                        </span>
                                    <?php else : ?>
                                        &mdash;
                                    <?php endif ?>
                                </td>
                                <td>
                                    <?php if (! empty($document->uploaded_at)) : ?>
                                        <span class="documents-table-date">
                                            <?= esc($document->uploaded_at) ?>
                                        </span>
                                    <?php else : ?>
                                        &mdash;
                                    <?php endif ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm document-card-actions">
                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            title="Actions"
                                        >
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if (! empty($document->url)) : ?>
                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        href="<?= esc($document->url) ?>"
                                                        target="_blank"
                                                    >
                                                        View
                                                    </a>
                                                </li>
                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        href="<?= esc($document->url) ?>"
                                                        download
                                                    >
                                                        Download
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                            <?php else : ?>
                                                <li>
                                                    <span class="dropdown-item disabled">View</span>
                                                </li>
                                                <li>
                                                    <span class="dropdown-item disabled">Download</span>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                            <?php endif ?>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/documents/edit-modal/' . esc($document->hash_id)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/documents/delete-modal/' . esc($document->hash_id)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else : ?>
        <div class="row">
            <div class="col-12">
                <div class="text-center py-4 text-muted">
                    No documents found.
                </div>
            </div>
        </div>
    <?php endif ?>

    <?php if (isset($pager)) : ?>
        <div class="mt-3 text-center">
            <?= $pager->links('default', 'bonfire_full') ?>
        </div>
    <?php endif ?>
</x-admin-box>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        function isInsideControl(target) {
            return target.closest('.document-card-actions') ||
                target.closest('a') ||
                target.closest('button') ||
                target.closest('.dropdown-menu');
        }

        var cards = document.querySelectorAll('.document-card[data-document-url]');

        cards.forEach(function (card) {
            var url = card.getAttribute('data-document-url');
            if (!url) {
                return;
            }

            card.style.cursor = 'pointer';

            card.addEventListener('click', function (event) {
                var target = event.target;

                if (isInsideControl(target)) {
                    return;
                }

                window.open(url, '_blank');
            });
        });

        var rows = document.querySelectorAll('.documents-table-row[data-document-url]');

        rows.forEach(function (row) {
            var url = row.getAttribute('data-document-url');
            if (!url) {
                return;
            }

            row.addEventListener('click', function (event) {
                var target = event.target;

                if (isInsideControl(target)) {
                    return;
                }

                window.open(url, '_blank');
            });
        });

        var cardsView = document.getElementById('documents-cards-view');
        var listView = document.getElementById('documents-list-view');
        var cardBtn = document.getElementById('view-toggle-cards');
        var listBtn = document.getElementById('view-toggle-list');

        if (cardsView && listView && cardBtn && listBtn) {
            var STORAGE_KEY = 'documents_view_mode';

            function setView(mode) {
                if (mode === 'list') {
                    listView.classList.remove('d-none');
                    cardsView.classList.add('d-none');
                    listBtn.classList.add('active');
                    cardBtn.classList.remove('active');
                } else {
                    cardsView.classList.remove('d-none');
                    listView.classList.add('d-none');
                    cardBtn.classList.add('active');
                    listBtn.classList.remove('active');
                    mode = 'cards';
                }

                try {
                    window.localStorage.setItem(STORAGE_KEY, mode);
                } catch (e) {
                    // Ignore storage errors
                }
            }

            cardBtn.addEventListener('click', function () {
                setView('cards');
            });

            listBtn.addEventListener('click', function () {
                setView('list');
            });

            var savedMode = null;
            try {
                savedMode = window.localStorage.getItem(STORAGE_KEY);
            } catch (e) {
                savedMode = null;
            }

            if (savedMode === 'list') {
                setView('list');
            } else {
                setView('cards');
            }
        }

        var filterForm = document.getElementById('documents-filter-form');
        if (filterForm) {
            var searchInput = filterForm.querySelector('input[name="q"]');
            var filterInputs = filterForm.querySelectorAll('select, input[type="date"]');
            var clearButton = document.getElementById('documents-filter-clear');

            filterInputs.forEach(function (input) {
                input.addEventListener('change', function () {
                    filterForm.submit();
                });
            });

            if (searchInput) {
                var searchTimer = null;
                var lastSearchValue = searchInput.value;

                searchInput.addEventListener('keyup', function () {
                    if (searchTimer) {
                        clearTimeout(searchTimer);
                    }

                    searchTimer = setTimeout(function () {
                        if (searchInput.value !== lastSearchValue) {
                            lastSearchValue = searchInput.value;
                            filterForm.submit();
                        }
                    }, 500);
                });
            }

            if (clearButton) {
                clearButton.addEventListener('click', function () {
                    if (searchInput) {
                        searchInput.value = '';
                    }

                    filterInputs.forEach(function (input) {
                        input.value = '';
                    });

                    try {
                        filterForm.querySelectorAll('input[type="hidden"]').forEach(function (hidden) {
                            if (hidden.name !== 'csrf_token' && hidden.name !== 'csrf_test_name') {
                                hidden.value = '';
                            }
                        });
                    } catch (e) {
                        // ignore
                    }

                    filterForm.submit();
                });
            }
        }
    });
</script>

<?php $this->endSection() ?>
