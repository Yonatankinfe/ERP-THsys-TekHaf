<?php if (! empty($documents)) : ?>
    <div
        id="documents-results"
        hx-boost="true"
        hx-target="#documents-results"
        hx-swap="outerHTML"
    >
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

                                    if ($cardExt === 'pdf') {
                                        $cardIconClass = 'fa-file-pdf';
                                        $cardIconColor = 'text-danger';
                                    } elseif (in_array($cardExt, ['doc', 'docx', 'docm', 'dot', 'dotx', 'dotm'], true)) {
                                        $cardIconClass = 'fa-file-word';
                                        $cardIconColor = 'text-primary';
                                    } elseif (in_array($cardExt, ['xls', 'xlsx', 'xlsm', 'xlsb', 'xlt', 'xltx', 'xltm'], true)) {
                                        $cardIconClass = 'fa-file-excel';
                                        $cardIconColor = 'text-success';
                                    } elseif ($cardExt === 'csv') {
                                        $cardIconClass = 'fa-file-csv';
                                        $cardIconColor = 'text-success';
                                    } elseif (in_array($cardExt, ['ppt', 'pptx', 'pptm', 'pot', 'potx', 'potm', 'pps', 'ppsx', 'ppsm'], true)) {
                                        $cardIconClass = 'fa-file-powerpoint';
                                        $cardIconColor = 'text-warning';
                                    } elseif (in_array($cardExt, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'tiff', 'tif'], true)) {
                                        $cardIconClass = 'fa-file-image';
                                        $cardIconColor = 'text-info';
                                    } elseif (in_array($cardExt, ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'], true)) {
                                        $cardIconClass = 'fa-file-archive';
                                        $cardIconColor = 'text-dark';
                                    } elseif (in_array($cardExt, ['txt', 'rtf', 'md', 'log', 'ini', 'conf', 'yml', 'yaml', 'json', 'xml', 'html', 'htm'], true)) {
                                        $cardIconClass = 'fa-file-alt';
                                        $cardIconColor = 'text-muted';
                                    } elseif (in_array($cardExt, ['mp3', 'wav', 'ogg', 'flac', 'aac', 'wma', 'm4a'], true)) {
                                        $cardIconClass = 'fa-file-audio';
                                        $cardIconColor = 'text-purple';
                                    } elseif (in_array($cardExt, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'm4v'], true)) {
                                        $cardIconClass = 'fa-file-video';
                                        $cardIconColor = 'text-indigo';
                                    } elseif (in_array($cardExt, ['php', 'js', 'css', 'py', 'java', 'cpp', 'c', 'h', 'sql', 'sh', 'bat'], true)) {
                                        $cardIconClass = 'fa-file-code';
                                        $cardIconColor = 'text-brown';
                                    } elseif ($cardExt === 'psd') {
                                        $cardIconClass = 'fa-file-image';
                                        $cardIconColor = 'text-pink';
                                    } elseif (in_array($cardExt, ['ai', 'eps'], true)) {
                                        $cardIconClass = 'fa-file-image';
                                        $cardIconColor = 'text-orange';
                                    } elseif (in_array($cardExt, ['indd', 'idml'], true)) {
                                        $cardIconClass = 'fa-file-alt';
                                        $cardIconColor = 'text-deep-purple';
                                    } elseif (in_array($cardExt, ['epub', 'mobi', 'azw', 'azw3'], true)) {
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
                                    <div>
                                        <?= esc($sizeLabel) ?>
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
                            <th><?= lang('DocumentType.documentType') ?></th>
                            <th><?= lang('DocumentType.uploaded') ?></th>
                            <th><?= lang('DocumentType.size') ?></th>
                            <th class="text-end"><?= lang('DocumentType.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody _="on htmx:afterSwap from .document-card-actions if event.target.querySelector('i.fas.fa-star') then put event.target.closest('tr') at the start of me end">
                        <?php foreach ($documents as $document) : ?>
                            <?php
                                $listTypeText  = $document->document_type ?? '';
                                $listTypeClass = 'bg-secondary';

                                $fileIconClass = 'fa-file-alt';
                                $fileIconColor = 'text-secondary';
                                $rowExt = strtolower((string) ($document->file_extension ?? ''));

                                if ($rowExt === 'pdf') {
                                    $fileIconClass = 'fa-file-pdf';
                                    $fileIconColor = 'text-danger';
                                } elseif (in_array($rowExt, ['doc', 'docx', 'docm', 'dot', 'dotx', 'dotm'], true)) {
                                    $fileIconClass = 'fa-file-word';
                                    $fileIconColor = 'text-primary';
                                } elseif (in_array($rowExt, ['xls', 'xlsx', 'xlsm', 'xlsb', 'xlt', 'xltx', 'xltm'], true)) {
                                    $fileIconClass = 'fa-file-excel';
                                    $fileIconColor = 'text-success';
                                } elseif ($rowExt === 'csv') {
                                    $fileIconClass = 'fa-file-csv';
                                    $fileIconColor = 'text-success';
                                } elseif (in_array($rowExt, ['ppt', 'pptx', 'pptm', 'pot', 'potx', 'potm', 'pps', 'ppsx', 'ppsm'], true)) {
                                    $fileIconClass = 'fa-file-powerpoint';
                                    $fileIconColor = 'text-warning';
                                } elseif (in_array($rowExt, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp', 'tiff', 'tif'], true)) {
                                    $fileIconClass = 'fa-file-image';
                                    $fileIconColor = 'text-info';
                                } elseif (in_array($rowExt, ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'], true)) {
                                    $fileIconClass = 'fa-file-archive';
                                    $fileIconColor = 'text-dark';
                                } elseif (in_array($rowExt, ['txt', 'rtf', 'md', 'log', 'ini', 'conf', 'yml', 'yaml', 'json', 'xml', 'html', 'htm'], true)) {
                                    $fileIconClass = 'fa-file-alt';
                                    $fileIconColor = 'text-muted';
                                } elseif (in_array($rowExt, ['mp3', 'wav', 'ogg', 'flac', 'aac', 'wma', 'm4a'], true)) {
                                    $fileIconClass = 'fa-file-audio';
                                    $fileIconColor = 'text-purple';
                                } elseif (in_array($rowExt, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'm4v'], true)) {
                                    $fileIconClass = 'fa-file-video';
                                    $fileIconColor = 'text-indigo';
                                } elseif (in_array($rowExt, ['php', 'js', 'css', 'py', 'java', 'cpp', 'c', 'h', 'sql', 'sh', 'bat'], true)) {
                                    $fileIconClass = 'fa-file-code';
                                    $fileIconColor = 'text-brown';
                                } elseif ($rowExt === 'psd') {
                                    $fileIconClass = 'fa-file-image';
                                    $fileIconColor = 'text-pink';
                                } elseif (in_array($rowExt, ['ai', 'eps'], true)) {
                                    $fileIconClass = 'fa-file-image';
                                    $fileIconColor = 'text-orange';
                                } elseif (in_array($rowExt, ['indd', 'idml'], true)) {
                                    $fileIconClass = 'fa-file-alt';
                                    $fileIconColor = 'text-deep-purple';
                                } elseif (in_array($rowExt, ['epub', 'mobi', 'azw', 'azw3'], true)) {
                                    $fileIconClass = 'fa-book';
                                    $fileIconColor = 'text-teal';
                                }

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
                            <tr class="documents-table-row" data-document-url="<?= ! empty($document->url) ? esc($document->url) : '' ?>">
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

        <?php if (isset($pager)) : ?>
            <div class="mt-3 text-center">
                <?= $pager->links('default', 'bonfire_full') ?>
            </div>
        <?php endif ?>
    </div>
<?php else : ?>
    <div id="documents-results" hx-boost="true" hx-target="#documents-results" hx-swap="outerHTML">
       

        <div class="container">
<div class="row justify-content-center">
<div class="col-md-9">
<div class="text-center mt-4 mb-4 text-secondary"><i class="fas fa-search fa-7x text-muted "></i> </div>
<div class="text-center text-secondary"><h3>No matching records found</h3>
</div>
</div>
</div>
</div>

        <?php if (isset($pager)) : ?>
            <div class="mt-3 text-center">
                <?= $pager->links('default', 'bonfire_full') ?>
            </div>
        <?php endif ?>
    </div>
<?php endif ?>
