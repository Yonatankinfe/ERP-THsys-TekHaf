<?php 
use Bonfire\Users\Models\UserModel;
use App\Modules\Hr\Models\JobsModel;

$JobsModel = new JobsModel();
$userModel = new UserModel();
?>


<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col pb-3">
            <a href="<?= site_url(ADMIN_AREA . '/hr/recruitments') ?>" class="back">← <?= lang('Hr.recruitment') ?></a>
            <h2> <?= $applicant['first_name'].' '.$applicant['father_name'].' '.$applicant['grand_father_name'] ?></h2>
        </div>
        
</x-page-head>
<div class="row">
  <div class="col-md-6 pb-4">
      <div class="card">
          <div class="card-body d-flex align-items-center">
              <div class="p-2 bg-success-subtle text-success rounded-circle me-4">
                <i data-lucide="briefcase"></i>
              </div>
              <div>
                  <h5 class="text-muted mb-1"><?= lang('Hr.totalWorkExperience') ?></h5>
                  <h5 class="fs-2 text-dark mb-0"><?= !empty($applicant['total_work_experience_years']) ? $applicant['total_work_experience_years'] : '0 '; ?> Years</h5>
              </div>
          </div>
      </div>
  </div>

  <div class="col-md-6 pb-4">
      <div class="card">
          <div class="card-body d-flex align-items-center">
              <div class="p-2 bg-success-subtle text-success rounded-circle me-4">
                   <i data-lucide="graduation-cap"></i>
              </div>
              <div>
                  <h5 class="text-muted mb-1"><?= lang('Hr.education') ?></h5>
                  <h5 class="fs-2  text-dark mb-0"><?= esc(ucwords(str_replace('_', ' ', $applicant['highest_degree_name']))) ?></h5>
              </div>
          </div>
      </div>
  </div>
