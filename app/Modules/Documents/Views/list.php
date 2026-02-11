<?php $this->extend('master') ?>

<?php $this->section('main') ?>


<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('DocumentType.documents') ?></h2>
        </div>
        <div class="col d-flex justify-content-end">
            <?php if (auth()->user()->can('departments.create')): ?>
                <button
                    type="button"
                    class="d-inline-flex align-items-center btn btn-primary rounded-pill"
                    hx-get="<?= url_to('documents-add-modal') ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                >
                    <?= lang('Company.addDocument') ?>
                </button>
            <?php endif ?>
        </div>
    </div>    
</x-page-head>

<style>
    .documents-grid {
        margin-top: 0.5rem;
    }

    .documents-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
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
        display: flex;
        align-items: center;
    }

    .documents-search-input {
        border-radius: 999px;
        padding-left: 2.5rem;
        border-color: transparent;
        background-color: #f1f3f5;
        box-shadow: none;
        flex: 1 1 auto;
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

    .documents-filter-toggle {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 1.5rem 0.25rem 0.75rem; 
        border-radius: 999px;
        border: 1px solid #dee2e6;
        background-color: #f8f9fa;
        color: #495057;
        font-size: 0.8rem; 
        cursor: pointer;
        min-width: 130px;
    }

    .documents-filter-toggle input[type="checkbox"] {
        display: none;
    }

    .documents-filter-toggle-icon {
        font-size: 0.9rem;
    }

    .documents-filter-toggle-label {
        margin-left: 0.35rem;
    }

    .documents-filter-toggle.documents-filter-toggle--active {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }

    .documents-filter-toggle.documents-filter-toggle--active .documents-filter-toggle-label {
        color: #fff;
    }
</style>

<x-admin-box>
    <div class="documents-toolbar">
        <div class="d-flex align-items-center">
            <div class="btn-group btn-group-sm me-2" role="group" aria-label="View mode">
                <button type="button" class="btn btn-outline-secondary active" id="view-toggle-cards">
                    <i class="fas fa-th-large"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary" id="view-toggle-list">
                    <i class="fas fa-list"></i>
                </button>
            </div>

            <?php
                $currentSortLabel = 'Date: Newest first';
                if (isset($sort)) {
                    if ($sort === 'oldest') {
                        $currentSortLabel = 'Date: Oldest first';
                    } elseif ($sort === 'size_desc') {
                        $currentSortLabel = 'Size: Largest first';
                    } elseif ($sort === 'size_asc') {
                        $currentSortLabel = 'Size: Smallest first';
                    }
                }
            ?>

            <div class="dropdown ms-2">
                <button
                    class="btn btn-outline-secondary btn-sm dropdown-toggle"
                    type="button"
                    id="documents-sort-dropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    Sort by
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="documents-sort-dropdown">
                    <li class="dropdown-header">
                        Sorted by: <?= esc($currentSortLabel) ?>
                    </li>
                    <li>
                        <a href="#" class="dropdown-item<?= isset($sort) && $sort === 'newest' ? ' active' : '' ?>" data-sort-value="newest">
                            Date: Newest first
                        </a>
                    </li>
                    <li>
                        <a href="#" class="dropdown-item<?= isset($sort) && $sort === 'oldest' ? ' active' : '' ?>" data-sort-value="oldest">
                            Date: Oldest first
                        </a>
                    </li>
                    <li>
                        <a href="#" class="dropdown-item<?= isset($sort) && $sort === 'size_desc' ? ' active' : '' ?>" data-sort-value="size_desc">
                            Size: Largest first
                        </a>
                    </li>
                    <li>
                        <a href="#" class="dropdown-item<?= isset($sort) && $sort === 'size_asc' ? ' active' : '' ?>" data-sort-value="size_asc">
                            Size: Smallest first
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <form
        id="documents-filter-form"
        action="<?= url_to('documents-list') ?>"
        method="get"
        class="mb-3"
    >
        <input type="hidden" name="sort" value="<?= esc($sort ?? 'newest') ?>">
        <div class="row justify-content-center mb-2 g-0">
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
                        placeholder="<?= lang('DocumentType.searchDocuments') ?>"
                    >
                    <button type="submit" class="btn border btn-outline-secondary ms-2 d-flex align-items-center gap-2 rounded-pill">
                        <span>Search</span> 
                    </button>
                </div>
            </div>
        </div>

        <div class="row documents-filters-row justify-content-center g-2">
            <div class="col-auto">
                <select name="file_type" class="form-select documents-filter-pill">
                    <option value=""><?= lang('DocumentType.allFileTypes') ?></option>
                    <option value="pdf" <?= isset($selectedFileType) && $selectedFileType === 'pdf' ? 'selected' : '' ?>>PDF</option>
                    <option value="docx" <?= isset($selectedFileType) && $selectedFileType === 'docx' ? 'selected' : '' ?>>Word (DOCX)</option>
                    <option value="xlsx" <?= isset($selectedFileType) && $selectedFileType === 'xlsx' ? 'selected' : '' ?>>Excel (XLSX)</option>
                    <option value="csv" <?= isset($selectedFileType) && $selectedFileType === 'csv' ? 'selected' : '' ?>>CSV</option>
                    <option value="pptx" <?= isset($selectedFileType) && $selectedFileType === 'pptx' ? 'selected' : '' ?>>PowerPoint (PPTX)</option>
                </select>
            </div>

            <div class="col-auto">
                <select name="document_type_id" class="form-select documents-filter-pill">
                    <option value=""><?= lang('DocumentType.allDocumentTypes') ?></option>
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
                <label
                    for="documents-filter-mine"
                    class="documents-filter-toggle <?= ! empty($onlyMine) ? 'documents-filter-toggle--active' : '' ?>"
                >
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="mine"
                        value="1"
                        id="documents-filter-mine"
                        <?= ! empty($onlyMine) ? 'checked' : '' ?>
                    >
                    <span class="documents-filter-toggle-icon">
                        <i class="fas fa-user"></i>
                    </span>
                    <span class="documents-filter-toggle-label">
                        <?= lang('DocumentType.uploadedByMe') ?>
                    </span>
                </label>
            </div>

            <div class="col-auto">
                <label
                    for="documents-filter-only-pinned"
                    class="documents-filter-toggle <?= ! empty($onlyPinned) ? 'documents-filter-toggle--active' : '' ?>"
                >
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="only_pinned"
                        value="1"
                        id="documents-filter-only-pinned"
                        <?= ! empty($onlyPinned) ? 'checked' : '' ?>
                    >
                    <span class="documents-filter-toggle-icon">
                        <i class="fas fa-star"></i>
                    </span>
                    <span class="documents-filter-toggle-label">
                        <?= lang('DocumentType.pinnedOnly') ?>
                    </span>
                </label>
            </div>

            <div class="col-auto">
                <input
                    type="text"
                    name="from"
                    id="documents-filter-from"
                    value="<?= esc($fromDate ?? '') ?>"
                    class="form-control documents-filter-pill"
                    placeholder="From mm/dd/yyyy"
                >
            </div>

            <div class="col-auto">
                <input
                    type="text"
                    name="to"
                    id="documents-filter-to"
                    value="<?= esc($toDate ?? '') ?>"
                    class="form-control documents-filter-pill"
                    placeholder="To mm/dd/yyyy"
                >
            </div>

            <div class="col-auto">
                <button
                    type="button"
                    id="documents-filter-clear"
                    class="btn documents-clear-btn d-flex align-items-center justify-content-center"
                >
                    <i class="fas fa-times-circle me-1"></i>
                    <span><?= lang('DocumentType.clear') ?></span>
                </button>
            </div>
        </div>
    </form>

    <?php if (! empty($documents)) : ?>
        <div
            id="documents-cards-view"
            class="row g-3 documents-grid documents-view"
            _="on htmx:afterSwap from .document-card-actions if event.target.querySelector('i.fas.fa-star') then put event.target.closest('.col-12') at the start of me end"
        >
            <?php foreach ($documents as $document) : ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div
                        class="card h-100 shadow-sm document-card"
                        data-document-url="<?= ! empty($document->url) ? esc($document->url) : '' ?>"
                    >
                        <div class="card-body d-flex flex-column text-center">
                            <div class="mb-2">
                                <?php
                                    $cardIconClass = 'fa-file-alt';
                                    $cardIconColor = 'text-secondary';
                                    $cardExt = strtolower((string) ($document->file_extension ?? ''));
                                    
                                    // Document types
                                    if ($cardExt === 'pdf') {
                                        $cardIconClass = 'fa-file-pdf';
                                        $cardIconColor = 'text-danger'; 
                                    } 
                                    // Word documents
                                    elseif (in_array($cardExt, ['doc', 'docx', 'docm', 'dot', 'dotx', 'dotm'], true)) {
                                        $cardIconClass = 'fa-file-word';
                                        $cardIconColor = 'text-primary'; 
                                    } 
                                    // Excel/Spreadsheets
                                    elseif (in_array($cardExt, ['xls', 'xlsx', 'xlsm', 'xlsb', 'xlt', 'xltx', 'xltm'], true)) {
                                        $cardIconClass = 'fa-file-excel';
                                        $cardIconColor = 'text-success'; 
                                    }
                                    // CSV files
                                    elseif ($cardExt === 'csv') {
                                        $cardIconClass = 'fa-file-csv';
                                        $cardIconColor = 'text-success'; 
                                    }
                                    // PowerPoint
                                    elseif (in_array($cardExt, ['ppt', 'pptx', 'pptm', 'pot', 'potx', 'potm', 'pps', 'ppsx', 'ppsm'], true)) {
                                        $cardIconClass = 'fa-file-powerpoint';
                                        $cardIconColor = 'text-warning'; 
                                    }
                                    // Images
                                    elseif (in_array($cardExt, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'tiff', 'tif'], true)) {
                                        $cardIconClass = 'fa-file-image';
                                        $cardIconColor = 'text-info'; 
                                    }
                                    // Archives
                                    elseif (in_array($cardExt, ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'], true)) {
                                        $cardIconClass = 'fa-file-archive';
                                        $cardIconColor = 'text-dark'; 
                                    }
                                    // Text files
                                    elseif (in_array($cardExt, ['txt', 'rtf', 'md', 'log', 'ini', 'conf', 'yml', 'yaml', 'json', 'xml', 'html', 'htm'], true)) {
                                        $cardIconClass = 'fa-file-alt';
                                        $cardIconColor = 'text-muted'; 
                                    }
                                    // Audio files
                                    elseif (in_array($cardExt, ['mp3', 'wav', 'ogg', 'flac', 'aac', 'wma', 'm4a'], true)) {
                                        $cardIconClass = 'fa-file-audio';
                                        $cardIconColor = 'text-purple'; 
                                    }
                                    // Video files
                                    elseif (in_array($cardExt, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'm4v'], true)) {
                                        $cardIconClass = 'fa-file-video';
                                        $cardIconColor = 'text-indigo'; 
                                    }
                                    // Code files
                                    elseif (in_array($cardExt, ['php', 'js', 'css', 'py', 'java', 'cpp', 'c', 'h', 'sql', 'sh', 'bat'], true)) {
                                        $cardIconClass = 'fa-file-code';
                                        $cardIconColor = 'text-brown'; 
                                    }
                                    // Adobe files
                                    elseif ($cardExt === 'psd') {
                                        $cardIconClass = 'fa-file-image';
                                        $cardIconColor = 'text-pink'; 
                                    } elseif (in_array($cardExt, ['ai', 'eps'], true)) {
                                        $cardIconClass = 'fa-file-image';
                                        $cardIconColor = 'text-orange'; 
                                    } elseif (in_array($cardExt, ['indd', 'idml'], true)) {
                                        $cardIconClass = 'fa-file-alt';
                                        $cardIconColor = 'text-deep-purple'; 
                                    }
                                    // E-book formats
                                    elseif (in_array($cardExt, ['epub', 'mobi', 'azw', 'azw3'], true)) {
                                        $cardIconClass = 'fa-book';
                                        $cardIconColor = 'text-teal';
                                    }
                                ?>
                                <i class="fas <?= esc($cardIconClass) ?> document-card-icon <?= esc($cardIconColor) ?>"></i>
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
                                        <?= esc($document->file_extension) ?>
                                      
                                    </div>
                                <?php endif ?>

                                <?php if (! empty($document->uploaded_at)) : ?>
                                    <div><?= lang('DocumentType.uploaded') ?>: <?= esc($document->uploaded_at) ?></div>
                                <?php endif ?>

                                <?php if (! empty($document->document_type)) : ?>
                                    <div><?= lang('DocumentType.documentType') ?>: <?= esc($document->document_type) ?></div>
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

                                <?= view('App\\Modules\\Documents\\Views\\_pin_actions', ['document' => $document, 'context' => 'card']) ?>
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
                            <th><?= lang('DocumentType.name') ?></th>
                            <th><?= lang('DocumentType.number') ?></th>
                            <!-- <th><?= lang('DocumentType.owner') ?></th> -->
                            <th><?= lang('DocumentType.documentType') ?></th>
                            <th><?= lang('DocumentType.uploaded') ?></th>
                            <th><?= lang('DocumentType.size') ?></th>
                            <th class="text-end"><?= lang('DocumentType.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody
                        _="on htmx:afterSwap from .document-card-actions if event.target.querySelector('i.fas.fa-star') then put event.target.closest('tr') at the start of me end"
                    >
                        <?php foreach ($documents as $document) : ?>
                            <?php
                                $listTypeText  = $document->document_type ?? '';
                                $listTypeClass = 'bg-secondary';
                                
                                // Determine icon class and color for list view too
                                $fileIconClass = 'fa-file-alt';
                                $fileIconColor = 'text-secondary'; // Default color
                                $rowExt = strtolower((string) ($document->file_extension ?? ''));
                                
                                // Document types
                                if ($rowExt === 'pdf') {
                                    $fileIconClass = 'fa-file-pdf';
                                    $fileIconColor = 'text-danger'; // Red
                                }
                                // Word documents
                                elseif (in_array($rowExt, ['doc', 'docx', 'docm', 'dot', 'dotx', 'dotm'], true)) {
                                    $fileIconClass = 'fa-file-word';
                                    $fileIconColor = 'text-primary'; // Blue
                                }
                                // Excel/Spreadsheets
                                elseif (in_array($rowExt, ['xls', 'xlsx', 'xlsm', 'xlsb', 'xlt', 'xltx', 'xltm'], true)) {
                                    $fileIconClass = 'fa-file-excel';
                                    $fileIconColor = 'text-success'; // Green
                                }
                                // CSV files
                                elseif ($rowExt === 'csv') {
                                    $fileIconClass = 'fa-file-csv';
                                    $fileIconColor = 'text-success'; // Green like Excel
                                }
                                // PowerPoint
                                elseif (in_array($rowExt, ['ppt', 'pptx', 'pptm', 'pot', 'potx', 'potm', 'pps', 'ppsx', 'ppsm'], true)) {
                                    $fileIconClass = 'fa-file-powerpoint';
                                    $fileIconColor = 'text-warning'; // Orange
                                }
                                // Images
                                elseif (in_array($rowExt, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'tiff', 'tif'], true)) {
                                    $fileIconClass = 'fa-file-image';
                                    $fileIconColor = 'text-info'; // Cyan
                                }
                                // Archives
                                elseif (in_array($rowExt, ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'], true)) {
                                    $fileIconClass = 'fa-file-archive';
                                    $fileIconColor = 'text-dark'; // Dark
                                }
                                // Text files
                                elseif (in_array($rowExt, ['txt', 'rtf', 'md', 'log', 'ini', 'conf', 'yml', 'yaml', 'json', 'xml', 'html', 'htm'], true)) {
                                    $fileIconClass = 'fa-file-alt';
                                    $fileIconColor = 'text-muted'; // Gray
                                }
                                // Audio files
                                elseif (in_array($rowExt, ['mp3', 'wav', 'ogg', 'flac', 'aac', 'wma', 'm4a'], true)) {
                                    $fileIconClass = 'fa-file-audio';
                                    $fileIconColor = 'text-purple'; // Purple
                                }
                                // Video files
                                elseif (in_array($rowExt, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'm4v'], true)) {
                                    $fileIconClass = 'fa-file-video';
                                    $fileIconColor = 'text-indigo'; // Indigo
                                }
                                // Code files
                                elseif (in_array($rowExt, ['php', 'js', 'css', 'py', 'java', 'cpp', 'c', 'h', 'sql', 'sh', 'bat'], true)) {
                                    $fileIconClass = 'fa-file-code';
                                    $fileIconColor = 'text-brown'; // Brown
                                }
                                // Adobe files
                                elseif ($rowExt === 'psd') {
                                    $fileIconClass = 'fa-file-image';
                                    $fileIconColor = 'text-pink'; // Pink
                                } elseif (in_array($rowExt, ['ai', 'eps'], true)) {
                                    $fileIconClass = 'fa-file-image';
                                    $fileIconColor = 'text-orange'; // Orange
                                } elseif (in_array($rowExt, ['indd', 'idml'], true)) {
                                    $fileIconClass = 'fa-file-alt';
                                    $fileIconColor = 'text-deep-purple'; // Deep purple
                                }
                                // E-book formats
                                elseif (in_array($rowExt, ['epub', 'mobi', 'azw', 'azw3'], true)) {
                                    $fileIconClass = 'fa-book';
                                    $fileIconColor = 'text-teal'; // Teal
                                }
                                
                                // Your existing badge class logic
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
                                        <i class="fas <?= esc($fileIconClass) ?> <?= esc($fileIconColor) ?> me-2"></i>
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
                                <td>
                                    <?php
                                        $sizeLabel = null;
                                        if (isset($document->file_size) && (int) $document->file_size > 0) {
                                            $bytes = (int) $document->file_size;
                                            if ($bytes >= 1073741824) {
                                                $sizeLabel = round($bytes / 1073741824, 2) . ' GB';
                                            } elseif ($bytes >= 1048576) {
                                                $sizeLabel = round($bytes / 1048576, 2) . ' MB';
                                            } elseif ($bytes >= 1024) {
                                                $sizeLabel = round($bytes / 1024, 2) . ' KB';
                                            } else {
                                                $sizeLabel = $bytes . ' B';
                                            }
                                        }
                                    ?>
                                    <?php if ($sizeLabel !== null) : ?>
                                        <span class="documents-table-date">
                                            <?= esc($sizeLabel) ?>
                                        </span>
                                    <?php else : ?>
                                        &mdash;
                                    <?php endif ?>
                                </td>
                                <td class="text-end">
                                    <?= view('App\\Modules\\Documents\\Views\\_pin_actions', ['document' => $document, 'context' => 'row']) ?>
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
                    <?= lang('DocumentType.noDocumentsFound') ?>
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
        if (typeof flatpickr !== 'undefined') {
            flatpickr('#documents-filter-from', {
                enableTime: false,
                dateFormat: 'Y-m-d',
                maxDate: 'today',
                disableMobile: true,
                locale: {
                    firstDayOfWeek: 1
                }
            });

            flatpickr('#documents-filter-to', {
                enableTime: false,
                dateFormat: 'Y-m-d',
                maxDate: 'today',
                disableMobile: true,
                locale: {
                    firstDayOfWeek: 1
                }
            });
        }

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
            var filterInputs = filterForm.querySelectorAll('select, input[name="from"], input[name="to"], input[type="checkbox"]');
            var clearButton = document.getElementById('documents-filter-clear');
            var sortInput = filterForm.querySelector('input[name="sort"]');
            var sortLinks = document.querySelectorAll('#documents-sort-dropdown + .dropdown-menu a[data-sort-value]');

            function submitCleanFilters() {
                var actionUrl = filterForm.getAttribute('action') || window.location.pathname;
                var formData = new FormData(filterForm);
                var params = new URLSearchParams();

                formData.forEach(function (value, key) {
                    if (value === null) {
                        return;
                    }

                    if (typeof value === 'string') {
                        value = value.trim();
                    }

                    if (value === '') {
                        return;
                    }

                    if (key === 'sort' && value === 'newest') {
                        return;
                    }

                    params.append(key, value);
                });

                var query = params.toString();
                window.location.href = query ? (actionUrl + '?' + query) : actionUrl;
            }

            filterInputs.forEach(function (input) {
                input.addEventListener('change', function () {
                    submitCleanFilters();
                });
            });

            if (clearButton) {
                clearButton.addEventListener('click', function () {
                    if (searchInput) {
                        searchInput.value = '';
                    }

                    filterInputs.forEach(function (input) {
                        if (input.tagName.toLowerCase() === 'select') {
                            input.value = '';
                        } else if (input.name === 'from' || input.name === 'to') {
                            if (input._flatpickr) {
                                input._flatpickr.clear();
                            }
                            input.value = '';
                        } else if (input.type === 'checkbox') {
                            input.checked = false;
                        }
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

                    if (sortInput) {
                        sortInput.value = 'newest';
                    }

                    submitCleanFilters();
                });
            }

            if (sortInput && sortLinks.length) {
                sortLinks.forEach(function (link) {
                    link.addEventListener('click', function (event) {
                        event.preventDefault();

                        var value = link.getAttribute('data-sort-value') || '';
                        sortInput.value = value || 'newest';

                        submitCleanFilters();
                    });
                });
            }
        }
    });
</script>

<?php $this->endSection() ?>