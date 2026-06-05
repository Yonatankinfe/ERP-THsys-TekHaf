<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="fs-3 mb-3 mb-md-0"><?= lang('Hr.recruitment') ?></h2>
        </div>
    </div>
</x-page-head>



<x-admin-box>

<div class="col-md-16 py-4">
    <div class="position-relative">
        <!-- Main filter bar -->
        <div class="d-flex justify-content-end">
            <!-- Combined Search Input with Integrated Filter Button -->
            <div class="position-relative w-100 w-sm-50 w-lg-40">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search by name, skill, etc...">
                    <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Hidden Filter Panel -->
        <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
            <div class="card shadow-lg">
                <div class="card-body p-4">
  
                    <div class="row g-3">
                        
                        <!-- Experience Filter -->
                        <div class="col-md-6">
                            <label for="experience-filter" class="form-label"><?= lang('Hr.experience') ?></label>
                            <select id="experience-filter" class="form-select">
                                <option value=""><?= lang('Hr.any') ?></option>
                                <option value="0-2"><?= lang('Hr.experienceYears.0-2') ?></option>
                                <option value="3-5"><?= lang('Hr.experienceYears.3-5') ?></option>
                                <option value="6-10"><?= lang('Hr.experienceYears.6-10') ?></option>
                                <option value="10+"><?= lang('Hr.experienceYears.10+') ?></option>
                            </select>
                        </div>
                        <!-- Education Filter -->
                        <div class="col-md-6">
                            <label for="education-filter" class="form-label">Education</label>
                            <select id="education-filter" class="form-select">
                                <option value=""><?= lang('Hr.any') ?></option>
                                <option value="Certificate"><?= lang('Hr.educationLevels.certificate') ?></option>
                                <option value="Diploma"><?= lang('Hr.educationLevels.diploma') ?></option>
                                <option value="Advanced Diploma"><?= lang('Hr.educationLevels.advanced_diploma') ?></option>
                                <option value="Bachelor's Degree"><?= lang('Hr.educationLevels.bachelor') ?></option>
                                <option value="Master's Degree"><?= lang('Hr.educationLevels.master') ?></option>
                                <option value="Doctorate / PhD"><?= lang('Hr.educationLevels.phd') ?></option>
                                <option value="Professional Certification"><?= lang('Hr.educationLevels.professional_certification') ?></option>
                                <option value="Tvet Level I"><?= lang('Hr.educationLevels.tvet_i') ?></option>
                                <option value="Tvet Level II"><?= lang('Hr.educationLevels.tvet_ii') ?></option>
                                <option value="Tvet Level III"><?= lang('Hr.educationLevels.tvet_iii') ?></option>
                                <option value="Tvet Level IV"><?= lang('Hr.educationLevels.tvet_iv') ?></option>
                                <option value="Tvet Level V"><?= lang('Hr.educationLevels.tvet_v') ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 p-2">
                        <button id="clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFiltersButton') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-admin-box>

