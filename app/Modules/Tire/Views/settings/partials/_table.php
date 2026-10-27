<div id="tire-policy-list" hx-get="<?= url_to('tire-policy-table') ?>"
    hx-trigger="tirePolicyChanged from:body" hx-swap="outerHTML">
    <?php
    $activeCount   = count(array_filter($parameters, static fn ($parameter): bool => (bool) $parameter->is_active));
    $inactiveCount = count($parameters) - $activeCount;
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-sliders-h me-1"></i>
            <strong class="text-dark"><?= number_format(count($parameters)) ?></strong> <?= lang('Tire.configuredCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                <?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?>
            </span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                <?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?>
            </span>
        </div>
    </div>
    <?php if (empty($parameters)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3">
                <i class="fas fa-sliders-h"></i>
            </div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.emptyHeading') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.emptyBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-policy-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-policy-table">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.parameterName') ?></th>
                        <th scope="col"><?= lang('Tire.value') ?></th>
                        <th scope="col"><?= lang('Tire.effectiveDate') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parameters as $parameter): ?>
                        <?php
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
                        $active        = (bool) $parameter->is_active;
                        $toggleLabel   = $active ? lang('Tire.deactivateParameter') : lang('Tire.activateParameter');
                        ?>
                        <tr class="tire-policy-row">
                            <td class="align-middle" data-label="<?= esc(lang('Tire.parameterName')) ?>">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="tire-policy-row__icon flex-shrink-0"><i class="fas fa-sliders-h"></i></span>
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-dark"><?= esc($parameter->parameter_name) ?></div>
                                        <code class="tire-policy-code mt-1"><?= esc($parameter->parameter_code) ?></code>
                                    </div>
                                </div>
                            </td>
                            <td data-label="<?= esc(lang('Tire.value')) ?>">
                                <div class="tire-policy-value-cell">
                                    <div class="tire-policy-value fw-semibold"><?= esc(implode(' · ', $values)) ?></div>
                                    <?php if ($parameter->description): ?>
                                        <div class="small text-muted mt-1 text-truncate tire-policy-description"><?= esc($parameter->description) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-nowrap small text-muted" data-label="<?= esc(lang('Tire.effectiveDate')) ?>" data-order="<?= esc(date('Y-m-d', strtotime((string) $parameter->effective_date))) ?>">
                                <?= esc(date('M d, Y', strtotime((string) $parameter->effective_date))) ?>
                            </td>
                            <td class="align-middle" data-label="<?= esc(lang('Tire.status')) ?>">
                                <?php if ($canEdit): ?>
                                <form class="tire-policy-toggle-form" hx-post="<?= url_to('tire-policy-toggle', esc($parameter->hash_id)) ?>"
                                    hx-target="#tire-policy-feedback" hx-swap="innerHTML">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="is_active" value="<?= $active ? 0 : 1 ?>">
                                    <button type="submit" class="tire-policy-switch <?= $active ? 'is-active' : 'is-inactive' ?>"
                                        role="switch" aria-checked="<?= $active ? 'true' : 'false' ?>"
                                        aria-label="<?= esc($toggleLabel . ': ' . $parameter->parameter_name) ?>">
                                        <span class="tire-policy-switch__track" aria-hidden="true"><span></span></span>
                                        <span class="tire-policy-switch__label"><?= $active ? lang('Tire.on') : lang('Tire.off') ?></span>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3 py-2 <?= $active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>">
                                        <?= $active ? lang('Tire.active') : lang('Tire.inactive') ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap align-middle" data-label="<?= esc(lang('Tire.actions')) ?>">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                        data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport"
                                        data-bs-popper-config='{"strategy":"fixed"}'
                                        aria-expanded="false" aria-haspopup="true"
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>"
                                        aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . $parameter->parameter_name) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li>
                                            <a class="dropdown-item" href="#"
                                                hx-get="<?= url_to('tire-policy-show', esc($parameter->hash_id)) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Tire.show') ?>
                                            </a>
                                        </li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li>
                                                <a class="dropdown-item" href="#"
                                                    hx-get="<?= url_to('tire-policy-edit', esc($parameter->hash_id)) ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Tire.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#"
                                                    hx-get="<?= url_to('tire-policy-delete-modal', esc($parameter->hash_id)) ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Tire.delete') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