</div>
<x-admin-box>
   <div class="col d-flex justify-content-between align-items-center pb-3">
        <h2 class="fs-3 text-dark mb-0"><?= lang('Hr.myProfile') ?></h2>
        
        <button class="btn btn-outline-primary d-flex align-items-center rounded-pill editprofile-btn"
            hx-get="<?= $adminLink . 'editApplicantProfile/' . esc($applicant['hash_id']) ?>"
            hx-target="#modals-container"
            hx-trigger="click"
            hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <i data-lucide="edit" class="me-2" style="width:16px;"></i>
            <?= lang('Hr.editProfile') ?>
        </button>
    </div>

   <div class="row g-4">
      <div class="col-12">
          <h3 class="fs-5 fw-semibold text-dark mb-3 border-bottom pb-2"><?= lang('Hr.personalInformation') ?></h3>
          <div class="row gy-3">
              <div class="col-sm-3 profile-info-label"><?= lang('Hr.fullName') ?></div>
              <div class="col-sm-9"><?= $applicant['first_name'].' '.$applicant['father_name'].' '.$applicant['grand_father_name'] ?></div>
              <div class="col-sm-3 profile-info-label"><?= lang('Hr.dateOfBirth') ?></div>
              <div class="col-sm-9"><?= $applicant['date_of_birth'] ?></div>
               <div class="col-sm-3 profile-info-label"><?= lang('Hr.gender') ?></div>
              <div class="col-sm-9"><?= esc(ucfirst($applicant['gender'])) ?></div>
          </div>
      </div>
      <div class="col-12">
          <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.contactDetails') ?></h3>
          <div class="row gy-3">
              <div class="col-sm-3 profile-info-label"><?= lang('Hr.address') ?></div>
              <div class="col-sm-9"><?= $applicant['address'] ?></div>
              <div class="col-sm-3 profile-info-label"><?= lang('Hr.emailAddress') ?></div>
              <div class="col-sm-9"><?= $applicant['email'] ?></div>
              <div class="col-sm-3 profile-info-label"><?= lang('Hr.phoneNumber') ?></div>
              <div class="col-sm-9">+251 <?= $applicant['phone_number'] ?></div>
          </div>
      </div>

    <div class="col-12">
    <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.skills') ?></h3>
    <div class="row gy-3">
        <div class="col-sm-3 profile-info-label"><?= lang('Hr.skills') ?></div>
        <div class="col-sm-9 d-flex flex-wrap gap-2">
            <?php
            // Convert skills string to array if necessary
            $Skills = is_string($applicant['skills']) ? explode(',', $applicant['skills']) : (array) $applicant['skills'];
            ?>
            <?php if (!empty($Skills) && is_array($Skills)): ?>
                <?php foreach ($Skills as $skill): ?>
                    <span class="badge fs-base fw-medium rounded-pill bg-primary-subtle text-primary-emphasis"><?= esc(trim($skill)) ?></span>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="badge bg-secondary bg-opacity-10 text-secondary fw-medium">No skills added</span>
            <?php endif; ?>
        </div>
    </div>
    <?php $language = $applicant['language']; ?>

    <?php if(!empty($language)): ?>
    <div class="col-12">
        <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.languages') ?></h3>
        <div class="row gy-3">
            <div class="col-sm-3 profile-info-label"><?= lang('Hr.languages') ?></div>
            <div class="col-sm-9 d-flex flex-column gap-2">
                <?php
                // Normalize $language to a string
                $languageString = '';
                if (is_array($language)) {
                    // Handle case where $language is an array (e.g., from form submission)
                    if (isset($language['name']) && isset($language['level'])) {
                        // Combine name and level arrays (e.g., from $this->request->getPost('languages'))
                        $languages = [];
                        foreach ($language['name'] as $index => $name) {
                            if (!empty($name) && !empty($language['level'][$index])) {
                                $languages[] = "{$name}:{$language['level'][$index]}";
                            }
                        }
                        $languageString = implode(',', $languages);
                    } elseif (!empty($language)) {
                        // Handle case where $language is an array of strings (e.g., ['Amharic:Native', 'English:Fluent'])
                        $languageString = implode(',', array_filter($language, 'trim'));
                    }
                } else {
                    // $language is already a string or null
                    $languageString = $language ?: '';
                }
                ?>
                <?php if ($languageString): ?>
                    <?php
                    // Parse the language string into an array
                    $languages = array_filter(explode(',', $languageString), 'trim');
                    if (!empty($languages)):
                        foreach ($languages as $lang):
                            // Split each language into name and level
                            $languageParts = explode(':', $lang);
                            $languageName = $languageParts[0] ?? 'Unknown';
                            $languageLevel = $languageParts[1] ?? 'Beginner';
                            // Map proficiency level to progress percentage
                            $progressValue = [
                                'Beginner' => 20,
                                'Intermediate' => 40,
                                'Advanced' => 60,
                                'Fluent' => 80,
                                'Native' => 100
                            ][$languageLevel] ?? 20;
                    ?>
                    <?= esc($languageName) ?><?= esc(' ')?> (<?= esc($languageLevel) ?>)
                        <div class="progress" role="progressbar" aria-label="Example 4px high" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="height: 4px">
                            <div class="progress" role="progressbar" aria-label="<?= esc($languageName) ?>" aria-valuenow="<?= $progressValue ?>" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
                                <div class="progress-bar bg-primary bg-opacity-75" style="width: <?= $progressValue ?>%;">
                                        <?= esc($languageLevel) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <?php endif; ?>
            <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>




<div class="col-12">
    <div class="col d-flex justify-content-between align-items-center pb-3">
        <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.workExperience') ?></h3>        
        
    </div>
    <?php if (!empty($workExperiences)): ?>
        <?php foreach ($workExperiences as $experience): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <!-- Icon Column -->
                <div class="col-auto text-primary">
                   <i data-lucide="briefcase"></i>
                </div>
                <!-- Description Column -->
                <div class="col">
                    <h4 class="fs-6 fw-bold mb-1"><?= esc($experience['role']) ?></h4>
                    <p class="text-muted mb-1"><?= esc($experience['institution']) ?></p>
                    <small class="text-muted">
                        <?= $experience['start_date'] ? date('M Y', strtotime($experience['start_date'])) : 'Unknown' ?> 
                        - 
                        <?= $experience['end_date'] ? date('M Y', strtotime($experience['end_date'])) : 'Present' ?>
                    </small>
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                        <div class="col p-2 px-2">
                            <button class="btn btn-sm btn-outline-primary rounded-pill"
                                hx-get="<?= $adminLink . 'edit_applicant_work_experience/'. esc($experience['hash_id']) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                            </button>

                            <button class="btn btn-sm btn-outline-danger rounded-pill"
                                hx-get="<?= $adminLink . 'remove_applicant_work_experience/' . esc($experience['hash_id']) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted">No work experience available</div>
    <?php endif; ?>
</div>

