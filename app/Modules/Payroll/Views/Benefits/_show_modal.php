<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 bg-light px-4 pt-4 pb-3">
                <h5 class="modal-title">
                    <?= esc($benefit->name ?? '') ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('Benefits.close') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 fw-bold"><?= lang('Benefits.name') ?></dt>
                            <dd class="col-sm-8"><strong><?= esc($benefit->name ?? '') ?></strong></dd>

                            <dt class="col-sm-4 fw-bold"><?= lang('Benefits.status') ?></dt>
                            <dd class="col-sm-8">
                                <span class="badge bg-<?= ($benefit->status ?? '') === 'Active' ? 'success' : 'danger' ?>">
                                    <?= esc($benefit->status ?? '') ?>
                                </span>
                            </dd>

                            <dt class="col-sm-4 fw-bold"><?= lang('Benefits.description') ?></dt>
                            <dd class="col-sm-8">
                                <?= esc($benefit->description ?? '') ?: 'N/A' ?>
                            </dd>

                            <dt class="col-sm-4 fw-bold"><?= lang('Benefits.includeIn') ?></dt>
                            <dd class="col-sm-8">
                                <?php
                                   $includeInOptions = [
                                       'payroll-sheet'  => lang('Benefits.payrollSheet'),
                                       'income-tax'     => lang('Benefits.incomeTax'),
                                       'bank-summary'   => lang('Benefits.bankSummary'),
                                       'pension'        => lang('Benefits.pensionReport'),
                                       'provident-fund' => lang('Benefits.providentFund'),
                                   ];
                                   $selectedOptions = array_filter(explode(',', $benefit->include_in ?? ''));
                                   $sortOrders      = $sortOrders ?? [];
                                ?>
                                <?php if (empty($selectedOptions)) : ?>
                                    <span class="text-muted">N/A</span>
                                <?php else : ?>
                                    <div class="border rounded-3 overflow-hidden mt-1">
                                        <?php $i = 0; foreach ($selectedOptions as $tag):
                                            if (! isset($includeInOptions[$tag])) continue; ?>
                                        <div class="d-flex align-items-center justify-content-between px-3 py-2<?= $i > 0 ? ' border-top' : '' ?>">
                                            <span class="small fw-medium"><?= esc($includeInOptions[$tag]) ?></span>
                                            <?php if (isset($sortOrders[$tag]) && $sortOrders[$tag] !== null) : ?>
                                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold" style="font-size:0.75rem;">
                                                    Col. <?= esc($sortOrders[$tag]) ?>
                                                </span>
                                            <?php else : ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php $i++; endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </dd>

                            <dt class="col-sm-4 fw-bold"><?= lang('Benefits.createdAt') ?></dt>
                            <dd class="col-sm-8">
                                <?= ! empty($benefit->created_at ?? '') ? esc($benefit->created_at) : 'N/A' ?>
                            </dd>

                            <dt class="col-sm-4 fw-bold"><?= lang('Benefits.updatedAt') ?></dt>
                            <dd class="col-sm-8">
                                <?= ! empty($benefit->updated_at ?? '') ? esc($benefit->updated_at) : 'N/A' ?>
                            </dd>
                        </dl>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 mt-3">
                    <div class="card-body p-4">
                        <h6 class="mb-3"><?= lang('Benefits.benefitTypes') ?></h6>
                        <?php if (empty($benefitTypes ?? [])) : ?>
                            <div class="text-muted small"><?= lang('Benefits.noBenefitTypesUnder') ?></div>
                        <?php else : ?>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th><?= lang('BenefitTypes.name') ?></th>
                                            <th><?= lang('BenefitTypes.calculationMethod') ?></th>
                                            <th><?= lang('BenefitTypes.isTaxable') ?></th>
                                            <th><?= lang('BenefitTypes.status') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (($benefitTypes ?? []) as $bt) : ?>
                                            <tr>
                                                <td><?= esc($bt->name ?? '') ?></td>
                                                <td><?= esc($bt->calculation_method ?? '') ?></td>
                                                <td><?= ! empty($bt->is_taxable ?? null) ? lang('BenefitTypes.yes') : lang('BenefitTypes.no') ?></td>
                                                <td><?= esc($bt->status ?? '') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button
                    type="button"
                    class="btn btn-outline-secondary rounded-pill px-4"
                    data-bs-dismiss="modal"
                    onclick="closeModal()"
                >
                    <?= lang('Benefits.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>
