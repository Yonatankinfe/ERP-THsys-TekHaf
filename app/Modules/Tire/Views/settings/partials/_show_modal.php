<?php
$active = (bool) $parameter->is_active;
$values = [];

if ($parameter->value_number !== null) {
    $numericValue = rtrim(rtrim(number_format((float) $parameter->value_number, 4, '.', ','), '0'), '.');
    $values[]     = ($numericValue === '' ? '0' : $numericValue)
        . (($parameter->current_unit_symbol ?? $parameter->unit_symbol)
            ? ' ' . ($parameter->current_unit_symbol ?? $parameter->unit_symbol)
            : ' · ' . lang('Tire.unitNotAssigned'));
}

if ($parameter->value_text !== null && $parameter->value_text !== '') {
    $values[] = (string) $parameter->value_text;
}

$effectiveDate = date('M d, Y', strtotime((string) $parameter->effective_date));
$createdAt     = $parameter->created_at ?? null;
$updatedAt     = $parameter->updated_at ?? null;
$formatStamp   = static function ($value): string {
    if ($value instanceof DateTimeInterface) {
        return $value->format('M d, Y H:i');
    }

    return $value ? date('M d, Y H:i', strtotime((string) $value)) : '—';
};
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade show d-block tire-policy-show-modal" id="modal" tabindex="-1" role="dialog"
    aria-modal="true" aria-labelledby="showTirePolicyTitle" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="showTirePolicyTitle"><?= esc($parameter->parameter_name) ?></h2>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <code class="tire-policy-code"><?= esc($parameter->parameter_code) ?></code>
                            <span class="badge rounded-pill px-3 py-2 <?= $active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>">
                                <?= $active ? lang('Tire.active') : lang('Tire.inactive') ?>
                            </span>
                        </div>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4 py-3">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Tire.value') ?></div>
                                <div class="fw-bold fs-3 text-dark text-break"><?= esc(implode(' · ', $values)) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Tire.effectiveDate') ?></div>
                                <div class="fw-semibold fs-5"><?= esc($effectiveDate) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Tire.description') ?></div>
                                <p class="mb-0 text-break"><?= esc($parameter->description ?: lang('Tire.noDescription')) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Tire.created') ?></div>
                                <div class="fw-semibold"><?= esc($formatStamp($createdAt)) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Tire.lastUpdated') ?></div>
                                <div class="fw-semibold"><?= esc($formatStamp($updatedAt)) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()">
                    <?= lang('Tire.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>