<div class="col-12">
    <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.education') ?></h3>
    <?php if (!empty($educationHistory)): ?>
        <?php foreach ($educationHistory as $education): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <!-- Icon Column -->
                <div class="col-auto text-primary">
                    <i data-lucide="graduation-cap"></i>
                </div>
                <!-- Description Column -->
                <div class="col">
                    <h4 class="fs-6 fw-bold mb-1"><?= esc(ucwords(str_replace('_', ' ', $education['degree_name']))) ?></h4>
                    <p class="text-muted mb-1"><?= esc($education['field_of_study']) ?></p>
                    <p class="text-muted mb-1"><?= esc($education['institution']) ?></p>
                    <small class="text-muted">
                        <?= $education['start_date'] ? date('M Y', strtotime($education['start_date'])) : 'Unknown' ?> 
                        - 
                        <?= $education['end_date'] ? date('M Y', strtotime($education['end_date'])) : 'Present' ?>
                        <?= isset($education['cgpa']) ? ' | CGPA: ' . esc($education['cgpa']) : '' ?>
                    </small>
                <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                    <div class="col p-2 px-2">
                        <button class="btn btn-sm btn-outline-primary rounded-pill"
                            hx-get="<?= $adminLink . 'edit_applicant_education/' . esc($education['hash_id']) ?>"                  
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                        >
                            <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                        </button>
                        <button class="btn btn-sm btn-outline-danger rounded-pill"
                            hx-get="<?= $adminLink . 'remove_applicant_education/' . esc($education['hash_id']) ?>"                  
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                        >
                            <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                        </button>
                    </div>
                <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted">No education history available</div>
    <?php endif; ?>
</div>
</div>
                                                   
</x-admin-box>

