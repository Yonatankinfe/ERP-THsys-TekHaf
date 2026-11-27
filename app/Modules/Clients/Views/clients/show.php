<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?php
use Bonfire\Users\Models\UserModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
$userModel = new UserModel();
$financialDocumentModel = new FinancialDocumentModel();

/* Translator with graceful fallback — never renders a raw language key. */
$t = static function (string $key, string $default): string {
    $line = lang('Clients.' . $key);
    return $line !== 'Clients.' . $key ? $line : $default;
};

/* ---- Identity -------------------------------------------------- */
$backLink      = site_url(ADMIN_AREA . '/customers');
$clientId      = (int) ($client->id ?? 0);
$clientName    = (string) ($client->title ?? '');
$customerStatus = strtolower((string) ($client->customer_status ?? ''));
$isActive      = $customerStatus === 'customer';
$canEdit       = auth()->user()->can('clients.edit');
$canQuote      = auth()->user()->can('quotes.edit');

/* ---- Figures --------------------------------------------------- */
$proformasTotal = (float) ($proformasTotalAmountToDate ?? 0);
$salesTotal     = (float) ($salesTotalAmountToDate ?? 0);
$proformas      = is_array($quotes) ? $quotes : [];
$salesDocs      = is_array($sales) ? $sales : [];
$interests      = is_array($interests) ? $interests : [];
$statuses       = is_array($statuses) ? $statuses : [];

$openProformas  = (int) count(array_filter($proformas, static fn ($q) => strtolower((string) ($q->approval_status ?? '')) !== 'converted'));
$interestCount  = (int) count($interests);
$statusCount    = (int) count($statuses);
$salesCount     = (int) count($salesDocs);

/* ---- Location / map -------------------------------------------- */
$mapParts = [
    trim((string) ($client->place ?? '')),
    trim((string) ($client->city ?? '')),
];
if (($client->region_id ?? 0) > 0 && ! empty($regionTitle)) {
    $mapParts[] = trim((string) standardize_name($regionTitle));
}
$mapQuery    = implode(', ', array_values(array_unique(array_filter($mapParts, static fn ($p) => $p !== ''))));
$hasLocation = $mapQuery !== '';
$mapEmbedSrc = 'https://www.google.com/maps?q=' . urlencode($mapQuery) . '&z=14&output=embed';
$mapLinkHref = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);

/* ---- Quick actions --------------------------------------------- */
$primaryPhone = trim((string) ($client->phone ?? '')) !== ''
    ? trim((string) $client->phone)
    : trim((string) ($client->phone_secondary ?? ''));
$webUrl = '';
if (! empty($client->web)) {
    $webUrl = str_starts_with(strtolower((string) $client->web), 'http')
        ? (string) $client->web
        : 'https://' . $client->web;
}
$hasQuickActions = $primaryPhone !== '' || ! empty($client->primary_email) || $webUrl !== '';

/* ---- Audit footer ---------------------------------------------- */
$addedBy = '';
if (($client->user_id ?? 0) > 0 && ! empty($agent)) {
    $addedBy = standardize_name(trim($agent->first_name ?? '') . ' ' . (string) ($agent->last_name ?? ''));
}

/* ---- Chip helpers ---------------------------------------------- */
$chipForCustomerStatus = static function (string $status): array {
    return match (strtolower($status)) {
        'customer' => ['erp-chip--success', 'Active'],
        'lead'     => ['erp-chip--warning', 'Lead'],
        default    => ['erp-chip--muted', ucfirst($status)],
    };
};
$chipForStatus = static function (string $status): string {
    return match (strtolower($status)) {
        'completed'  => 'erp-chip--success',
        'in_progress'=> 'erp-chip--primary',
        'pending'    => 'erp-chip--primary',
        'on_hold'    => 'erp-chip--warning',
        'failed'     => 'erp-chip--danger',
        default      => 'erp-chip--muted',
    };
};
$chipForPriority = static function (string $priority): string {
    return match (strtolower($priority)) {
        'high'   => 'erp-chip--warning',
        'medium' => 'erp-chip--primary',
        'low'    => 'erp-chip--muted',
        default  => 'erp-chip--muted',
    };
};
$chipForInterest = static function (string $level): string {
    return match (strtolower($level)) {
        'high interest'   => 'erp-chip--warning',
        'medium interest' => 'erp-chip--primary',
        'low interest'    => 'erp-chip--muted',
        'no interest'     => 'erp-chip--muted',
        default           => 'erp-chip--muted',
    };
};
[$statusChipClass, $statusChipLabel] = $chipForCustomerStatus($customerStatus);

