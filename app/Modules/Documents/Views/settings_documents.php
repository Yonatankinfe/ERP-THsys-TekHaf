<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
    <h2><?= lang('DocumentType.settingsTitle') ?></h2>
</x-page-head>
<x-admin-box>
            <legend><?= lang('DocumentType.documentTypes') ?></legend>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div>
            <button
                class="btn btn-primary rounded-pill d-flex align-items-center px-3 gap-2"
                hx-get="<?= url_to('documents-types-add') ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                <span><?= lang('DocumentType.addDocumentType') ?></span>
            </button>
            
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('DocumentType.name') ?></th>
                    <th class="px-4 py-3"><?= lang('DocumentType.description') ?></th>
                    <th class="px-4 py-3"><?= lang('DocumentType.requiresApproval') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('DocumentType.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($documentTypes) && is_array($documentTypes)) : ?>
                    <?php $index = 0; ?>
                    <?php foreach ($documentTypes as $type) : ?>
                        <?php $index++; ?>
                        <tr>
                            <td class="px-4 py-2">
                                <?= esc($type->name) ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= esc($type->description) ?>
                            </td>
                            <td class="px-4 py-2">
                                <?php if (! empty($type->requires_approval)) : ?>
                                    <span class="badge bg-success ">Yes</span>
                                <?php else : ?>
                                    &mdash;
                                <?php endif; ?>
                            </td>
                            <td class="text-end px-4 py-2">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="docTypeActions<?= $index ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="docTypeActions<?= $index ?>">
                                       
                                    <li>
                                            <a class="dropdown-item"
                                               href="#"
                                               hx-get="<?= url_to('documents-types-show', esc($type->hash_id)) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('DocumentType.view') ?>
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item"
                                               href="#"
                                               hx-get="<?= url_to('documents-types-edit', esc($type->hash_id)) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger"
                                               href="#"
                                               hx-get="<?= url_to('documents-types-delete', esc($type->hash_id)) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('DocumentType.delete') ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</x-admin-box>
<x-admin-box>
    <form action="<?= site_url(ADMIN_AREA . '/settings/documents') ?>" method="post">
        <?= csrf_field() ?>

        <fieldset class="first">
            <legend><?= lang('DocumentType.proformaDocumentTypes') ?></legend>

            <div class="row">
                <div class="col-12 col-sm-4">
                    <p class="mb-2"><?= lang('DocumentType.proformaHelp') ?></p>

                    <?php
                    $selectedTypes = is_array($isUsedOnProforma ?? null)
                        ? $isUsedOnProforma
                        : (($isUsedOnProforma ?? null) !== null ? [$isUsedOnProforma] : []);
                    ?>

                    <?php if (isset($documentTypes) && is_array($documentTypes)): ?>
                        <?php foreach ($documentTypes as $type): ?>
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="is_used_on_proforma[]"
                                    id="doc_type_<?= esc($type->hash_id) ?>"
                                    value="<?= esc($type->hash_id) ?>"
                                    <?= in_array($type->hash_id, $selectedTypes ?? [], true) ? 'checked' : '' ?>
                                >
                                <label class="form-check-label" for="doc_type_<?= esc($type->hash_id) ?>">
                                    <?= esc($type->name) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="col px-5 pt-2">
                    <p class="text-muted small">
                        <?= lang('DocumentType.proformaHint') ?>
                    </p>
                </div>
            </div>
        </fieldset>

        <x-button-container>
            <x-button><?= lang('DocumentType.saveSettings') ?></x-button>
        </x-button-container>
    </form>
</x-admin-box>



<div id="modals-container"></div>

<?php $this->endSection() ?>