<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
    <x-module-title><i data-lucide="building-2"></i></x-module-title>
    <h2><?= lang('Company.companyTitle') ?></h2>
</x-page-head>


    <div id="companyFormAlerts"></div>

    <x-admin-box>
        <ul class="nav nav-underline mb-4" id="companyTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-medium text-dark" id="company-info-tab"
                        data-bs-toggle="tab" data-bs-target="#company-info-pane"
                        type="button" role="tab"
                        aria-controls="company-info-pane" aria-selected="true">
                    <i data-lucide="building-2" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabCompanyInfo') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="leave-tab"
                    data-bs-toggle="tab" data-bs-target="#leave-pane"
                    type="button" role="tab" aria-controls="leave-pane" aria-selected="true">
                    <i data-lucide="calendar-days" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabLeave') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="work-settings-tab"
                    data-bs-toggle="tab" data-bs-target="#work-settings-pane"
                    type="button" role="tab" aria-controls="work-settings-pane" aria-selected="false">
                    <i data-lucide="clock" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabWorkSettings') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="documents-tab"
                    data-bs-toggle="tab" data-bs-target="#documents-pane"
                    type="button" role="tab" aria-controls="documents-pane" aria-selected="false">
                    <i data-lucide="file-text" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabDocuments') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="company-banks-tab"
                    data-bs-toggle="tab" data-bs-target="#company-banks-pane"
                    type="button" role="tab" aria-controls="company-banks-pane" aria-selected="false">
                    <i data-lucide="landmark" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.paymentBank') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="succession-rules-tab"
                        data-bs-toggle="tab" data-bs-target="#succession-rules-pane"
                        type="button" role="tab" aria-controls="succession-rules-pane" aria-selected="false">
                    <i data-lucide="arrow-up-right" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabSuccessionRules') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="job-settings-tab"
                    data-bs-toggle="tab" data-bs-target="#job-settings-pane"
                    type="button" role="tab" aria-controls="job-settings-pane" aria-selected="false">
                    <i data-lucide="briefcase" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabJobSettings') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark" id="holidays-tab"
                    data-bs-toggle="tab" data-bs-target="#holidays-pane"
                    type="button" role="tab" aria-controls="holidays-pane" aria-selected="false">
                    <i data-lucide="calendar-days" class="me-2 icon-sm text-dark"></i>
                    <?= lang('Company.tabHolidays') ?>
                </button>
            </li>
        </ul>

        <div class="tab-content p-2" id="companyTabsContent">
            <div class="tab-pane fade show active" id="company-info-pane" role="tabpanel" aria-labelledby="company-info-tab" tabindex="0">
                <form action="<?= site_url(ADMIN_AREA . '/settings/company/save') ?>"
                    method="post"
                    enctype="multipart/form-data"
                    hx-post="<?= site_url(ADMIN_AREA . '/settings/company/save') ?>"
                    hx-target="#companyFormAlerts"
                    hx-swap="innerHTML">
                    <?= csrf_field() ?>
                <div class="row align-items-center">
                    <div class="col-12 col-lg-2 text-center text-lg-start mb-4 mb-lg-0">
                        <?= $this->include('\Bonfire\Users\Views\_avatar', ['user' => $company, 'size' => 100]) ?>
                    </div>
                    <div class="col-12 col-lg-10">
                        <div class="line-input-group">
                            <h3 class="fw-bold mb-0">
                                <input type="text" id="company_name" placeholder="<?= lang('Company.companyName') ?>" name="company_name" class="fw-bold mb-0 form-control fs-2" value="<?= esc(old('company_name', $company->company_name ?? 'Company name not set')) ?>">
                            </h3>
                        </div>
                        <div class="line-input-group">
                            <p class="text-muted mb-0">
                                <input type="text" id="company_trade_name" placeholder="<?= lang('Company.companyTradeName') ?>" name="company_trade_name" class="form-control" value="<?= old('company_trade_name', $company->company_trade_name ?? '') ?>">
                            </p>
                        </div>
                        <!-- Full Address Row -->
                        <div class="col-12">
                            <div class="row g-2 mb-4 align-items-center">
                                <!-- Address (longer) -->
                                <div class="col-md-4">
                                    <div class="line-input-group">
                                        <i data-lucide="map-pin" class="icon-sm me-2 text-muted"></i>
                                        <input type="text" name="address" class="form-control"
                                            placeholder="<?= lang('Company.address') ?>"
                                            value="<?= esc(old('address', $company->address ?? '')) ?>">
                                    </div>
                                </div>

                                <!-- Country (shorter) -->
                                <div class="col-md-2">
                                    <div class="line-input-group">
                                        <i data-lucide="flag" class="icon-sm me-2 text-muted"></i>
                                        <input type="text" name="country" class="form-control"
                                            placeholder="<?= lang('Company.country') ?>"
                                            value="<?= esc(old('country', $company->country ?? '')) ?>">
                                    </div>
                                </div>

                                <!-- City -->
                                <div class="col-md-2">
                                    <div class="line-input-group">
                                        <i data-lucide="building" class="icon-sm me-2 text-muted"></i>
                                        <input type="text" name="city" class="form-control"
                                            placeholder="<?= lang('Company.city') ?>"
                                            value="<?= esc(old('city', $company->city ?? '')) ?>">
                                    </div>
                                </div>

                                <!-- Region -->
                                <div class="col-md-2">
                                    <div class="line-input-group">
                                        <i data-lucide="map" class="icon-sm me-2 text-muted"></i>
                                        <input type="text" name="region" class="form-control"
                                            placeholder="<?= lang('Company.region') ?>"
                                            value="<?= esc(old('region', $company->region ?? '')) ?>">
                                    </div>
                                </div>

                                <!-- House Number -->
                                <div class="col-md-2">
                                    <div class="line-input-group">
                                        <i data-lucide="home" class="icon-sm me-2 text-muted"></i>
                                        <input type="text" name="house_number" class="form-control"
                                            placeholder="<?= lang('Company.houseNumber') ?>"
                                            value="<?= esc(old('house_number', $company->house_number ?? '')) ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
        

                <hr class="my-4">

                <div class="row g-3 pb-4">
                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.emailAddress') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="mail" class="icon-sm text-muted"></i>
                                <input type="email" name="email" class="form-control" placeholder=""
                                    value="<?= esc(old('email', $company->email ?? '')) ?>">
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.fax') ?> </lable>
                            <div class="line-input-group">
                                <i data-lucide="printer" class="icon-sm me-2 text-muted"></i>
                                <input type="text" name="fax" class="form-control"
                                    placeholder=""
                                    value="<?= esc(old('fax', $company->fax ?? '')) ?>">
                            </div>
                        </div>
                    </div>



                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.woreda') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="home" class="icon-sm text-muted"></i>
                                <span class="me-1 text-muted"></span>
                                <input type="text" name="woreda" class="form-control" placeholder=""
                                    value="<?= esc(old('woreda', $company->woreda ?? '')) ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.subcity') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="home" class="icon-sm text-muted"></i>
                                <span class="me-1 text-muted"></span>
                                <input type="text" name="subcity" class="form-control" placeholder=""
                                    value="<?= esc(old('subcity', $company->subcity  ?? '')) ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.telephone') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="phone" class="icon-sm text-muted"></i>
                                <span class="me-1 text-muted">+251</span>
                                <input type="text" name="telephone_number" class="form-control" placeholder=""
                                    value="<?= esc(old('telephone_number', $company->telephone_number ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.generalManager') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="user-square" class="icon-sm text-muted"></i>
                                <input type="text" name="general_manager_name" class="form-control" placeholder=""
                                    value="<?= esc(old('general_manager_name', $company->general_manager_name ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.website') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="globe" class="icon-sm text-muted"></i>
                                <input type="text" name="website" class="form-control" placeholder=""
                                    value="<?= esc(old('website', $company->website ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.TIN') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="percent" class="icon-sm text-muted"></i>
                                <input type="text" name="tin" class="form-control" placeholder=""
                                    value="<?= esc(old('tin', $company->tin ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.VAT') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="receipt" class="icon-sm text-muted"></i>
                                <input type="text" name="vat" class="form-control" placeholder=""
                                    value="<?= esc(old('vat', $company->vat ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.fieldOfBusiness') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="building-2" class="icon-sm text-muted"></i>
                                <input type="text" name="field_of_business" class="form-control" placeholder=""
                                    value="<?= esc(old('field_of_business', $company->field_of_business ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.postalCode') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="mailbox" class="icon-sm text-muted"></i>
                                <input type="text" name="postal_code" class="form-control" placeholder=""
                                    value="<?= esc(old('postal_code', $company->postal_code ?? '')) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-field-block">
                            <lable class=" "><?= lang('Company.paymentBank') ?></lable>
                            <div class="line-input-group">
                                <i data-lucide="landmark" class="icon-sm text-muted"></i>
                                <select name="payment_bank_id" class="form-control">
                                    <option value=""><?= lang('Company.selectPaymentBank') ?></option>
                                    <?php if (isset($banks) && is_array($banks)): ?>
                                        <?php
                                            $banksSorted = $banks;
                                            usort($banksSorted, static function ($a, $b) {
                                                $nameA = strtolower(trim((string) (($a->name ?? $a->bank_name ?? ''))));
                                                $nameB = strtolower(trim((string) (($b->name ?? $b->bank_name ?? ''))));
                                                return $nameA <=> $nameB;
                                            });
                                        ?>
                                        <?php foreach ($banksSorted as $bank): ?>
                                            <option value="<?= esc($bank->id) ?>" 
                                                <?= (old('payment_bank_id', $company->payment_bank_id ?? '') == $bank->id) ? 'selected' : '' ?>>
                                                <?= esc(strtoupper((string) ($bank->name ?? $bank->bank_name ?? ''))) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <small class="text-muted"><?= lang('Company.paymentBankDescription') ?></small>
                        </div>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                    <?= lang('Company.save') ?>
                </button>
            </div>
        </form>
        <div class="tab-pane fade show " id="leave-pane" role="tabpanel" aria-labelledby="leave-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="<?= lang('Company.searchLeaveTypes') ?>">
                        <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>

                    <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Company.filterTitle') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="is-paid-filter" class="form-label"><?= lang('Company.paidStatus') ?></label>
                                        <select id="is-paid-filter" class="form-select">
                                            <option value=""><?= lang('Company.anyStatus') ?></option>
                                            <option value="Yes"><?= lang('Company.paid') ?></option>
                                            <option value="No"><?= lang('Company.unpaid') ?></option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="applicable-gender-filter" class="form-label"><?= lang('Company.applicableGender') ?></label>
                                        <select id="applicable-gender-filter" class="form-select">
                                            <option value=""><?= lang('Company.allGenders') ?></option>
                                            <option value="Male"><?= lang('Company.male') ?></option>
                                            <option value="Female"><?= lang('Company.female') ?></option>
                                            <option value="Both"><?= lang('Company.both') ?></option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="max-days-filter" class="form-label"><?= lang('Company.maxDaysYear') ?></label>
                                        <select id="max-days-filter" class="form-select">
                                            <option value=""><?= lang('Company.all') ?></option>
                                            <option value="0-10"><?= lang('Company.range0_10') ?></option>
                                            <option value="11-20"><?= lang('Company.range11_20') ?></option>
                                            <option value="21-30"><?= lang('Company.range21_30') ?></option>
                                            <option value="31+"><?= lang('Company.range31Plus') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">

                                    <a href="#" id="clear-filters-button" class="btn btn-outline-secondary rounded-pill"><?= lang('Company.clearFilters') ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 px-3">
                    <button class="btn btn mt-2 btn-outline-primary rounded-pill d-flex align-items-center px-2 gap-2"
                        hx-get="<?= $adminLink . 'add/' ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <span><?= lang('Company.add') ?></span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-border-1 table-hover align-middle" id="leave-types-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Company.thType') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.thCode') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.thMaxDays') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.thPaidStatus') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Company.thActions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leave as $leaveType) : ?>

                            <?php
                            $name = esc($leaveType->name);
                            ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-medium">
                                        

                                                <a href="#" class="pointer text-dark text-decoration-none"
                                                    hx-get="<?= $adminLink . 'show/' . esc($leaveType->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= $name ?>
                                                </a>
                                            </div>
                                            <div class="small text-muted">
                                                <?= esc(mb_strimwidth($leaveType->description, 0, 30, '...')) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;">
                                        <?= esc($leaveType->applicable_gender) ?>
                                        <?= esc($leaveType->max_days_per_year) ?>
                                        <?= esc($leaveType->created_at) ?>
                                        <?= esc($leaveType->updated_at) ?>
                                        <?= esc($leaveType->deleted_at) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?= esc($leaveType->leave_code) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?= esc($leaveType->max_days_per_year) ?> <?= lang('Company.days') ?>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <?php if ($leaveType->is_paid) : ?>
                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Company.paid') ?></span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill"><?= lang('Company.unpaid') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end px-4 py-2">

                                    <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown">
                                        <li>
                                            <a href="#" class="pointer text-dark text-decoration-none mx-2"
                                                hx-get="<?= $adminLink . 'show/' . esc($leaveType->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Company.show') ?>
                                            </a>
                                        </li>
                                         <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="#" class="pointer text-dark text-decoration-none mx-2"
                                                hx-get="<?= $adminLink . 'edit/' . esc($leaveType->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Company.edit') ?>
                                            </a>
                                        </li>
                                        <!--
                                        <li>
                                            <a href="#" class="pointer text-danger text-decoration-none mx-2"
                                                hx-get=" //$adminLink . 'delete/' . esc($leaveType->hash_id) "
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </li>
                                        -->
                                    </ul>
                                
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="tab-pane fade" id="work-settings-pane" role="tabpanel" aria-labelledby="work-settings-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="work-search-filter" class="form-control border-start-0" placeholder="<?= lang('Company.searchWorkSettings') ?>">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn mt-2 btn-outline-primary rounded-pill d-flex align-items-center px-2 gap-2"
                        hx-get="<?= $workSettingsLink . 'add/' ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <span><?= lang('Company.add') ?></span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="work-settings-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Company.workingDays') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.workHours') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.breakTime') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.created') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Company.thActions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($workSettings as $setting) : ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-medium">
                                                <?= esc($setting->working_days) ?>
                                            </div>
                                            <div class="small text-muted">
                                                <?= count(explode(',', $setting->working_days)) ?> <?= lang('Company.daysPerWeek') ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?= esc($setting->work_start_time) ?> - <?= esc($setting->work_end_time) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?php if ($setting->break_start_time && $setting->break_end_time): ?>
                                            <?= esc($setting->break_start_time) ?> - <?= esc($setting->break_end_time) ?>
                                        <?php else: ?>
                                            <span class="text-muted"><?= lang('Company.noBreak') ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?= date('M d, Y', strtotime($setting->created_at)) ?>
                                    </div>
                                </td>
                               
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="companyDocActions<?= esc($setting->id) ?>">
                                                <li>
                                                    <a href="#" class="pointer text-dark text-decoration-none mx-2"
                                                        hx-get="<?= $workSettingsLink . 'show/' . esc($setting->id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-eye"></i>
                                                        <?= lang('Company.view') ?>
                                                    </a>
                                                 
                                                </li>

                                            <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <a href="#" class="pointer text-dark text-decoration-none mx-2"
                                                    hx-get="<?= $workSettingsLink . 'edit/' . esc($setting->id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-pencil-alt"></i>
                                                    <?= lang('Company.edit') ?>

                                                </a>
                                                
                                            </li>

                                            <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <a href="#" class="pointer text-danger text-decoration-none mx-2"
                                                    hx-get="<?= $workSettingsLink . 'delete/' . esc($setting->id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-trash"></i>
                                                    <?= lang('Company.delete') ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
                                            
        <div class="tab-pane fade" id="documents-pane" role="tabpanel" aria-labelledby="documents-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="position-relative w-100 w-sm-50 w-lg-40 me-3">

                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="company-documents-search" class="form-control border-start-0" placeholder="<?= lang('Company.searchDocuments') ?>">
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-primary rounded-pill d-flex align-items-center  px-3 gap-2"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/company/documents/add') ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <span><?= lang('Company.add') ?></span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="company-documents-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Company.document') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.type') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.uploadedAt') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Company.thActions') ?></th>
                        </tr>
                    </thead>

                    
                    <tbody>
                        <?php if (! empty($companyDocuments)) : ?>
                            <?php foreach ($companyDocuments as $document) : ?>
                                <?php
                                    $title = $document->title ?? $document->document_number;
                                    $type  = $document->document_type ?? '';
                                    $date  = $document->uploaded_at ?? $document->created_at ?? '';
                                    $ext   = ! empty($document->path) ? pathinfo($document->path, PATHINFO_EXTENSION) : '';
                                ?>
                                <tr>
                                    <td class="px-4 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-file-alt fa-lg text-muted"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium mb-1">
                                                    <?= esc($title) ?>
                                                </div>
                                                <?php if ($ext) : ?>
                                                    <div class="small text-muted">
                                                        <span class="badge bg-light text-muted border"><?= strtoupper(esc($ext)) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <?= esc($type) ?>
                                    </td>
                                    <td class="px-4 py-2">
                                        <?= esc($date) ?>
                                    </td>
                                    <td class="text-end px-4 py-2">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="companyDocActions<?= esc($document->id) ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="companyDocActions<?= esc($document->id) ?>">
                                                <?php if (! empty($document->path)) : ?>
                                                    <li>
                                                        <a class="dropdown-item"
                                                           href="<?= base_url($document->path) ?>"
                                                           target="_blank"
                                                           rel="noopener noreferrer">
                                                            <?= lang('Company.view') ?>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>

                                                <li><hr class="dropdown-divider"></li>

                                                <li>
                                                    <a class="dropdown-item"
                                                       href="#"
                                                       hx-get="<?= site_url(ADMIN_AREA . '/settings/company/documents/edit/' . esc($document->hash_id)) ?>"
                                                       hx-target="#modals-container"
                                                       hx-trigger="click"
                                                       hx-swap="innerHTML"
                                                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <?= lang('Company.edit') ?>
                                                    </a>
                                                </li>

                                                <li><hr class="dropdown-divider"></li>

                                                <li>
                                                    <a class="dropdown-item text-danger"
                                                       href="#"
                                                       hx-get="<?= site_url(ADMIN_AREA . '/settings/company/documents/delete/' . esc($document->hash_id)) ?>"
                                                       hx-target="#modals-container"
                                                       hx-trigger="click"
                                                       hx-swap="innerHTML"
                                                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <?= lang('Company.delete') ?>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td class="text-center text-muted py-4"><?= lang('Company.noDocumentsFound') ?></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="company-banks-pane" role="tabpanel" aria-labelledby="company-banks-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="position-relative w-100 w-sm-50 w-lg-40 me-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="company-banks-search" class="form-control border-start-0" placeholder="<?= lang('Company.searchDocuments') ?>">
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-primary rounded-pill d-flex align-items-center px-3 gap-2"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/company/banks/add') ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <span><?= lang('Company.add') ?></span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="company-banks-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Company.paymentBank') ?></th>
                            <th class="px-4 py-3"><?= lang('Company.accountNumber') ?? 'Account number' ?></th>
                            <th class="px-4 py-3"><?= lang('Company.branch') ?? 'Branch' ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Company.thActions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($companyBanks ?? [])) : ?>
                            <?php foreach (($companyBanks ?? []) as $bankRow) : ?>
                                <tr>
                                    <td class="px-4 py-2"><?= esc(strtoupper((string) ($bankRow->bank_name ?? ''))) ?></td>
                                    <td class="px-4 py-2"><?= esc($bankRow->account_number ?? '') ?></td>
                                    <td class="px-4 py-2"><?= esc($bankRow->branch_name ?? '') ?></td>
                                    <td class="text-end px-4 py-2">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="companyBankActions<?= esc($bankRow->id) ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="companyBankActions<?= esc($bankRow->id) ?>">
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                       hx-get="<?= site_url(ADMIN_AREA . '/settings/company/banks/edit/' . esc($bankRow->hash_id)) ?>"
                                                       hx-target="#modals-container"
                                                       hx-trigger="click"
                                                       hx-swap="innerHTML"
                                                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <?= lang('Company.edit') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                       hx-get="<?= site_url(ADMIN_AREA . '/settings/company/banks/delete/' . esc($bankRow->hash_id)) ?>"
                                                       hx-target="#modals-container"
                                                       hx-trigger="click"
                                                       hx-swap="innerHTML"
                                                       _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <?= lang('Company.delete') ?>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td class="text-center text-muted py-4"><?= lang('Company.noDocumentsFound') ?></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Succession Rules Tab -->
    <div class="tab-pane fade" id="succession-rules-pane" role="tabpanel" aria-labelledby="succession-rules-tab" tabindex="0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="position-relative w-100 w-sm-50 w-lg-40">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="search" id="succession-search-filter" class="form-control border-start-0" placeholder="<?= lang('Company.searchSuccessionRules') ?>">
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn mt-2 btn-outline-primary rounded-pill d-flex align-items-center px-2 gap-2"
                    hx-get="<?= $successionRulesLink . 'add' ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <span><?= lang('Company.add') ?></span>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle" id="succession-rules-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3"><?= lang('Company.ruleName') ?></th>
                        <th class="px-4 py-3"><?= lang('Company.fromPosition') ?></th>
                        <th class="px-4 py-3"><?= lang('Company.toPosition') ?></th>
                        <th class="px-4 py-3"><?= lang('Company.minYears') ?></th>
                        <th class="px-4 py-3"><?= lang('Company.minPerformance') ?></th>
                        <th class="px-4 py-3 text-end"><?= lang('Company.thActions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($successionRules) && !empty($successionRules)): ?>
                        <?php foreach ($successionRules as $rule) : ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-medium">
                                                <a href="#" class="pointer text-dark text-decoration-none"
                                                    hx-get="<?= $successionRulesLink . 'show/' . esc($rule->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= esc($rule->rule_name) ?>
                                                </a>
                                            </div>
                                            <?php if (!empty($rule->description)): ?>
                                                <div class="small text-muted">
                                                    <?= esc(mb_strimwidth($rule->description, 0, 50, '...')) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">
                                        <?= esc($rule->from_position_title) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill">
                                        <?= esc($rule->to_position_title) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?= esc($rule->minimum_years_in_position) ?> <?= lang('Company.years') ?>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="">
                                        <?= number_format($rule->minimum_performance_rating, 1) ?>/5.0
                                    </div>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="successionDropdown<?= $rule->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="successionDropdown<?= $rule->id ?>">
                                            <li>
                                                <a class="dropdown-item" href="#"
                                                    hx-get="<?= $successionRulesLink . 'show/' . esc($rule->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-eye me-2"></i>
                                                    <?= lang('Company.view') ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item" href="#"
                                                    hx-get="<?= $successionRulesLink . 'edit/' . esc($rule->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-pencil-alt me-2"></i>
                                                    <?= lang('Company.edit') ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#"
                                                    hx-get="<?= $successionRulesLink . 'delete/' . esc($rule->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-trash me-2"></i>
                                                    <?= lang('Company.delete') ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-arrow-up-right fa-2x mb-2"></i>
                                <p><?= lang('Company.noSuccessionRules') ?></p>
                                <p class="small"><?= lang('Company.successionRulesDescription') ?></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Job Settings Tab -->
    <div class="tab-pane fade" id="job-settings-pane" role="tabpanel" aria-labelledby="job-settings-tab" tabindex="0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-semibold mb-1"><?= lang('Company.jobEvaluationSettings') ?></h5>
                <p class="text-muted small mb-0">
                    <?= lang('Company.jobSettingsDescription') ?>
                </p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if (! empty($jobSettings)) : ?>
                    <button class="btn btn mt-2 btn-outline-primary rounded-pill d-flex align-items-center px-2 gap-2"
                            hx-get="<?= $jobSettingsLink . 'add' ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <span><?= lang('Company.edit') ?></span>
                    </button>
                <?php else : ?>
                    <button class="btn btn mt-2 btn-outline-primary rounded-pill d-flex align-items-center px-2 gap-2"
                            hx-get="<?= $jobSettingsLink . 'add' ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <span><?= lang('Company.add') ?></span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (! empty($jobSettings)) : ?>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">
                                <?= lang('Company.externalJobEvaluation') ?>
                            </h6>
                            <dl class="row mb-0">
                                <dt class="col-7"><?= lang('Company.interview') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->external_interview_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.writtenExam') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->external_written_exam_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.technicalExam') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->external_technical_exam_weight ?? 0), 2) ?>%
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">
                                <?= lang('Company.internalJobEvaluation') ?>
                            </h6>
                            <dl class="row mb-0">
                                <dt class="col-7"><?= lang('Company.writtenExam') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_exam_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.technicalExam') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_technical_exam_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.interview') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_interview_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.performance') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_performance_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.experienceTenure') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_tenure_weight ?? 0), 2) ?>%
                                </dd>

                                <dt class="col-7"><?= lang('Company.personnelFileQuality') ?></dt>
                                <dd class="col-5 text-end">
                                    <?= number_format((float) ($jobSettings->internal_personnel_file_weight ?? 0), 2) ?>%
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        <?php else : ?>
            <div class="text-center text-muted py-4">
                <i class="fas fa-balance-scale fa-2x mb-3"></i>
                <p class="mb-1"><?= lang('Company.noJobSettings') ?></p>
                <p class="small mb-0">
                    <?= lang('Company.jobSettingsInstruction') ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
    <div class="tab-pane fade" id="holidays-pane" role="tabpanel" aria-labelledby="holidays-tab" tabindex="0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="position-relative w-100 w-sm-50 w-lg-40">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="search" id="search-holidays" class="form-control border-start-0" placeholder="Search holidays...">
                    <button id="holidays-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>

                <div id="holidays-filter-panel" class="d-none w-100 w-md-75 w-lg-50 mx-auto mb-4" style="z-index: 10;">
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">Filter Holidays</h5>
                            <div class="row g-3">
                                <div class="col-md-6 col-lg-3">
                                    <label for="holidays-year-filter" class="form-label">Year</label>
                                    <select id="holidays-year-filter" class="form-select">
                                        <option value="">All Years</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026">2026</option>
                                        <option value="2027">2027</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label for="holidays-type-filter" class="form-label">Type</label>
                                    <select id="holidays-type-filter" class="form-select">
                                        <option value="">All Types</option>
                                        <option value="National">National</option>
                                        <option value="Religious">Religious</option>
                                        <option value="Public">Public</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label for="holidays-start-month-filter" class="form-label">Start Month</label>
                                    <select id="holidays-start-month-filter" class="form-select">
                                        <option value="">All Months</option>
                                        <option value="January">January</option>
                                        <option value="February">February</option>
                                        <option value="March">March</option>
                                        <option value="April">April</option>
                                        <option value="May">May</option>
                                        <option value="June">June</option>
                                        <option value="July">July</option>
                                        <option value="August">August</option>
                                        <option value="September">September</option>
                                        <option value="October">October</option>
                                        <option value="November">November</option>
                                        <option value="December">December</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label for="holidays-end-month-filter" class="form-label">End Month</label>
                                    <select id="holidays-end-month-filter" class="form-select">
                                        <option value="">All Months</option>
                                        <option value="January">January</option>
                                        <option value="February">February</option>
                                        <option value="March">March</option>
                                        <option value="April">April</option>
                                        <option value="May">May</option>
                                        <option value="June">June</option>
                                        <option value="July">July</option>
                                        <option value="August">August</option>
                                        <option value="September">September</option>
                                        <option value="October">October</option>
                                        <option value="November">November</option>
                                        <option value="December">December</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label for="holidays-specific-date-filter" class="form-label">Specific Date</label>
                                    <input type="text" id="holidays-specific-date-filter" class="form-control" placeholder="Select a date">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 pt-4">
                                <a href="#" id="holidays-clear-filters-button" class="btn btn-outline-secondary rounded-pill">Clear Filters</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 px-3">
                <button class="btn btn mt-2 btn-outline-primary rounded-pill d-flex align-items-center px-2 gap-2"
                    hx-get="<?= url_to('add-holiday') ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <span><?= lang('Company.add') ?></span>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-border-1 table-hover align-middle" id="holidays-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Holiday Name</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Year</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (! empty($holidaysModel)) : ?>
                    <?php foreach ($holidaysModel as $holiday) : ?>
                        <?php
                            // Format a single date (e.g., "January 1, 2025")
                            $dateFormatted = date('F j, Y', strtotime($holiday->date));
                            $year = date('Y', strtotime($holiday->date));
                            // Map type to badge class
                            $badgeClass = match ($holiday->type) {
                                'national'  => 'bg-primary',
                                'religion' => 'bg-success',
                                'public'    => 'bg-info',
                                default     => 'bg-secondary',
                            };
                        ?>
                        <tr>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= esc($holiday->name) ?></div>
                            </td>
                            <td class="px-4 py-2"><?= esc($dateFormatted) ?></td>
                            <td class="px-4 py-2"><?= esc($year) ?></td>
                            <td class="px-4 py-2">
                                <span class="badge <?= $badgeClass ?>"><?= esc(ucfirst($holiday->type)) ?></span>
                            </td>
                            <td class="px-4 py-2"><?= esc($holiday->description) ?></td>
                            <td class="px-4 py-2 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="#"
                                            hx-get="<?= url_to('edit-holiday', $holiday->hash_id ) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#"
                                            hx-get="<?= url_to('delete-holiday', $holiday->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                            <p>No holidays found. Click "Add" to create one.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            </table>
        </div>
    </div>