/* ---- Follow-up date highlight ---------------------------------- */
$chipForFollowUp = static function (string $date): string {
    $today  = date('Y-m-d');
    $soon   = date('Y-m-d', strtotime('+7 days'));
    $cls    = $date < $today ? 'erp-chip--danger'
            : ($date <= $soon ? 'erp-chip--warning' : 'erp-chip--success');
    $label  = $date < $today ? 'Overdue'
            : ($date <= $soon ? 'Due soon' : 'Upcoming');
    return '<span class="erp-chip ' . esc($cls) . '">' . esc($label) . '</span>';
};

$nextFollowUp = null;
foreach ($statuses as $s) {
    $d = $s->next_follow_up_date ?? null;
    if ($d && ($nextFollowUp === null || $d > $nextFollowUp)) {
        $nextFollowUp = $d;
    }
}
$followUpChip = $nextFollowUp ? $chipForFollowUp($nextFollowUp) : '';

/* ---- Last activity --------------------------------------------- */
$lastActivity = null;
foreach (array_merge($statuses, $interests) as $r) {
    $d = $r->created_at ?? ($r['created_at'] ?? null);
    if ($d && ($lastActivity === null || $d > $lastActivity)) {
        $lastActivity = $d;
    }
}
?>

<!-- ============================ Page header ============================ -->
<div class="erp-page-head mt-3">
    <div class="erp-page-head__main">
        <nav class="erp-breadcrumb" aria-label="Breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= esc($backLink) ?>"><?= lang('Clients.clientTitle') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= standardize_name(esc($clientName)) ?></li>
            </ol>
        </nav>

        <h1 class="erp-page-head__title d-flex align-items-center flex-wrap gap-2 mb-1">
            <?= standardize_name(esc($clientName)) ?>
            <span class="erp-chip <?= esc($statusChipClass) ?>"><?= esc($statusChipLabel) ?></span>
        </h1>

        <p class="erp-page-head__sub">
            <span><?= $t('labelMobilePhone', 'Mobile phone') ?> <span class="separator"></span></span>
            <span class="erp-page-head__code"><?= esc($client->phone ?? '—') ?></span>
        <?php if ($client->tin !== ''): ?>
            <span aria-hidden="true"><span class="separator"></span></span>
            <span><?= $t('labelClientTIN', 'TIN') ?> <span class="separator"></span></span>
            <span class="erp-page-head__code"><?= esc($client->tin ?? '—') ?></span>
        <?php endif ?>
        </p>

    </div>

    <div class="erp-page-head__actions">
        <a href="<?= esc($backLink) ?>" class="erp-btn erp-btn--ghost">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>Back
        </a>

        <?php if ($canEdit): ?>

        <div class="dropdown">
          <button class="erp-btn erp-btn--ghost dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-plus me-1" aria-hidden="true"></i><?= lang('StatusTracker.newStatus') ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item"
                        href="#"
                        hx-get="<?= url_to('customer-new-status-followup', $client->hash_id); ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-clock me-2" aria-hidden="true"></i><?= lang('StatusTracker.newStatus') ?>
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item"
                        href="#"
                        hx-get="<?= url_to('customer-new-interest', $client->hash_id); ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-comments me-2" aria-hidden="true"></i><?= lang('Clients.newClientInterest') ?>
                    </a>
                </li>            
            
          </ul>
        </div>



        <a class="erp-btn erp-btn--ghost" href="<?= url_to('customer-edit', $client->hash_id) ?>">
            <i class="fas fa-pencil me-1" aria-hidden="true"></i><?= lang('Clients.edit') ?>
        </a>
        <?php endif ?>
    </div>
</div>

<!-- ============================ KPI strip ============================ -->
<?php
$showKpis = $proformasTotal > 0 || $salesTotal > 0 || $openProformas > 0
    || $interestCount > 0 || $nextFollowUp !== null || $lastActivity !== null;
?>
<?php if ($showKpis): ?>
<div class="erp-kpis">
    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Clients.labelProformas') ?> total</span>
        <span class="erp-kpi__value<?= $proformasTotal === 0 ? ' erp-kpi__value--zero' : '' ?>">ETB <?= short_number($proformasTotal) ?></span>
        <span class="erp-kpi__meta">amount to date</span>
    </div>
    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Clients.labelSales') ?> total</span>
        <span class="erp-kpi__value<?= $salesTotal === 0 ? ' erp-kpi__value--zero' : '' ?>">ETB <?= short_number($salesTotal) ?></span>
        <span class="erp-kpi__meta">amount to date</span>
    </div>
    <?php if ($openProformas > 0): ?>
    <div class="erp-kpi d-none">
        <span class="erp-kpi__label">Open proformas</span>
        <span class="erp-kpi__value"><?= $openProformas ?></span>
        <span class="erp-kpi__meta">not yet converted</span>
    </div>
    <?php endif ?>
    <?php if ($interestCount > 0): ?>
    <div class="erp-kpi d-none">
        <span class="erp-kpi__label"><?= lang('Clients.labelInterest') ?></span>
        <span class="erp-kpi__value"><?= $interestCount ?></span>
        <span class="erp-kpi__meta">recorded</span>
    </div>
    <?php endif ?>
    <?php if ($nextFollowUp !== null): ?>
    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Clients.labelClientNextFollowUpDate') ?></span>
        <span class="erp-kpi__value"><?= esc(date('d M Y', strtotime($nextFollowUp))) ?></span>
        <span class="erp-kpi__meta"><?= $followUpChip ?></span>
    </div>
    <?php endif ?>
    <?php if ($lastActivity !== null): ?>
    <div class="erp-kpi">
        <span class="erp-kpi__label">Last activity</span>
        <span class="erp-kpi__value"><?= esc(date('H:i - d M Y', strtotime($lastActivity))) ?></span>
        <span class="erp-kpi__meta">most recent</span>
    </div>
    <?php endif ?>
