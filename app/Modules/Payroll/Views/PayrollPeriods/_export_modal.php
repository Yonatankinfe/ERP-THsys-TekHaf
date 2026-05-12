<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="exportModalLabel"><?= lang('Payroll.exportModalTitle') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"></button>
            </div>
            <form id="exportForm" method="GET" action="<?= site_url(ADMIN_AREA . '/payroll/reports/export/' . $period->hash_id) ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reportType" class="form-label"><?= lang('Payroll.reportType') ?></label>
                        <select class="form-select" id="reportType" name="type" required>
                            <option value="payroll-sheet"><?= lang('Payroll.payrollSheet') ?></option>
                            <option value="bank-summary"><?= lang('Payroll.bankSummary') ?></option>
                            <option value="branch-summary"><?= lang('Payroll.branchSummary') ?></option>
                            <option value="income-tax"><?= lang('Payroll.incomeTax') ?></option>
                            <option value="pension"><?= lang('Payroll.pension') ?></option>
                            <option value="provident-fund"><?= lang('Payroll.providentFund') ?></option>
                           
                            <?php foreach ($benefitGroups ?? [] as $benefitGroup): ?>
                                <option value="benefit-group-<?= esc($benefitGroup['slug'] ?? '') ?>"><?= esc($benefitGroup['label'] ?? '') ?></option>
                            <?php endforeach; ?>
                            <?php foreach ($deductionTypes ?? [] as $deductionType): ?>
                                <option value="deduction-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType)) ?>"><?= esc($deductionType) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('Payroll.selectBranches') ?></label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAllBranches" checked>
                            <label class="form-check-label fw-bold" for="selectAllBranches">
                                <?= lang('Payroll.allBranches') ?>
                            </label>
                        </div>
                        <hr class="my-2">
                        <div id="branchCheckboxes" class="" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($branches ?? [] as $branch): ?>
                                <div class="form-check">
                                    <input class="form-check-input branch-checkbox" type="checkbox" name="branches[]" value="<?= $branch->id ?>" id="branch-<?= $branch->id ?>">
                                    <label class="form-check-label" for="branch-<?= $branch->id ?>">
                                        <?= esc($branch->branch_name) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal"><?= lang('Payroll.cancel') ?></button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Payroll.save') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
