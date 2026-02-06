<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-print-none">
                <h5 class="modal-title">Work Experience Letter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid py-3 work-experience-letter">
                    <div class="letter-wrapper mx-auto p-4 p-md-5 bg-white">
                        <h4 class="text-center mb-4 fw-bold">Work Experience Letter</h4>

                        <div class="mb-3" style="font-size: 0.95rem;">
                            <p class="mb-1"><?= esc($employeeName) ?></p>
                            <?php if (! empty($employeeAddress)): ?>
                                <p class="mb-1"><?= esc($employeeAddress) ?></p>
                            <?php endif; ?>
                            <?php if (! empty($employeePhone)): ?>
                                <p class="mb-1">Contact: <?= esc($employeePhone) ?></p>
                            <?php endif; ?>
                            <?php if (! empty($employeeEmail)): ?>
                                <p class="mb-1">E-mail: <?= esc($employeeEmail) ?></p>
                            <?php endif; ?>
                        </div>

                        <p class="mb-3" style="font-size: 0.95rem; text-align:right;">
                            Date: <?= esc($letterDate) ?>
                        </p>

                        <p class="mb-3" style="font-size: 0.95rem;">Dear Concerned,</p>

                        <p class="mb-3" style="font-size: 0.95rem; text-align:justify;">
                            I hereby certify that <strong><?= esc($employeeName) ?></strong> was employed with
                            <strong><?= esc($companyName) ?></strong> during the period from
                            <strong><?= esc($overallStartText) ?></strong> to <strong><?= esc($overallEndText) ?></strong>.
                        </p>

                        <?php if (! empty($positionHistory)): ?>
                            <p class="mb-2" style="font-size: 0.95rem; text-align:justify;">
                                During this time, <?= esc($employeeFirstName) ?> held the following positions:
                            </p>
                            <ul class="mb-3" style="font-size: 0.95rem;">
                                <?php foreach ($positionHistory as $assignment): ?>
                                    <li>
                                        <strong><?= esc($assignment->position_title ?? 'N/A') ?></strong>
                                        <?php if (! empty($assignment->start_date) || ! empty($assignment->end_date)): ?>
                                            (<?= ! empty($assignment->start_date) ? date('M Y', strtotime($assignment->start_date)) : 'Unknown' ?>
                                            &ndash;
                                            <?= ! empty($assignment->end_date) ? date('M Y', strtotime($assignment->end_date)) : 'Present' ?>)
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <p class="mb-3" style="font-size: 0.95rem; text-align:justify;">
                            <?= esc($employeeFirstName) ?> has demonstrated sincere efforts, professionalism, and strong interpersonal
                            skills throughout <?= esc($employeePronounPossessive) ?> tenure with our organization. <?= esc($employeePronounSubject) ?>
                            has been a diligent and trustworthy employee, and <?= esc($employeePronounPossessive) ?> contributions have
                            been highly appreciated by management and colleagues alike.
                        </p>

                        <p class="mb-4" style="font-size: 0.95rem; text-align:justify;">
                            We wish <?= esc($employeeFirstName) ?> every success in <?= esc($employeePronounPossessive) ?> future endeavors.
                        </p>

                        <p class="mb-0" style="font-size: 0.95rem;">
                            Regards,<br><br>
                            <strong><?= esc($signatoryName) ?></strong><br>
                            <?= esc($signatoryTitle) ?><br>
                            <?= esc($companyName) ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-print-none">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-outline-primary rounded-pill" onclick="window.print()">
                    Print
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.work-experience-letter {
    max-width: 800px;
    margin: 0 auto;
    background-color: #fff;
}

.work-experience-letter .letter-wrapper {
    border: 1px solid #d4e2ff;
    box-shadow: 0 0 12px rgba(0, 0, 0, 0.04);
}

@media print {
    body * {
        visibility: hidden;
    }

    .work-experience-letter,
    .work-experience-letter * {
        visibility: visible;
    }

    .d-print-none {
        display: none !important;
    }

    /* Make the modal container use the full page width when printing */
    .modal,
    .modal-dialog,
    .modal-content,
    .modal-body {
        position: static !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        border: 0 !important;
        background: transparent !important;
    }

    .work-experience-letter {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0.5in 0.75in;
    }
}
</style>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