</div>
<?php endif ?>

<!-- ================= Details (left) + Location & quick actions (right) ================= -->
<div class="row g-4">

    <!-- ---------------- Left column: customer record ---------------- -->
    <div class="col-lg-8">
        <div class="erp-card">
            <div class="card-body-custom">

                <!-- Contact -->
                <h2 class="pr-group-title"><i class="fas fa-user" aria-hidden="true"></i><?= $t('labelContact', 'Contact') ?></h2>
                <dl class="erp-defgrid">
                    <?php if (! empty($client->contact_person)): ?>
                    <div class="erp-defgrid__item">
                        <dt class="erp-defgrid__label"><?= lang('Clients.labelClientContactPerson') ?></dt>
                        <dd class="erp-defgrid__value"><?= esc(standardize_name($client->contact_person)) ?></dd>
                    </div>
                    <?php endif ?>
                    <?php if (! empty($client->position)): ?>
                    <div class="erp-defgrid__item">
                        <dt class="erp-defgrid__label"><?= lang('Clients.labelClientPosition') ?></dt>
                        <dd class="erp-defgrid__value"><?= esc(standardize_name($client->position)) ?></dd>
                    </div>
                    <?php endif ?>
                    <?php if (! empty($client->phone)): ?>
                    <div class="erp-defgrid__item">
                        <dt class="erp-defgrid__label"><?= lang('Clients.labelClientCellPhone') ?></dt>
                        <dd class="erp-defgrid__value">
                           <i class="fas fa-phone me-2 text-muted" aria-hidden="true"></i><?= esc($client->phone) ?>
                        </dd>
                    </div>
                    <?php endif ?>
                    <?php if (! empty($client->phone2)): ?>
                    <div class="erp-defgrid__item">
                        <dt class="erp-defgrid__label"><?= lang('Clients.labelClientCellPhone2') ?></dt>
                        <dd class="erp-defgrid__value">
                           <i class="fas fa-phone me-2 text-muted" aria-hidden="true"></i><?= esc($client->phone2) ?>
                        </dd>
                    </div>
                    <?php endif ?>
                    <?php if (! empty($client->primary_email)): ?>
                    <div class="erp-defgrid__item">
                        <dt class="erp-defgrid__label"><?= lang('Clients.labelClientPrimaryEmail') ?></dt>
                        <dd class="erp-defgrid__value">
                            <a href="mailto:<?= esc($client->primary_email) ?>"><i class="fas fa-envelope me-2 text-muted" aria-hidden="true"></i><?= esc($client->primary_email) ?></a>
                        </dd>
                    </div>
                    <?php endif ?>
                </dl>

                <!-- Location -->
                <div class="mt-4">
                    <h2 class="pr-group-title"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><?= lang('Clients.labelClientPlace') ?></h2>
                    <dl class="erp-defgrid">
                        <?php if (! empty($client->place)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientPlace') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc(standardize_name($client->place)) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->city)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientCity') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc(standardize_name($client->city)) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->zone)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientZone') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc(standardize_name($client->zone)) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->wereda)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientWereda') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc(standardize_name($client->wereda)) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->kebele)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientKebele') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc(standardize_name($client->kebele)) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->address)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientAddress') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc($client->address) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (($client->region_id ?? 0) > 0 && ! empty($regionTitle)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientRegion') ?></dt>
                            <dd class="erp-defgrid__value"><?= standardize_name(esc($regionTitle)) ?></dd>
                        </div>
                        <?php endif ?>
                    </dl>
                </div>

                <!-- Commercial -->
                <div class="mt-4">
                    <h2 class="pr-group-title"><i class="fas fa-briefcase" aria-hidden="true"></i><?= lang('Clients.labelClientDetails') ?></h2>
                    <dl class="erp-defgrid">
                        <?php if (! empty($client->tin)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientTIN') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc($client->tin) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->vat)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientVAT') ?></dt>
                            <dd class="erp-defgrid__value"><?= esc($client->vat) ?></dd>
                        </div>
                        <?php endif ?>
                        <?php if (! empty($client->web)): ?>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label"><?= lang('Clients.labelClientWeb') ?></dt>
                            <dd class="erp-defgrid__value">
                                <a href="<?= esc($webUrl) ?>" target="_blank" rel="noopener"><i class="fas fa-globe me-1 text-muted" aria-hidden="true"></i><?= esc($client->web) ?></a>
                            </dd>
                        </div>
                        <?php endif ?>
                    </dl>
                </div>

                <!-- Notes callout -->
                <?php if (! empty($client->notes)): ?>
                <div class="mt-4">
                    <h2 class="pr-group-title"><i class="fas fa-sticky-note" aria-hidden="true"></i><?= $t('labelNotes', 'Notes') ?></h2>
                    <p class="mb-0 text-muted" style="white-space: pre-line;"><?= esc($client->notes) ?></p>
                </div>
                <?php endif ?>

                <!-- Audit footer -->
                <div class="border-top pt-3 mt-4">
                    <h2 class="pr-group-title"><i class="fas fa-history" aria-hidden="true"></i><?= lang('Clients.labelHistory') ?></h2>
                    <div class="d-flex flex-wrap gap-4 small text-muted">
                        <?php if ($addedBy !== ''): ?>
                        <span>
                            <?= lang('Clients.labelAddedBy') ?> <span class="separator"></span>
                            <span><?= esc($addedBy) ?></span>
                        </span>
                        <?php endif ?>
                        <?php if (! empty($client->created_at)): ?>
                        <span>
                            <?= lang('Clients.labelAddedToClients') ?> <span class="separator"></span>
                            <span><?= esc(date('H:i - d-M-y', strtotime((string) $client->created_at))) ?></span>
                            <span>(<?= esc($client->created_at !== null ? $client->created_at->humanize() : '') ?>)</span>
                        </span>
                        <?php endif ?>
                        <?php if (! empty($client->updated_at)): ?>
                        <span>
                            <?= lang('Clients.labelLastEdited') ?> <span class="separator"></span>
                            <span><?= esc(date('H:i - d-M-y', strtotime((string) $client->updated_at))) ?></span>
                            <span>(<?= esc($client->updated_at !== null ? $client->updated_at->humanize() : '') ?>)</span>
                        </span>
                        <?php endif ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- /col-lg-8 -->

    <!-- ---------------- Right column: map + quick actions ---------------- -->
    <div class="col-lg-4">
        <div class="erp-card">
            <div class="card-header-custom border-bottom-0">
                <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2 text-primary" aria-hidden="true"></i>Location</h6>
            </div>

            <?php if ($hasLocation): ?>
            <div class="ratio ratio-16x9" style="max-height: 240px; overflow: hidden;">
                <iframe
                    src="<?= esc($mapEmbedSrc) ?>"
                    title="<?= esc('Google Map — approximate location of ' . $clientName) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                    style="border: 0;"></iframe>
            </div>
            <div class="p-3 border-top d-flex align-items-center justify-content-between gap-2">
                <span class="small text-muted text-truncate" title="<?= esc($mapQuery) ?>">
                    <i class="fas fa-location-arrow me-1" aria-hidden="true"></i><?= esc($mapQuery) ?>
                </span>
                <a href="<?= esc($mapLinkHref) ?>" target="_blank" rel="noopener" class="small text-nowrap">
                        <i class="fas fa-external-link-alt me-1" aria-hidden="true"></i>Open in Maps
                </a>
            </div>
            <?php else: ?>
            <div class="erp-empty">
                <i class="fas fa-map-marker-alt fa-2x mb-3 d-block" aria-hidden="true"></i>
                <h6 class="mb-1">No location on file</h6>
                <p class="mb-0">
                    Add a place or city for this customer to see it on a map.
                    <?php if ($canEdit): ?>
                    <a href="<?= url_to('customer-edit', $client->hash_id) ?>"><?= lang('Clients.edit') ?> &rarr;</a>
                    <?php endif ?>
                </p>
            </div>
            <?php endif ?>
        </div>

        <?php if ($hasQuickActions): ?>
        <div class="erp-card">
            <div class="card-header-custom border-bottom-0">
                <h6 class="mb-0"><i class="fas fa-bolt me-2 text-primary" aria-hidden="true"></i>Quick Actions</h6>
            </div>
            <div class="card-body-custom d-grid gap-2">
                <?php if ($primaryPhone !== ''): ?>
                <a href="tel:<?= esc($primaryPhone) ?>" class="erp-btn erp-btn--ghost">
                    <i class="fas fa-phone" aria-hidden="true"></i>Call <?= esc($primaryPhone) ?>
                </a>
                <?php endif ?>
                <?php if (! empty($client->primary_email)): ?>
                <a href="mailto:<?= esc($client->primary_email) ?>" class="erp-btn erp-btn--ghost">
                    <i class="fas fa-envelope" aria-hidden="true"></i>Email
                </a>
                <?php endif ?>
                <?php if ($canQuote): ?>
                <a href="<?= url_to('quote-new') ?>" class="erp-btn erp-btn--ghost">
                    <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>New proforma
                </a>
                <?php endif ?>
                <?php if ($webUrl !== ''): ?>
                <a href="<?= esc($webUrl) ?>" target="_blank" rel="noopener" class="erp-btn erp-btn--ghost">
                    <i class="fas fa-globe" aria-hidden="true"></i>Visit website
                </a>
                <?php endif ?>
            </div>
        </div>
        <?php endif ?>

    </div><!-- /col-lg-4 -->

</div><!-- /row -->



<!-- ============================ Related records ============================ -->
<div class="erp-tabs-container">
    <div class="erp-tabs">
        <ul class="nav" id="customerTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-status" type="button" role="tab"
                        data-bs-toggle="tab" data-bs-target="#tabs-status"
                        aria-controls="tabs-status" aria-selected="true">
                    <i class="fas fa-history" aria-hidden="true"></i><?= lang('Clients.labelClientStatus') ?>
                    <span class="erp-chip erp-chip--muted ms-1"><?= $statusCount ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-interest" type="button" role="tab"
                        data-bs-toggle="tab" data-bs-target="#tabs-item-interest"
                        aria-controls="tabs-item-interest" aria-selected="false">
                    <i class="fas fa-comments" aria-hidden="true"></i><?= lang('Clients.labelInterest') ?>
                    <span class="erp-chip erp-chip--muted ms-1"><?= $interestCount ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-proforma" type="button" role="tab"
                        data-bs-toggle="tab" data-bs-target="#tabs-proforma"
                        aria-controls="tabs-proforma" aria-selected="false">
                    <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i><?= lang('Clients.labelProformas') ?>
                    <span class="erp-chip erp-chip--muted ms-1"><?= count($proformas) ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-sales" type="button" role="tab"
                        data-bs-toggle="tab" data-bs-target="#tabs-sales"
                        aria-controls="tabs-sales" aria-selected="false">
                    <i class="fas fa-shopping-bag" aria-hidden="true"></i><?= lang('Clients.labelSales') ?>
                    <span class="erp-chip erp-chip--muted ms-1"><?= $salesCount ?></span>
                </button>
            </li>
        </ul>
    </div>
</div>

<x-admin-box>
<div class="tab-content" id="customerTabContent">

    <!-- Status / follow-ups -->
    <div class="tab-pane fade show active" id="tabs-status" role="tabpanel" aria-labelledby="tab-status" tabindex="0">
        <div class="row">
            <div class="col-12">
                <div id="status-table-wrap" class="table-responsive">
                    <table data-order='[[ 6, "desc" ]]' id="followUpTable" class="table erp-table erp-table--compact" width="100%" style="width:100%;">
                        <thead>
                            <tr>
                                <th scope="col"><?= lang('Clients.labelDate') ?></th>
                                <th scope="col"><?= lang('Clients.labelFeedBackAndRemarks') ?></th>
                                <th scope="col"><?= lang('Clients.labelPriority') ?></th>
                                <th scope="col"><?= lang('Clients.labelStatus') ?></th>
                                <th scope="col"><?= lang('Clients.labelClientNextFollowUpDate') ?></th>
                                <th scope="col"><?= lang('Clients.labelAgent') ?></th>
                                <th scope="col"><?= lang('Clients.labelCreated') ?></th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div id="status-empty" class="erp-empty d-none mt-3">
                    <i class="fas fa-clock fa-2x mb-3 d-block" aria-hidden="true"></i>
                    <h6 class="mb-1">No follow-ups recorded yet</h6>
                    <p class="mb-2">Add the first follow-up from the header actions.</p>
                    <?php if ($canEdit): ?>
                    <a class="erp-btn erp-btn--primary"
                       hx-get="<?= url_to('customer-new-status-followup', $client->hash_id); ?>"
                       hx-target="#modals-container"
                       hx-trigger="click"
                       hx-swap="innerHTML"
                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-plus me-1" aria-hidden="true"></i><?= lang('StatusTracker.newStatus') ?>
                    </a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Interests -->
    <div class="tab-pane fade" id="tabs-item-interest" role="tabpanel" aria-labelledby="tab-interest" tabindex="0">
        <div class="row">
            <div class="col-12">
                <div id="interest-table-wrap" class="table-responsive">
                    <table data-order='[[ 7, "desc" ]]' id="itemsInterestTable" class="table erp-table erp-table--compact" width="100%" style="width:100%;">
                        <thead>
                            <tr>
                                <th scope="col"><?= lang('Clients.labelCode') ?></th>
                                <th scope="col"><?= lang('Clients.labelTitle') ?></th>
                                <th scope="col"><?= lang('Clients.labelQuantity') ?></th>
                                <th scope="col"><?= lang('Clients.labelInterestLevel') ?></th>
                                <th scope="col"><?= lang('Clients.labelAgent') ?></th>
                                <th scope="col"><?= lang('Clients.labelRemarks') ?></th>
                                <th scope="col"><?= lang('Clients.labelCreated') ?></th>
                                <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Clients.labelAction') ?></span></th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div id="interest-empty" class="erp-empty d-none mt-3">
                    <i class="fas fa-comments fa-2x mb-3 d-block" aria-hidden="true"></i>
                    <h6 class="mb-1">No interests recorded yet</h6>
                    <p class="mb-2">Add the first interest for this customer.</p>
                    <?php if ($canEdit): ?>
                    <a class="erp-btn erp-btn--primary"
                       hx-get="<?= url_to('customer-new-interest', $client->hash_id); ?>"
                       hx-target="#modals-container"
                       hx-trigger="click"
                       hx-swap="innerHTML"
                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-plus me-1" aria-hidden="true"></i><?= lang('Clients.newClientInterest') ?>
                    </a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Proformas -->
    <div class="tab-pane fade" id="tabs-proforma" role="tabpanel" aria-labelledby="tab-proforma" tabindex="0">
        <div class="row">
            <div class="col-12">
                <div id="proforma-table-wrap" class="table-responsive">
                    <table data-order='[[ 1, "desc" ]]' id="proformaTable" class="table erp-table erp-table--compact" width="100%" style="width:100%;">
                        <thead>
                            <tr>
                                <th scope="col"><?= lang('Clients.labelQuoteReferenceNumber') ?></th>
                                <th scope="col"><?= lang('Clients.labelDate') ?></th>
                                <th scope="col" class="text-end"><?= lang('Clients.labelAmount') ?></th>
                                <th scope="col"><?= lang('Clients.labelValidUntil') ?></th>
                                <th scope="col"><?= lang('Clients.labelStatus') ?></th>
                                <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Clients.labelAction') ?></span></th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div id="proforma-empty" class="erp-empty d-none mt-3">
                    <i class="fas fa-file-invoice-dollar fa-2x mb-3 d-block" aria-hidden="true"></i>
                    <h6 class="mb-1">No proformas yet</h6>
                    <p class="mb-2">Create the first proforma for this customer.</p>
                    <?php if ($canQuote): ?>
                    <a class="erp-btn erp-btn--primary" href="<?= url_to('quote-new') ?>">
                        <i class="fas fa-plus me-1" aria-hidden="true"></i>New proforma
                    </a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales -->
    <div class="tab-pane fade" id="tabs-sales" role="tabpanel" aria-labelledby="tab-sales" tabindex="0">
        <div class="row">
            <div class="col-12">
                <div id="sales-table-wrap" class="table-responsive">
                    <table id="salesTable" class="table erp-table erp-table--compact" width="100%" style="width:100%;">
                        <thead>
                            <tr>
                                <th scope="col">Invoice number</th>
                                <th scope="col"><?= lang('Clients.labelDate') ?></th>
                                <th scope="col" class="text-end"><?= lang('Clients.labelAmount') ?></th>
                                <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Clients.labelAction') ?></span></th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div id="sales-empty" class="erp-empty d-none mt-3">
                    <i class="fas fa-shopping-bag fa-2x mb-3 d-block" aria-hidden="true"></i>
                    <h6 class="mb-1">No sales recorded yet</h6>
                    <p class="mb-0">Sales invoices for this customer will appear here.</p>
                </div>
            </div>
        </div>
    </div>

</div>
</x-admin-box>

<div id="modals-container"></div>
<br/>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
var dataSetStatusFollowUp = <?= json_encode([]) ?>;
var dataSetItemInterests  = <?= json_encode([]) ?>;
var dataSetProformas      = <?= json_encode([]) ?>;

<?php
/* ---- Status / follow-ups --------------------------------------- */
$dataSetStatusFollowUp = [];
if (! empty($statuses)) {
    foreach ($statuses as $status) {
        $userFullName = esc(($status->user_first_name ?? '') . ' ' . ($status->user_last_name ?? ''));
        $userFullName = standardize_name($userFullName);

        $feedbackText = esc($status->feedback_text ?? '');
        $notes        = str_replace(["'", '"', '.', "\r", "\n"], '', nl2br(esc($status->notes ?? '')));
        $feedbackAndNotes = $feedbackText . ($notes !== '' ? "<br><small class='text-body-secondary'>$notes</small>" : '');

        $priority      = standardize_name(esc($status->priority ?? ''));
        $priorityChip  = "<span class='erp-chip " . esc($chipForPriority($priority)) . "'>" . esc($priority) . "</span>";
        $statusName    = getStatusTypeName(esc($status->status ?? ''));
        $statusChip    = "<span class='erp-chip " . esc($chipForStatus($status->status ?? '')) . "'>" . esc($statusName) . "</span>";

        $rowNextFollowUp  = esc($status->next_follow_up_date ?? '');
        $nextFollowUpCell = $rowNextFollowUp !== '' ? $rowNextFollowUp . ' ' . $chipForFollowUp($rowNextFollowUp) : '';

        $createdAt     = date('Y-m-d H:i', strtotime($status->created_at ?? ''));
        $buttons =
            "<div class='dropdown'>" .
            "<button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button>" .
            "<ul class='dropdown-menu'></ul>" .
            "</div>";

        $dataSetStatusFollowUp[] = [
            esc($status->follow_up_date ?? ''),
            $feedbackAndNotes,
            $priorityChip,
            $statusChip,
            $nextFollowUpCell,
            $userFullName,
            $createdAt,
            $buttons,
        ];
    }
}

/* ---- Interests ------------------------------------------------- */
$dataSetItemInterests = [];
if (! empty($interests)) {
    foreach ($interests as $interest) {
        $userFullName = esc(($interest['user_first_name'] ?? '') . ' ' . ($interest['user_last_name'] ?? ''));
        $userFullName = standardize_name($userFullName);
        $interestLevelName = getInterestLevelName(esc($interest['interest_level'] ?? ''));
        $interestNotes = str_replace(["'", '"', '.', "\r", "\n"], '', esc($interest['notes'] ?? ''));

        $levelChip = "<span class='erp-chip " . esc($chipForInterest($interestLevelName ?? '')) . "'>" . esc($interestLevelName) . "</span>";
        $buttons =
            "<div class='dropdown'>" .
            "<button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button>" .
            "<ul class='dropdown-menu'></ul>" .
            "</div>";

        $dataSetItemInterests[] = [
            esc($interest['item_code'] ?? ''),
            esc(standardize_name($interest['item_title'] ?? '')),
            esc($interest['quantity'] ?? ''),
            $levelChip,
            $userFullName,
            $interestNotes,
            date('H:i - d-M-y', strtotime($interest['created_at'] ?? '')),
            $buttons,
        ];
    }
}

/* ---- Proformas ------------------------------------------------- */
$dataSetProformas = [];
if (! empty($quotes)) {
    foreach ($quotes as $quote) {
        $quoteApprovalStatus = strtolower((string) ($quote->approval_status ?? ''));
        $quoteStatusChip = "<span class='erp-chip " . esc(match ($quoteApprovalStatus) {
            'approved'          => 'erp-chip--success',
            'converted'         => 'erp-chip--info',
            'draft'             => 'erp-chip--muted',
            'pending'           => 'erp-chip--primary',
            default             => 'erp-chip--muted',
        }) . "'>" . esc(ucfirst(str_replace('_', ' ', $quoteApprovalStatus))) . "</span>";

        $quoteHashId = $quote->hash_id;
        $quoteShowLink = "<li><a class='dropdown-item' href='" . url_to('quote-show', $quoteHashId) . "'>Show</a></li>";
        $quotePrintLink = (auth()->user()->can('quotes.edit') && $quote->approval_status === 'approved')
            ? "<li><hr class='dropdown-divider'></li><li><a target='_new' class='dropdown-item' href='" . url_to('quote-print', $quoteHashId) . "'>Print</a></li>"
            : '';
        $buttons =
            "<div class='dropdown'>" .
            "<button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button>" .
            "<ul class='dropdown-menu'>" . $quoteShowLink . $quotePrintLink . "</ul>" .
            "</div>";

        $dataSetProformas[] = [
            esc($quote->reference_number ?? ''),
            esc($quote->issue_date ?? ''),
            "<span class='erp-td--num'>" . number_format(esc($quote->grand_total_amount ?? 0), 2) . "</span>",
            esc($quote->valid_until ?? ''),
            $quoteStatusChip,
            $buttons,
        ];
    }
}
?>

var dataSetStatusFollowUp = <?= json_encode($dataSetStatusFollowUp) ?>;
var dataSetItemInterests  = <?= json_encode($dataSetItemInterests) ?>;
var dataSetProformas      = <?= json_encode($dataSetProformas) ?>;

function toggleEmpty(tableId, wrapId, emptyId) {
    var table = $.fn.dataTable.isDataTable('#' + tableId) ? $('#' + tableId).DataTable() : null;
    if (! table) { return; }
    var info = table.page.info();
    var isEmpty = info.recordsTotal === 0;
    $('#' + wrapId).toggleClass('d-none', isEmpty);
    $('#' + emptyId).toggleClass('d-none', ! isEmpty);
}

$(document).ready(function () {
    var searchPh = '<?= lang('Clients.labelSearch') ?>';

    function baseLayout() {
        return {
            topEnd: 'pageLength',
            topStart: { search: { placeholder: searchPh } },
        };
    }

    /* ---- Status / follow-ups ----------------------------------- */
    var followUpTable = new DataTable('#followUpTable', {
        columns: [
            { title: '<?= lang('Clients.labelDate') ?>' },
            { title: '<?= lang('Clients.labelFeedBackAndRemarks') ?>' },
            { title: '<?= lang('Clients.labelPriority') ?>' },
            { title: '<?= lang('Clients.labelStatus') ?>' },
            { title: '<?= lang('Clients.labelClientNextFollowUpDate') ?>' },
            { title: '<?= lang('Clients.labelAgent') ?>' },
            { title: '<?= lang('Clients.labelCreated') ?>' }
        ],
        data: dataSetStatusFollowUp,
        layout: baseLayout(),
        pageLength: 25,
    });
    followUpTable.on('draw', function () { toggleEmpty('followUpTable', 'status-table-wrap', 'status-empty'); });
    toggleEmpty('followUpTable', 'status-table-wrap', 'status-empty');

    /* ---- Interests --------------------------------------------- */
    var itemsInterestTable = new DataTable('#itemsInterestTable', {
        columns: [
            { title: '<?= lang('Clients.labelCode') ?>' },
            { title: '<?= lang('Clients.labelTitle') ?>' },
            { title: '<?= lang('Clients.labelQuantity') ?>' },
            { title: '<?= lang('Clients.labelInterestLevel') ?>' },
            { title: '<?= lang('Clients.labelAgent') ?>' },
            { title: '<?= lang('Clients.labelRemarks') ?>' },
            { title: '<?= lang('Clients.labelCreated') ?>' },
            { title: '<?= lang('Clients.labelAction') ?>' }
        ],
        data: dataSetItemInterests,
        layout: baseLayout(),
        pageLength: 25,
    });
    itemsInterestTable.on('draw', function () { toggleEmpty('itemsInterestTable', 'interest-table-wrap', 'interest-empty'); });
    toggleEmpty('itemsInterestTable', 'interest-table-wrap', 'interest-empty');

    /* ---- Proformas --------------------------------------------- */
    var proformaTable = new DataTable('#proformaTable', {
        columns: [
            { title: '<?= lang('Clients.labelQuoteReferenceNumber') ?>' },
            { title: '<?= lang('Clients.labelDate') ?>' },
            { title: '<?= lang('Clients.labelAmount') ?>' },
            { title: '<?= lang('Clients.labelValidUntil') ?>' },
            { title: '<?= lang('Clients.labelStatus') ?>' },
            { title: '<?= lang('Clients.labelAction') ?>' }
        ],
        data: dataSetProformas,
        layout: baseLayout(),
        pageLength: 25,
    });
    proformaTable.on('draw', function () { toggleEmpty('proformaTable', 'proforma-table-wrap', 'proforma-empty'); });
    toggleEmpty('proformaTable', 'proforma-table-wrap', 'proforma-empty');

    /* ---- Sales ------------------------------------------------- */
    var salesTable = new DataTable('#salesTable', {
        columns: [
            { title: 'Invoice number' },
            { title: '<?= lang('Clients.labelDate') ?>' },
            { title: '<?= lang('Clients.labelAmount') ?>' },
            { title: '<?= lang('Clients.labelAction') ?>' }
        ],
        data: [],
        layout: baseLayout(),
        pageLength: 25,
    });
    salesTable.on('draw', function () { toggleEmpty('salesTable', 'sales-table-wrap', 'sales-empty'); });
    toggleEmpty('salesTable', 'sales-table-wrap', 'sales-empty');

    /* Re-measure columns when a hidden tab pane becomes visible. */
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target = $(e.target).attr('data-bs-target');
        if (target === '#tabs-item-interest' && itemsInterestTable) {
            itemsInterestTable.columns.adjust();
        }
        if (target === '#tabs-proforma' && proformaTable) {
            proformaTable.columns.adjust();
        }
        if (target === '#tabs-sales' && salesTable) {
            salesTable.columns.adjust();
        }
    });
});
</script>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
    });

    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>
<?php $this->endSection() ?>
