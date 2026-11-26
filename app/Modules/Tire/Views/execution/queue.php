<?php
$this->extend('master');
$this->section('styles'); ?>
<style>
.te-page{--te-ink:#17334c;--te-muted:#6c8194;--te-line:#e1e9ef;color:var(--te-ink)}.te-hero{padding:1.35rem 1.5rem;border:1px solid #dce7ef;border-radius:16px;background:linear-gradient(120deg,#fff 25%,#eef7f4);margin-bottom:1rem}.te-kicker{font-size:.72rem;font-weight:800;letter-spacing:.1em;color:#56718a;text-transform:uppercase}.te-title{margin:.15rem 0;font-size:1.45rem;font-weight:750}.te-sub{margin:0;color:var(--te-muted)}.te-filter{display:flex;gap:.65rem;align-items:center;flex-wrap:wrap;padding:1rem;border:1px solid var(--te-line);border-radius:14px;background:#fff;margin-bottom:1rem}.te-filter input{min-width:250px;flex:1}.te-card{border:1px solid var(--te-line);border-radius:14px;background:#fff;overflow:hidden}.te-table{margin:0}.te-table thead th{background:#f6f9fb;color:#587086;font-size:.72rem;letter-spacing:.05em;text-transform:uppercase;white-space:nowrap}.te-table td{vertical-align:middle;padding:.9rem .8rem}.te-main{font-weight:700}.te-muted{font-size:.82rem;color:var(--te-muted)}.te-empty{padding:3rem 1rem;text-align:center;color:var(--te-muted)}@media(max-width:800px){.te-table{min-width:820px}}
</style>
<?php $this->endSection(); $this->section('content'); ?>
<main class="container-fluid te-page py-3">
    <header class="te-hero"><div class="te-kicker">Tire operations · workshop</div><h1 class="te-title">Approved tire changes</h1><p class="te-sub">Execute authorized changes, record the removed tire’s destination, and complete the linked work order.</p></header>
    <form class="te-filter" method="get" action="<?= esc(site_url(ADMIN_AREA . '/tires/executions')) ?>">
        <input class="form-control" type="search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Search request, vehicle, tire or position">
        <button class="btn btn-primary" type="submit"><i class="fas fa-search me-1" aria-hidden="true"></i>Search</button>
        <a class="btn btn-outline-secondary" href="<?= esc(site_url(ADMIN_AREA . '/tires/executions')) ?>">Clear</a>
    </form>
    <section class="te-card" aria-label="Approved tire changes">
        <?php if ($requests === []): ?>
            <div class="te-empty"><i class="fas fa-screwdriver-wrench fa-2x mb-3 d-block text-success" aria-hidden="true"></i><strong>No approved tire changes are waiting.</strong><div class="mt-1">Final approvals ready for workshop execution will appear here.</div></div>
        <?php else: ?>
            <div class="table-responsive"><table class="table te-table"><thead><tr><th>Request</th><th>Vehicle &amp; position</th><th>Authorized source</th><th>Work order</th><th>Approved</th><th></th></tr></thead><tbody>
            <?php foreach ($requests as $row): $url = site_url(ADMIN_AREA . '/tires/executions/' . rawurlencode((string) $row->hash_id)); ?>
                <tr><td><a class="te-main text-decoration-none" href="<?= esc($url) ?>"><?= esc($row->request_number) ?></a><div class="te-muted"><?= esc($row->priority ?? 'Normal') ?> priority</div></td>
                    <td><span class="te-main"><?= esc($row->plate_number ?? 'Vehicle unavailable') ?></span><div class="te-muted"><?= esc($row->position_code ?? 'Position not recorded') ?> · <?= esc($row->serial_no ?? 'Empty position') ?></div></td>
                    <td><span class="badge text-bg-primary"><?= esc($row->authorized_source ?? 'Source missing') ?></span></td>
                    <td><span class="te-main">#<?= esc((string) ($row->work_order_id ?? '—')) ?></span><div class="te-muted"><?= esc($row->work_order_status ?? 'Linked work order') ?></div></td>
                    <td><span class="te-main"><?= esc($row->approved_at ?? '—') ?></span><div class="te-muted">Ready to execute</div></td>
                    <td><a class="btn btn-sm btn-primary" href="<?= esc($url) ?>">Open execution</a></td></tr>
            <?php endforeach ?>
            </tbody></table></div>
        <?php endif ?>
    </section>
</main>
<?php $this->endSection(); ?>
