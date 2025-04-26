<button type="<?= $type ?? 'submit' ?>" class="btn btn-<?= $color ?? 'primary' ?> btn-lg text-decoration-none px-4 rounded-pill">
    <?= $slot ?? '' ?>
</button>