</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<style>
    .line-input-group {
        display: flex;
        align-items: center;
        border-bottom: 1px solid #dee2e6;
        transition: border-color 0.15s ease-in-out;
    }

    .line-input-group:focus-within {
        border-color: var(--bs-primary);
    }

    .line-input-group i[data-lucide],
    .line-input-group .lucide {
        color: #6c757d;
        /* text-secondary */
        margin-right: 0.75rem;
    }

    .line-input-group .form-control,
    .line-input-group .form-select {
        border: none;
        box-shadow: none;
        padding-left: 0;
        padding-right: 0;
        background-color: transparent;
    }
</style>

<script>
    lucide.createIcons();

    $(document).ready(function() {

        // --- DataTable Initialization for Document Types ---
        const documentTypesTable = $('#document-types-table').DataTable({
            "searching": true,
            "dom": 'lrtip', // Hides the default search box, we have a custom one
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false, // Disable sorting on the 'Actions' column
                "targets": 2
            }]
        });

        // --- Real-time search ---
        $('#document-search-filter').on('keyup', function() {
            documentTypesTable.search(this.value).draw();
        });
    });
</script>

<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        // --- DataTable Initialization for Company Types ---
        const leaveTypesTable = $('#leave-types-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false,
                "targets": 4
            }]
        });
        const workSettingsTable = $('#work-settings-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false,
                "targets": 4
            }]
        });
        const companyDocumentsTable = $('#company-documents-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false,
                "targets": 3 
            }],
            language: {
                "emptyTable": "No documents found"
            }
        });
        const companyBanksTable = $('#company-banks-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false,
                "targets": 3
            }]
        });

        const filterToggleButton = $('#filter-toggle-button');
        const filterPanel = $('#filter-panel');
        const clearButton = $('#clear-filters-button');

        $('#search-filter').on('keyup', function() {
            leaveTypesTable.search(this.value).draw();
        });
        $('#work-search-filter').on('keyup', function() {
            workSettingsTable.search(this.value).draw();
        });
        $('#company-documents-search').on('keyup', function() {
            companyDocumentsTable.search(this.value).draw();
        });

        // --- DataTable Initialization for Holidays Table ---
        const holidaysTable = $('#holidays-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false,
                "targets": 5   // actions column (now index 5)
            }]
        });

        // --- Real-time search for holidays ---
        $('#search-holidays').on('keyup', function() {
            holidaysTable.search(this.value).draw();
        });

        // --- Holidays filter functionality ---
        const holidaysFilterToggleButton = $('#holidays-filter-toggle-button');
        const holidaysFilterPanel = $('#holidays-filter-panel');
        const holidaysClearButton = $('#holidays-clear-filters-button');

        // Year filter – column index 2
        $('#holidays-year-filter').on('change', function() {
            holidaysTable.column(2).search(this.value).draw();
        });

        // Type filter – column index 3
        $('#holidays-type-filter').on('change', function() {
            holidaysTable.column(3).search(this.value).draw();
        });

        // Start month filter – column index 1 (Date column)
        $('#holidays-start-month-filter').on('change', function() {
            if (this.value === '') {
                holidaysTable.column(1).search('').draw();
            } else {
                // Search for month name inside the formatted date (e.g., "January")
                holidaysTable.column(1).search(this.value, true, false).draw();
            }
        });

        // Specific date filter using Flatpickr
        let holidaysSpecificDate = null;

        // Custom search function for exact date match (ignores time)
        $.fn.dataTable.ext.search.push(function(settings, data) {
            if (settings.nTable.id !== 'holidays-table') return true;
            if (!holidaysSpecificDate) return true;

            // data[1] contains the formatted date string, e.g. "January 1, 2025"
            const rowDate = new Date(data[1]);
            const selectedDate = new Date(holidaysSpecificDate);

            // Compare year, month, day (ignore time)
            return rowDate.toDateString() === selectedDate.toDateString();
        });

        // Initialize Flatpickr for specific date filter
        const specificDatePicker = flatpickr("#holidays-specific-date-filter", {
            dateFormat: "F j, Y",
            onChange: function(selectedDates, dateStr, instance) {
                holidaysSpecificDate = selectedDates.length ? selectedDates[0] : null;
                holidaysTable.draw();
            }
        });

        // Toggle filter panel
        const toggleHolidaysFilterPanel = (panel) => {
            panel.toggleClass('d-none');
        };

        holidaysFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleHolidaysFilterPanel(holidaysFilterPanel);
        });

        // Clear all filters
        holidaysClearButton.on('click', function() {
            $('#search-holidays').val('');
            $('#holidays-year-filter').val('');
            $('#holidays-type-filter').val('');
            $('#holidays-start-month-filter').val('');
            // If your HTML still contains an end-month dropdown, clear it (optional)
            // $('#holidays-end-month-filter').val('');
            specificDatePicker.clear();
            holidaysSpecificDate = null;
            holidaysTable.search('').columns().search('').draw();
            holidaysTable.draw();
            toggleHolidaysFilterPanel(holidaysFilterPanel);
        });

        $('#company-banks-search').on('keyup', function() {
            companyBanksTable.search(this.value).draw();
        });
        $('#is-paid-filter').on('change', function() {
            leaveTypesTable.column(3).search(this.value).draw();
        });

        $('#applicable-gender-filter').on('change', function() {
            leaveTypesTable.column(0).search(this.value).draw();
        });

        $('#max-days-filter').on('change', function() {
            let value = this.value;
            if (value === '') {
                leaveTypesTable.column(2).search('').draw();
            } else {
                let [min, max] = value.split('-');
                min = parseInt(min);
                max = max === '+' ? Infinity : parseInt(max);
                leaveTypesTable.column(2).search(function(value) {
                    let days = parseInt(value);
                    return days >= min && (max === Infinity || days <= max);
                }, true, false).draw();
            }
        });

        const toggleFilterPanel = (panel) => {
            panel.toggleClass('d-none');
        };

        filterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(filterPanel);
        });

        clearButton.on('click', function() {
            $('#search-filter').val('');
            $('#is-paid-filter').val('');
            $('#applicable-gender-filter').val('');
            leaveTypesTable.search('').columns().search('').draw();
            toggleFilterPanel(filterPanel);
        });

        $(window).on('click', function(event) {
            const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
            const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
            if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                toggleFilterPanel(filterPanel);
            }
        });
    });
</script>


<?php $this->endSection() ?>