<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-lg">
    <form id="hireForm" method="post" action="<?= site_url('admin/users/hire/' . esc($applicant["hash_id"]) . '/' . esc($job->hash_id))?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="hireModalLabel">Confirm Hiring</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
        </div>
        <div class="modal-body p-4">
          <div class="text-center mb-4">
            <h2 class="fs-4 fw-bold text-dark mb-1">
              <?= esc($applicant['first_name'] . ' ' . $applicant['father_name'] . ' ' . $applicant['grand_father_name']) ?>
            </h2>
            <p class="text-muted">Are you sure you want to hire this applicant?</p>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="card bg-light-subtle shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                  <div class="p-2 bg-success-subtle text-success rounded-circle me-3 flex-shrink-0">
                    <i data-lucide="briefcase" class="icon-lg"></i>
                  </div>
                  <div>
                    <h5 class="text-muted mb-0"><?= lang('Jobs.totalWorkExperience') ?></h5>
                    <h5 class="fs-5 text-dark mb-0 fw-semibold">
                      <?= !empty($applicant['total_work_experience_years']) ? $applicant['total_work_experience_years'] : '0 '; ?>
                      Years
                    </h5>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card bg-light-subtle shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                  <div class="p-2 bg-success-subtle text-success rounded-circle me-3 flex-shrink-0">
                    <i data-lucide="graduation-cap" class="icon-lg"></i>
                  </div>
                  <div>
                    <h5 class="text-muted mb-0"><?= lang('Jobs.education') ?></h5>
                    <h5 class="fs-5 text-dark mb-0 fw-semibold">
                      <?= esc(ucwords(str_replace('_', ' ', $applicant['highest_degree_name']))) ?>
                    </h5>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-light p-4 rounded-3 mb-4">
            <div class="row g-4 mb-4">
              <div class="col-md-6">
                <h3 class="fs-6 fw-semibold text-dark mb-2 border-bottom pb-2">
                  <i data-lucide="user" class="me-2 icon-sm text-primary"></i><?= lang('Jobs.personalInformation') ?>
                </h3>
                <div class="row gy-2 small">
                  <div class="col-5 text-muted"><?= lang('Jobs.fullName') ?>:</div>
                  <div class="col-7 text-dark fw-medium">
                    <?= esc($applicant['first_name'] . ' ' . $applicant['father_name'] . ' ' . $applicant['grand_father_name']) ?>
                  </div>
                  <div class="col-5 text-muted"><?= lang('Jobs.dateOfBirth') ?>:</div>
                  <div class="col-7 text-dark fw-medium"><?= esc($applicant['date_of_birth']) ?></div>
                      <div class="col-5 text-muted"><?= lang('Jobs.gender') ?>:</div>
                  <div class="col-7 text-dark fw-medium"><?= esc(ucfirst($applicant['gender'])) ?></div>
                </div>
              </div>
              <div class="col-md-6">
                <h3 class="fs-6 fw-semibold text-dark mb-2 border-bottom pb-2">
                  <i data-lucide="phone" class="me-2 icon-sm text-primary"></i><?= lang('Jobs.contactDetails') ?>
                </h3>
                <div class="row gy-2 small">
                  <div class="col-5 text-muted"><?= lang('Jobs.emailAddress') ?>:</div>
                  <div class="col-7 text-dark fw-medium"><?= esc($applicant['email']) ?></div>
                  <div class="col-5 text-muted"><?= lang('Jobs.phoneNumber') ?>:</div>
                  <div class="col-7 text-dark fw-medium">+251 <?= esc($applicant['phone_number']) ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
       <div class="modal-footer">
          <button type="submit" class="btn btn-primary rounded-pill">Yes, Hire</button>
          <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>