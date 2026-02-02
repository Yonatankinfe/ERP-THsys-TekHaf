<?php

/** @var object $document */
/** @var string $context */

$context  = $context ?? 'card';
$isPinned = ! empty($document->is_pinned);

$groupClasses = 'document-card-actions btn-group';
$buttonSize   = 'btn-sm ';

if ($context === 'row') {
    $groupClasses = 'btn-group btn-group-sm document-card-actions';
    $buttonSize   = '';
}

$hyperscript = '';
if ($context === 'card') {
    $hyperscript = "on htmx:afterSwap if me.querySelector('i.fas.fa-star') then put me.closest('.col-12') at the start of me.closest('.row') end";
} elseif ($context === 'row') {
    $hyperscript = "on htmx:afterSwap if me.querySelector('i.fas.fa-star') then put me.closest('tr') at the start of me.closest('tbody') end";
}
?>
<div class="<?= esc($groupClasses) ?>">
    <form
        method="post"
        action="<?= url_to('documents-toggle-pin', esc($document->hash_id)) ?>?context=<?= esc($context) ?>"
        hx-post="<?= url_to('documents-toggle-pin', esc($document->hash_id)) ?>?context=<?= esc($context) ?>"
        hx-target="closest .document-card-actions"
        hx-swap="outerHTML"
        <?= $hyperscript !== '' ? '_="' . esc($hyperscript) . '"' : '' ?>
        class="d-inline"
    >
        <?= csrf_field() ?>
        <button
            type="submit"
            class="btn <?= esc($buttonSize) ?><?= $isPinned ? 'btn-outline-warning' : 'btn-outline-secondary' ?>"
            title="<?= $isPinned ? 'Unpin document' : 'Pin document' ?>"
        >
            <i class="<?= $isPinned ? 'fas fa-star text-warning' : 'far fa-star' ?>"></i>
        </button>
    </form>
    <button
        type="button"
        class="btn <?= esc($buttonSize) ?>btn-outline-secondary"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        title="<?= lang('DocumentType.actions') ?>"
    >
        <i class="fas fa-ellipsis-v"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        <?php if (! empty($document->url)) : ?>
            <li>
                <a
                    class="dropdown-item "
                    href="<?= esc($document->url) ?>"
                    target="_blank"
                >
                    <?= lang('DocumentType.view') ?>
                </a>
            </li>
                        <li><hr class="dropdown-divider"></li>

            <li>
                <a
                    class="dropdown-item"
                    href="<?= esc($document->url) ?>"
                    download
                >
                    <?= lang('DocumentType.download') ?>
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
        <?php else : ?>
            <li>
                <span class="dropdown-item disabled"><?= lang('DocumentType.view') ?></span>
            </li>
            <li>
                <span class="dropdown-item disabled"><?= lang('DocumentType.download') ?></span>
            </li>
            <li><hr class="dropdown-divider"></li>
        <?php endif ?>

      

        <li>
            <a
                class="dropdown-item"
                href="#"
                hx-get="<?= url_to('documents-edit-modal', esc($document->hash_id)) ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
            >
                <?= lang('DocumentType.edit') ?>
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a
                class="dropdown-item text-danger"
                href="#"
                hx-get="<?= url_to('documents-delete-modal', esc($document->hash_id)) ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
            >
                <?= lang('DocumentType.delete') ?>
            </a>
        </li>
          <?php if (isset($document->status) && $document->status === 'pending') : ?>
                    <li><hr class="dropdown-divider"></li>

            <li>
                <a
                    class="dropdown-item text-success"
                    href="#"
                    hx-get="<?= url_to('documents-approve-modal', esc($document->hash_id)) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                >
                    <?= lang('DocumentType.approve') ?>
                </a>
            </li>
        <?php endif ?>
    </ul>
</div>
