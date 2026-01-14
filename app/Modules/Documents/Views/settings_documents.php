<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
    <h2>Documents Settings</h2>
</x-page-head>
<x-admin-box>
            <legend>Document Types</legend>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div>
            <button
                class="btn btn-outline-primary rounded-pill d-flex align-items-center px-3 gap-2"
                hx-get="<?= site_url(ADMIN_AREA . '/settings/documents/documentTypesAdd') ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                <span>Add Document Type</span>
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle">
            <thead>
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3 text-end">Actions</th>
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
                            <td class="text-end px-4 py-2">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="docTypeActions<?= $index ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="docTypeActions<?= $index ?>">
                                        <li>
                                            <a class="dropdown-item"
                                               href="#"
                                               hx-get="<?= site_url(ADMIN_AREA . '/settings/documents/documentTypeShow/' . esc($type->hash_id)) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fas fa-eye me-2"></i>
                                                Show
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                               href="#"
                                               hx-get="<?= site_url(ADMIN_AREA . '/settings/documents/documentTypesEdit/' . esc($type->hash_id)) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fas fa-pencil-alt me-2"></i>
                                                Edit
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
            <legend>Proforma Document Types</legend>

            <div class="row">
                <div class="col-12 col-sm-4">
                    <p class="mb-2">Select one or more document types to be available/visible on Proforma.</p>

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
                        All selected document types will be treated as available on Proformas.
                    </p>
                </div>
            </div>
        </fieldset>

        <x-button-container>
            <x-button>Save Settings</x-button>
        </x-button-container>
    </form>
</x-admin-box>



<div id="modals-container"></div>

<?php $this->endSection() ?>