<x-admin-box>
        
    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="applicants-table">
            <thead>
                <tr>
                    <th class="px-3 py-2"><?= lang('Hr.applicant') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.ageExperience') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.education') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.createdAt') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody class="p-2">
                <?php if (!empty($applicants)): ?>
                    <?php foreach ($applicants as $applicant): ?>
                        <?php
                            $dataOfBirth = ($applicant['date_of_birth'] !== '0000-00-00' && $applicant['date_of_birth'] !== null && $applicant['date_of_birth'] !== '') 
                            ? date_diff(date_create($applicant['date_of_birth']), date_create('today'))->y 
                            : 'N/A';              
                            $fullName = esc($applicant['first_name'].' '.$applicant['father_name'].' '.$applicant['grand_father_name']);
                            $initials = substr($applicant['first_name'], 0, 1) . substr($applicant['father_name'], 0, 1);
                            $age = $dataOfBirth;
                        ?>
                        <tr>
                            <td class="px-3 py-2" >
                                <div class="d-flex align-items-center">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-medium bg-light text-secondary"
                                        style="width: 48px; height:48px; font-size:1.1rem; me-3"><?= $initials ?></div>
                                    <div>
                                        <div class="fw-bold px-2">
                                            <a class="text-dark" href="<?= $adminLink . 'show/' . esc($applicant['hash_id']) ?>">
                                                <?= $fullName ?>
                                            </a>
                                        </div>
                                        <div class="small text-muted px-2">
                                            <?= esc($applicant['email']) ?><br/>
                                            +251 <?= esc($applicant['phone_number']) ?>
                                        </div>
                                    </div>
                                </div>
                                    <span style="display: none;">
                                        <?= $applicant['username'] ?>
                                        <?= $applicant['skills'] ?>
                                        <?= $applicant['first_name'] ?>
                                        <?= $applicant['father_name'] ?>
                                        <?= $applicant['grand_father_name'] ?>
                                        <?= $applicant['deleted_at'] ?>
                                        <?= $applicant['updated_at'] ?>
                                    </span>
                            </td>
                            <td class="px-3 py-2" data-experience="<?= $applicant['total_work_experience_years'] ?>">
                                <div class="fw-medium"><?= $age ?> years</div>
                                <div class="small text-muted">
                                    <?= ($applicant['total_work_experience_years'] !== null) ? $applicant['total_work_experience_years'] : "N/B" ?> yrs experience
                                </div>
                            </td>
                            <td class="px-3 py-2"  data-experience="<?= $applicant['highest_degree_name'] ?>">
                                <div class="fw-medium"><?= esc(ucwords(str_replace('_', ' ', $applicant['highest_degree_name']))) ?></div>
                                <div class="small text-muted"><?= ($applicant['highest_degree_end_date'] !== null && $applicant['highest_degree_end_date'] !== '0000-00-00') 
                                    ? esc(date('M Y', strtotime($applicant['highest_degree_end_date']))) 
                                    : "N/B" ?></div>
                            </td>
                            <td class="px-3 py-2">
                                <div class="fw-medium"><?= (new DateTime($applicant['created_at']))->format('M j, Y') ?></div>
                                <div class="small text-muted"><?= (new DateTime($applicant['created_at']))->format('g:i a') ?></div>
                            </td>
                            <td class="">
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li class="text-first">
                                            <a href="<?= $adminLink . 'show/' . esc($applicant['hash_id']) ?>" class="dropdown-item"><?= lang('Hr.show') ?></a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
 
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>


<script>
        $(document).ready(function() {
            // --- DataTable Initialization ---
            const table = $('#applicants-table').DataTable({
            "searching": true,
            "dom": 'lrtip', 
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
            ],
        });



        // --- Get references to the DOM elements ---
        const filterToggleButton = $('#filter-toggle-button');
        const filterPanel = $('#filter-panel');
        const clearButton = $('#clear-filters-button');

        // --- Real-time search from the main search bar ---
       $('#search-filter').on('keyup', function() {
        table.search(this.value).draw();
        });

        $('#experience-filter').on('change', function() {
            const range = $(this).val();
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (!range) return true;
                    // Get the experience from the data-experience attribute
                    const experience = parseInt($(table.row(dataIndex).node()).find('td:eq(1)').attr('data-experience')) || 0;
                    if (range === '0-2') return experience >= 0 && experience <= 2;
                    if (range === '3-5') return experience >= 3 && experience <= 5;
                    if (range === '6-10') return experience >= 6 && experience <= 10;
                    if (range === '10+') return experience > 10;
                    return true;
                }
            );
            table.draw();
            $.fn.dataTable.ext.search.pop();
        });

        $('#education-filter').on('change', function() {
            let status = $(this).val();
            status = status.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
            table.column(2).search(status).draw();
        });

        // --- Function to toggle the filter panel's visibility ---
        const toggleFilterPanel = () => {
            filterPanel.toggleClass('d-none');
        };

        // --- Event Listeners for the Filter Panel ---
        filterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel();
        });

       
        $('#education-filter').on('change', function() {
            let status = $(this).val();
            status = status.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
            table.column(2).search(status).draw();
        });

          
        
        // --- Clear all filters and redraw the table ---
        clearButton.on('click', function() {
            $('#experience-filter').val('');
            $('#education-filter').val('');
            
            $.fn.dataTable.ext.search.length = 0;
            table.columns().search('').draw();

            toggleFilterPanel();
        });

        // --- Close the panel if clicking outside of it ---
        $(window).on('click', function(event) {
            if (!filterPanel.hasClass('d-none') && !filterPanel.is(event.target) && filterPanel.has(event.target).length === 0 && !filterToggleButton.is(event.target) && filterToggleButton.has(event.target).length === 0) {
                toggleFilterPanel();
            }
        });
    });
    </script>
<?php $this->endSection() ?>