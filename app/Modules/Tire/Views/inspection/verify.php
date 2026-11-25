<?php $this->extend('master'); ?>
<?php $this->section('main') ?>
<div class="container-fluid py-3">
    <a class="small text-decoration-none" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections')) ?>">← Inspection queue</a>
    <h1 class="h3 mt-2">Supervisor verification</h1>
    <p class="text-muted">Review the submitted measurements and evidence. Measurements are read-only at this stage.</p>
    <?= view('App\\Modules\\Tire\\Views\\inspection\\_evidence', ['inspection' => $inspection]) ?>
    <div class="d-flex flex-wrap gap-2">
        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id) . '/verify')) ?>" class="d-flex gap-2 align-items-start">
            <?= csrf_field() ?><input class="form-control" name="verification_note" placeholder="Optional verification note" maxlength="1000">
            <button class="btn btn-success">Verify Finding</button>
        </form>
        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id) . '/return')) ?>" class="d-flex gap-2 align-items-start">
            <?= csrf_field() ?><input class="form-control" name="verification_note" placeholder="Required rework note" required minlength="3" maxlength="1000">
            <button class="btn btn-outline-warning">Return for Rework</button>
        </form>
    </div>
</div>
<?php $this->endSection() ?>
