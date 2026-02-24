<style>
    /* Full-screen loader overlay for payroll generation (used as HTMX indicator) */
    #payrollGenerationLoader {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1060;
        backdrop-filter: blur(5px);
    }

    /* When used as an hx-indicator, HTMX toggles this class */
    #payrollGenerationLoader.htmx-request {
        display: flex;
    }

    #payrollGenerationLoader .loader-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px 60px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 500px;
        animation: fadeInScale 0.3s ease-out;
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<div id="payrollGenerationLoader">
    <div class="loader-card">
        <div class="mb-3">
            <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem; border-width: 0.3rem;">
                <span class="visually-hidden"><?= lang('PayrollPeriods.loading') ?></span>
            </div>
        </div>
        <h4 class="mb-2" style="color: #2c3e50; font-weight: 600;"><?= lang('PayrollPeriods.generatingPayroll') ?></h4>
        <p class="mb-3" style="color: #6c757d; font-size: 15px;"><?= lang('PayrollPeriods.generatingPayrollPleaseWait') ?></p>
        <div class="bg-light rounded-3 p-3 mb-3">
            <div class="d-flex align-items-center justify-content-center gap-2" style="color: #495057; font-size: 14px;">
                <div class="spinner-grow spinner-grow-sm text-success" role="status"></div>
                <span><?= lang('PayrollPeriods.processingEmployeeData') ?></span>
            </div>
        </div>
        <p class="mb-0" style="color: #95a5a6; font-size: 13px;">
            <?= lang('PayrollPeriods.generatingPayrollMayTakeMoment') ?>
        </p>
    </div>
</div>

