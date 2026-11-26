<?php
$this->extend('master');
$this->section('styles'); ?>
<style>
.tfw-page{--tfw-ink:#18324b;--tfw-muted:#6b7f92;--tfw-line:#e3eaf0;--tfw-soft:#f4f8fb;color:var(--tfw-ink)}
.tfw-hero{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1.35rem 1.5rem;border:1px solid #dce7ef;border-radius:16px;background:linear-gradient(120deg,#fff 30%,#eef6fb);margin-bottom:1rem}
.tfw-kicker{font-size:.72rem;font-weight:800;letter-spacing:.1em;color:#56718a;text-transform:uppercase}.tfw-title{margin:.15rem 0;font-size:1.45rem;font-weight:750}.tfw-sub{margin:0;color:var(--tfw-muted)}
.tfw-count{min-width:3rem;height:3rem;border-radius:14px;background:#e6f1f8;color:#1a638b;display:grid;place-items:center;font-weight:800;font-size:1.1rem}
.tfw-filter{display:flex;gap:.65rem;align-items:center;flex-wrap:wrap;padding:1rem;border:1px solid var(--tfw-line);border-radius:14px;background:#fff;margin-bottom:1rem}.tfw-filter input[type=search]{min-width:250px;flex:1}
.tfw-card{border:1px solid var(--tfw-line);border-radius:14px;background:#fff;overflow:hidden}.tfw-table{margin:0}.tfw-table thead th{background:#f6f9fb;color:#587086;font-size:.72rem;letter-spacing:.05em;text-transform:uppercase;border-bottom:1px solid var(--tfw-line);white-space:nowrap}.tfw-table td{vertical-align:middle;padding:.9rem .8rem}.tfw-primary{font-weight:700;color:#18324b}.tfw-secondary{font-size:.82rem;color:var(--tfw-muted)}.tfw-safety{display:inline-flex;align-items:center;gap:.35rem;padding:.28rem .55rem;border-radius:99px;font-size:.74rem;font-weight:750;background:#fff1f0;color:#a3322a}.tfw-clear{background:#eef7f2;color:#237249}.tfw-empty{padding:3rem 1rem;text-align:center;color:var(--tfw-muted)}
@media(max-width:800px){.tfw-hero{align-items:flex-start}.tfw-table{min-width:850px}}
</style>
<?php $this->endSection(); $this->section('content'); ?>
<main class="container-fluid tfw-page py-3">
    <header class="tfw-hero">
        <div><div class="tfw-kicker">Tire operations · final review</div><h1 class="tfw-title">Final tire approvals</h1><p class="tfw-sub">Review the Garage Head’s visit confirmation and inspection history before approving a source or rejecting the request.</p></div>
        <div class="tfw-count" aria-label="Requests waiting for final review"><?= count($requests) ?></div>
    </header>

    <form class="tfw-filter" method="get" action="<?= esc(site_url(ADMIN_AREA . '/tires/final-approvals')) ?>">
        <input class="form-control" type="search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Search request, vehicle, tire or position">
        <select class="form-select" name="status" aria-label="Approval history status"><option value="PENDING_FINAL_APPROVAL" <?= ($filters['status'] ?? 'PENDING_FINAL_APPROVAL') === 'PENDING_FINAL_APPROVAL' ? 'selected' : '' ?>>Awaiting decision</option><option value="AWAITING_PROCUREMENT" <?= ($filters['status'] ?? '') === 'AWAITING_PROCUREMENT' ? 'selected' : '' ?>>Awaiting procurement</option><option value="APPROVED" <?= ($filters['status'] ?? '') === 'APPROVED' ? 'selected' : '' ?>>Approved</option><option value="REJECTED" <?= ($filters['status'] ?? '') === 'REJECTED' ? 'selected' : '' ?>>Rejected</option><option value="ALL" <?= ($filters['status'] ?? '') === 'ALL' ? 'selected' : '' ?>>All final decisions</option></select>
        <label class="form-check d-inline-flex align-items-center gap-2 mb-0"><input class="form-check-input mt-0" type="checkbox" name="safety_fail" value="1" <?= ($filters['safety_fail'] ?? '') === '1' ? 'checked' : '' ?>><span>Safety failures first</span></label>
        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-1" aria-hidden="true"></i>Filter</button>
        <a class="btn btn-outline-secondary" href="<?= esc(site_url(ADMIN_AREA . '/tires/final-approvals')) ?>">Clear</a>
    </form>

    <section class="tfw-card" aria-label="Final tire approval history">
        <?php if ($requests === []): ?>
            <div class="tfw-empty"><i class="fas fa-circle-check fa-2x mb-3 d-block text-success" aria-hidden="true"></i><strong>The final approval queue is clear.</strong><div class="mt-1">Requests forwarded by the Garage Head will appear here.</div></div>
        <?php else: ?>
            <div class="table-responsive"><table class="table tfw-table">
                <thead><tr><th>Request</th><th>Vehicle &amp; position</th><th>Tire &amp; finding</th><th>Priority</th><th>Forwarded</th><th>Review state</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($requests as $row): ?>
                    <?php $status = strtoupper((string) $row->status); $url = site_url(ADMIN_AREA . '/tires/final-approvals/' . rawurlencode((string) $row->hash_id)); ?>
                    <tr>
                        <td><a class="tfw-primary text-decoration-none" href="<?= esc($url) ?>"><?= esc($row->request_number) ?></a><div class="tfw-secondary"><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) $row->request_type)))) ?> · <?= esc($row->request_date ?? '—') ?></div></td>
                        <td><span class="tfw-primary"><?= esc($row->plate_number ?? 'Vehicle unavailable') ?></span><div class="tfw-secondary"><?= esc($row->position_code ?? 'Position not recorded') ?><?= ! empty($row->target_vehicle_id) && (int) $row->target_vehicle_id !== (int) $row->vehicle_id ? ' · trailer rotation' : '' ?></div></td>
                        <td><span class="tfw-primary"><?= esc($row->serial_no ?? 'No tire currently fitted') ?></span><div class="tfw-secondary"><?= esc(str_replace('_', ' ', (string) ($row->system_recommendation ?? 'Finding pending'))) ?></div></td>
                        <td><?php if ((int) ($row->safety_fail ?? 0) === 1): ?><span class="tfw-safety"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i>Safety fail</span><?php else: ?><span class="tfw-clear">Review</span><?php endif ?></td>
                        <td><span class="tfw-primary"><?= esc($row->forwarded_at ?? $row->verified_at ?? 'Legacy request') ?></span><div class="tfw-secondary">By <?= esc($row->forwarded_by_name ?? 'Garage Head') ?></div></td>
                        <td><span class="badge text-bg-warning"><?= esc(str_replace('_', ' ', $status)) ?></span><div class="tfw-secondary mt-1">Physical visit <?= ! empty($row->garage_visit_confirmed) ? 'confirmed' : 'not recorded' ?></div></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="<?= esc($url) ?>">Review <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table></div>
        <?php endif ?>
    </section>
</main>
<?php $this->endSection(); ?>