<x-admin-box>
            <h3 class="fs-5 fw-bold text-dark mb-4"><?= lang('Hr.history') ?></h3>

            <?php if (!empty($applications)): ?>
                <div class="accordion accordion-flush" id="applicationHistoryAccordion">
                    
                    <div class="position-relative" style=""> 
                        <?php foreach ($applications as $index => $application): ?>
                            <?php
                                // Unique ID for each accordion item
                                $accordionId = 'application-' . ($application->id);

                                // --- Dynamic Status Configuration ---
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

                            <div class="accordion-item bg-transparent">
                                <div class="position-absolute top-0 start-0 translate-middle" style="margin-top: 1.75rem;">
                                    <i class="bi <?= $statusIcon ?> <?= $statusIconColor ?> fs-4 bg-body px-1"></i>
                                </div>
                                <h2 class="accordion-header ps-4" id="heading-<?= $accordionId ?>">
                                    <button class="accordion-button collapsed rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $accordionId ?>" aria-expanded="false" aria-controls="collapse-<?= $accordionId ?>">
                                        <div class="d-flex flex-wrap w-100 align-items-center pe-2">
                                            <div class="flex-grow-1">
                                                <?php 
                                                    $jobTitle = $JobsModel->getJobTitleById($application->job_id);
                                                ?>
                                                <h4 class="fs-6 mb-0"><?= esc($jobTitle) ?></h4>
                                            </div>

                                            <div class="d-flex flex-column align-items-end ms-3">
                                                <span class="badge rounded-pill <?= $statusBadgeClass ?> py-1 px-2 mb-1"><?= esc(ucfirst($application->status)) ?></span>
                                                <div class="d-flex small text-muted gap-3">
                                                    <span><i class="bi bi-calendar-check"></i> <?= $application->applied_at ? date('d M Y', strtotime($application->applied_at)) : '' ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse-<?= $accordionId ?>" class="accordion-collapse collapse ps-4" aria-labelledby="heading-<?= $accordionId ?>" data-bs-parent="#applicationHistoryAccordion">
                                    <div class="accordion-body">
                                        <p class="text-muted"><?= nl2br(esc($application->application_letter)) ?></p>
                                        <!-- Display Exam/Interview Score -->
                                           <div class="mt-4">
                    <div class="mt-3 border rounded-3 p-4">

                        <h5 class="fs-6 fw-bold mb-4">Exam and Interview Results</h5>

                        <div class="row">
                            <div class="col-md-6 pe-md-4">
                                <h6 class="fw-bold d-flex align-items-center mb-3">
                                    <i class="bi bi-file-text me-2"></i>
                                    Exam Details
                                </h6>
                                
                                <?php if ($application->has_exam): ?>
                                    <dl class="mb-0">
                                        <div class="d-flex mb-2">
                                            <dt class="col-4 text-muted">Score</dt>
                                            <dd class="col-8 fw-semibold">
                                                <?= esc($application->exam_result) ?>%
                                            </dd>
                                        </div>
                                        <div class="d-flex mb-2">
                                            <dt class="col-4 text-muted">Date</dt>
                                            <dd class="col-8"><?= esc($application->exam_date) ?></dd>
                                        </div>
                                        <div class="d-flex">
                                            <dt class="col-4 text-muted">Remarks</dt>
                                            <dd class="col-8 fst-italic">"<?= esc($application->exam_remarks) ?>"</dd>
                                        </div>
                                    </dl>
                                <?php else: ?>
                                    <div class="p-3 bg-body-tertiary rounded-3 text-center">
                                        <p class="text-muted mb-2 small">No exam results recorded.</p>
                                        <button class="btn btn-sm btn-primary rounded-pill px-3"
                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/exam_result/' . esc($application->job_hash_id) . '/' . esc($applicant['hash_id'])) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <i class="bi bi-plus-lg"></i> <?= lang('Hr.addExam') ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 pt-4 pt-md-0 ps-md-4 mt-3 mt-md-0 border-top border-md-top-0 border-md-start">
                                <h6 class="fw-bold d-flex align-items-center mb-3">
                                    <i class="bi bi-person-workspace me-2"></i>
                                    Interview Details
                                </h6>

                                <?php if ($application->has_interview): ?>
                                    <dl class="mb-0">
                                        <div class="d-flex mb-2">
                                            <dt class="col-4 text-muted">Score</dt>
                                            <dd class="col-8 fw-semibold">
                                                <?= esc($application->interview_result) ?>%
                                            </dd>
                                        </div>
                                        <div class="d-flex mb-2">
                                            <dt class="col-4 text-muted">Interviewer</dt>
                                            <dd class="col-8"><?= esc($application->interview_interviewer) ?></dd>
                                        </div>
                                        <div class="d-flex mb-2">
                                            <dt class="col-4 text-muted">Date</dt>
                                            <dd class="col-8"><?= esc($application->interview_date) ?></dd>
                                        </div>
                                        <div class="d-flex mb-2">
                                            <dt class="col-4 text-muted">Salary Expect.</dt>
                                            <dd class="col-8"><?= esc($application->interview_expected_salary) ?></dd>
                                        </div>
                                        <div class="d-flex">
                                            <dt class="col-4 text-muted">Remarks</dt>
                                            <dd class="col-8 fst-italic">"<?= esc($application->interview_remarks) ?>"</dd>
                                        </div>
                                    </dl>
                                <?php else: ?>
                                    <div class="p-3 bg-body-tertiary rounded-3 text-center">
                                        <p class="text-muted mb-2 small">No interview results recorded.</p>
                                        <button class="btn btn-sm btn-primary rounded-pill px-3"
                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/interview_result/' . esc($application->job_hash_id) . '/' . esc($applicant['hash_id'])) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <i class="bi bi-plus-lg"></i> <?= lang('Hr.addInterview') ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total Score</span>
                            <span class="fw-bold fs-5 text-primary"><?= esc($application->total_score) ?>%</span>
                        </div>
                    </div>
                                <?php if ((auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')) && ($application->status == 'pending')): ?>
                                    <div class="col-auto actions">
                                        <button class="d-inline-flex align-items-center btn btn-outline-success px-4 g-2 py-2 rounded-pill request-ceo-btn"
                                            hx-get="<?= url_to('recruitments-shortlistapproval', esc($applicant['hash_id']), esc($application->job_hash_id)) ?>"                                    
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <?= lang('Hr.shortList') ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php else: ?>
        <div class="text-center p-5 bg-light rounded-3">
            <i class="bi bi-folder-x fs-1 text-muted mb-3"></i>
            <p class="mb-0 text-muted">Haven't applied to any jobs yet.</p>
        </div>
    <?php endif; ?>
       
</x-admin-box>

<!-- Modal Container for HTMX loaded modals -->
<div id="modals-container"></div>

<script>
function closeModal() {
    $('#modal').removeClass('show');
    $('#modal-backdrop').removeClass('show');
    setTimeout(function() {
        $('#modals-container').html('');
    }, 150);
}
</script>

<?php $this->endSection() ?>

     