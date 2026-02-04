<div class="text-center py-5">
    <h4 class="text-muted"><?= lang('Jobs.noResults') ?></h4>
    <button class="btn btn-outline-primary mt-3 rounded-pill"
            hx-get="<?= url_to('jobs') ?>"
            hx-target="#jobs-container"
            hx-swap="innerHTML">
        <?= lang('Jobs.clear') ?>
    </button>
</div>