<?php 
use Bonfire\Users\Models\UserModel;
use App\Modules\Jobs\Models\JobsModel;

$JobsModel = new JobsModel();
$userModel = new UserModel();
?>


<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-lg">
    <form id="rejectForm" method="post" action="<?= $adminLink . 'shortlist/' . esc($applicant["hash_id"]) . '/' . esc($job->hash_id) ?>">      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="hireModalLabel">Confirm shortlist</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
        </div>
        <div class="modal-body p-4">
          <div class="text-center mb-4">
            <h2 class="fs-4 fw-bold text-dark mb-1">
              <?= esc($applicant['first_name'] . ' ' . $applicant['father_name'] . ' ' . $applicant['grand_father_name']) ?>
            </h2>
            <p class="text-muted">Are you sure you want to shortlist this applicant?</p>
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

            <div class="mb-4">
              <h3 class="fs-6 fw-semibold text-dark mb-2 border-bottom pb-2">
                <i data-lucide="check-circle" class="me-2 icon-sm text-primary"></i><?= lang('Jobs.skills') ?>
              </h3>
              <div class="d-flex flex-wrap gap-2">
                <?php
                $Skills = is_string($applicant['skills']) ? explode(',', $applicant['skills']) : (array) $applicant['skills'];
                ?>
                <?php if (!empty($Skills) && is_array($Skills)): ?>
                  <?php foreach ($Skills as $skill): ?>
                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis fw-medium px-3 py-1">
                      <?= esc(trim($skill)) ?>
                    </span>
                  <?php endforeach; ?>
                <?php else: ?>
                  <span class="text-muted small">No skills added</span>
                <?php endif; ?>
              </div>
            </div>

            <div class="mb-4">
              <h3 class="fs-6 fw-semibold text-dark mb-2 border-bottom pb-2">
                <i data-lucide="briefcase" class="me-2 icon-sm text-primary"></i><?= lang('Jobs.workExperience') ?>
              </h3>
              <?php if (!empty($workExperiences)): ?>
                <?php foreach ($workExperiences as $experience): ?>
                  <div class="d-flex align-items-start py-2">
                    <i data-lucide="corner-down-right" class="me-2 text-muted flex-shrink-0"></i>
                    <div class="flex-grow-1">
                      <h4 class="fs-6 fw-bold mb-0"><?= esc($experience['role']) ?></h4>
                      <p class="text-muted mb-0 small"><?= esc($experience['institution']) ?></p>
                      <small class="text-muted">
                        <?= $experience['start_date'] ? date('M Y', strtotime($experience['start_date'])) : 'Unknown' ?> -
                        <?= $experience['end_date'] ? date('M Y', strtotime($experience['end_date'])) : 'Present' ?>
                      </small>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="text-muted small">No work experience available</div>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <h3 class="fs-6 fw-semibold text-dark mb-2 border-bottom pb-2">
                <i data-lucide="graduation-cap" class="me-2 icon-sm text-primary"></i><?= lang('Jobs.education') ?>
              </h3>
              <?php if (!empty($educationHistory)): ?>
                <?php foreach ($educationHistory as $education): ?>
                  <div class="d-flex align-items-start py-2">
                    <i data-lucide="corner-down-right" class="me-2 text-muted flex-shrink-0"></i>
                    <div class="flex-grow-1">
                      <h4 class="fs-6 fw-bold mb-0"><?= esc(ucwords(str_replace('_', ' ', $education['degree_name']))) ?></h4>
                      <p class="text-muted mb-0 small"><?= esc($education['field_of_study']) ?></p>
                      <p class="text-muted mb-0 small"><?= esc($education['institution']) ?></p>
                      <small class="text-muted">
                        <?= $education['start_date'] ? date('M Y', strtotime($education['start_date'])) : 'Unknown' ?> -
                        <?= $education['end_date'] ? date('M Y', strtotime($education['end_date'])) : 'Present' ?>
                        <?= isset($education['cgpa']) ? ' | CGPA: ' . esc($education['cgpa']) : '' ?>
                      </small>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="text-muted small">No education history available</div>
              <?php endif; ?>
            </div>

            <div>
              <h3 class="fs-6 fw-semibold text-dark mb-2 border-bottom pb-2">
                <i data-lucide="history" class="me-2 icon-sm text-primary"></i><?= lang('Jobs.history') ?>
              </h3>
              <?php if (!empty($applications)): ?>
                <div class="accordion accordion-flush" id="applicationHistoryAccordion">
                  <?php foreach ($applications as $index => $application): ?>
                    <?php
                    $accordionId = 'application-' . ($application->id);
                    $status = strtolower($application->status ?? 'pending');
                    $statusIcon = 'bi-arrow-repeat';
                    $statusIconColor = 'text-primary';
                    $statusBadgeClass = 'bg-primary-subtle text-primary-emphasis';
                    switch ($status) {
                      case 'hired':
                      case 'accepted':
                        $statusIcon = 'bi-check-circle-fill';
                        $statusIconColor = 'text-success';
                        $statusBadgeClass = 'bg-success-subtle text-success-emphasis';
                        break;
                      case 'interviewing':
                      case 'shortlisted':
                        $statusIcon = 'bi-chat-dots-fill';
                        $statusIconColor = 'text-info';
                        $statusBadgeClass = 'bg-info-subtle text-info-emphasis';
                        break;
                      case 'rejected':
                      case 'withdrawn':
                        $statusIcon = 'bi-x-circle-fill';
                        $statusIconColor = 'text-danger';
                        $statusBadgeClass = 'bg-danger-subtle text-danger-emphasis';
                        break;
                    }
                    ?>
                    <div class="accordion-item bg-transparent border-0 mb-2">
                      <h2 class="accordion-header" id="heading-<?= $accordionId ?>">
                        <button class="accordion-button collapsed rounded-3 bg-white shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $accordionId ?>" aria-expanded="false" aria-controls="collapse-<?= $accordionId ?>">
                          <div class="d-flex flex-wrap w-100 align-items-center">
                            <div class="me-3">
                              <span class="text-muted small"><?= $JobsModel->getJobTitleById($application->job_id) ?></span>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                              <span class="badge rounded-pill <?= $statusBadgeClass ?> fw-medium py-1 px-2 me-2">
                                <?= esc(ucfirst($application->status)) ?>
                              </span>
                              <i class="bi bi-calendar-check text-muted small me-1"></i>
                              <span class="text-muted small">
                                <?= $application->applied_at ? date('d M Y', strtotime($application->applied_at)) : '' ?>
                              </span>
                            </div>
                          </div>
                        </button>
                      </h2>
                      <div id="collapse-<?= $accordionId ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?= $accordionId ?>" data-bs-parent="#applicationHistoryAccordion">
                        <div class="accordion-body bg-white rounded-bottom border border-top-0 p-3">
                          <p class="text-muted small mb-0"><?= nl2br(esc($application->application_letter)) ?></p>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="text-center p-4 bg-white rounded-3">
                  <i class="bi bi-folder-x fs-1 text-muted mb-3"></i>
                  <p class="mb-0 text-muted small">Haven't applied to any jobs yet.</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary rounded-pill" id="confirmApprovalBtn" onclick="document.getElementById('rejectForm').submit()">Yes, Shortlist</button>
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