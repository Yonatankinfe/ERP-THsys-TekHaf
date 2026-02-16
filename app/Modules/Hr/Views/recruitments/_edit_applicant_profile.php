<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.editProfile') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <form action="<?= $adminLink . 'applicantProfile/' . esc($applicant['hash_id']) ?>" method="post">
                <div class="modal-body">

                <!-- Gender -->
                    <div class="mb-3">
                        <label class=""><?= lang('Hr.gender') ?></label><br>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" 
                                id="genderMale" name="gender" value="Male"
                                <?= old('gender', isset($applicant['gender']) ? $applicant['gender'] : '') === 'male' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="genderMale"><?= lang('Hr.male') ?></label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" 
                                id="genderFemale" name="gender" value="Female"
                                <?= old('gender', isset($applicant['gender']) ? $applicant['gender'] : '') === 'female' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="genderFemale"><?= lang('Hr.female') ?></label>
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="mb-3">
                        <label for="date_of_birth" class=""><?= lang('Hr.dateOfBirth') ?></label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?= old('date_of_birth', isset($applicant['date_of_birth']) ? $applicant['date_of_birth'] : '') ?>">
                    </div>

                     <div class="mb-3">
                        <label for="address" class=""><?= lang('Hr.address') ?></label>
                        <input type="text" class="form-control" id="address" name="address" value="<?= old('address', isset($applicant['address']) ? $applicant['address'] : '') ?>">
                    </div>

                    <!-- Skills -->
                    <div class="col-md-12 mb-3">
                        <label for="skills" class=""><?= lang('Hr.skills') ?></label>
                        <div id="skillsContainer">
                            <?php
                            $skills = old('skills', isset($applicant['skills']) ? (is_array($applicant['skills']) ? $applicant['skills'] : array_filter(explode(',', $applicant['skills']), 'trim')) : ['']);
                            foreach ($skills as $index => $skill):
                            ?>
                                <div class="input-group d-flex align-items-center mb-2">
                                    <input type="text" class="form-control" name="skills[]" value="<?= esc(trim($skill)) ?>" placeholder="" >
                                    <?php if ($index > 0): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill ms-2 remove-skill-btn"><?= lang('Hr.remove') ?></button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" id="addSkillBtn" class="btn btn-outline-secondary btn-sm rounded-pill mt-2"><?= lang('Hr.addSkill') ?></button>
                    </div>

                    <!-- Language -->
                     
                    <div class="col-md-12 mb-3">
                        <label class="form-label"><?= lang('Hr.languages') ?></label>
                        <div id="languagesContainer">
                            <?php
                            // Parse languages from database or old input
                            $languages = old('languages.name', isset($applicant['language']) ? array_filter(explode(',', $applicant['language']), 'trim') : ['']);
                            foreach ($languages as $index => $language):
                                // Split each language entry into name and level (e.g., "English:Fluent" -> ["English", "Fluent"])
                                $languageParts = !empty($language) ? explode(':', $language) : ['', ''];
                                $languageName = $languageParts[0] ?? '';
                                $languageLevel = $languageParts[1] ?? '';
                            ?>
                                <div class="input-group mb-2">
                                    <select class="form-select" name="languages[name][]">
                                        <option value="" disabled <?= empty($languageName) ? 'selected' : '' ?>>Select language</option>
                                        <option value="English" <?= $languageName === 'English' ? 'selected' : '' ?>>English</option>
                                        <option value="Amharic" <?= $languageName === 'Amharic' ? 'selected' : '' ?>>Amharic</option>
                                        <option value="Spanish" <?= $languageName === 'Spanish' ? 'selected' : '' ?>>Spanish</option>
                                        <option value="French" <?= $languageName === 'French' ? 'selected' : '' ?>>French</option>
                                        <option value="German" <?= $languageName === 'German' ? 'selected' : '' ?>>German</option>
                                        <option value="Chinese" <?= $languageName === 'Chinese' ? 'selected' : '' ?>>Chinese</option>
                                    </select>
                                    <select class="form-select" name="languages[level][]">
                                        <option value="" disabled <?= empty($languageLevel) ? 'selected' : '' ?>>Select level</option>
                                        <option value="Beginner" <?= $languageLevel === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                                        <option value="Intermediate" <?= $languageLevel === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                        <option value="Advanced" <?= $languageLevel === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                                        <option value="Fluent" <?= $languageLevel === 'Fluent' ? 'selected' : '' ?>>Fluent</option>
                                        <option value="Native" <?= $languageLevel === 'Native' ? 'selected' : '' ?>>Native</option>
                                    </select>
                                    <?php if ($index > 0): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill ms-2 remove-language-btn"><?= lang('Hr.remove') ?></button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" id="addLanguageBtn" class="btn btn-outline-secondary btn-sm rounded-pill mt-2"><?= lang('Hr.addLanguage') ?></button>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Skills Handling
    document.getElementById('addSkillBtn').addEventListener('click', () => {
        const container = document.getElementById('skillsContainer');
        const newInputGroup = document.createElement('div');
        newInputGroup.className = 'input-group d-flex align-items-center mb-2';
        newInputGroup.innerHTML = `
            <input type="text" class="form-control" name="skills[]">
            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill ms-2 remove-skill-btn"><?= lang('Hr.remove') ?></button>
        `;
        container.appendChild(newInputGroup);
    });

    document.getElementById('skillsContainer').addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-skill-btn')) {
            const inputGroups = document.querySelectorAll('#skillsContainer .input-group');
            if (inputGroups.length > 1) { // Prevent removing the last skill input
                e.target.closest('.input-group').remove();
            }
        }
    });


    

      document.getElementById('addLanguageBtn').addEventListener('click', () => {
        const container = document.getElementById('languagesContainer');
        const newLanguageGroup = document.createElement('div');
        newLanguageGroup.className = 'input-group mb-2';
        newLanguageGroup.innerHTML = `
            <select class="form-select" name="languages[name][]">
                <option value="" disabled selected>Select language</option>
                <option value="English">English</option>
                <option value="Amharic">Amharic</option>
                <option value="Spanish">Spanish</option>
                <option value="French">French</option>
                <option value="German">German</option>
                <option value="Chinese">Chinese</option>
            </select>
            <select class="form-select" name="languages[level][]">
                <option value="" disabled selected>Select level</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Fluent">Fluent</option>
                <option value="Native">Native</option>
            </select>
            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill remove-language-btn"><?= lang('Hr.remove') ?></button>
        `;
        container.appendChild(newLanguageGroup);
    });

    document.getElementById('languagesContainer').addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-language-btn')) {
            e.target.closest('.input-group').remove();
        }
    });



    

    // Form validation before submission
    document.querySelector('form').addEventListener('submit', (e) => {
        const skills = document.querySelectorAll('input[name="skills[]"]');
        let hasValidSkill = false;
        skills.forEach(skill => {
            if (skill.value.trim() !== '') {
                hasValidSkill = true;
            }
        });
        if (!hasValidSkill) {
            e.preventDefault();
            alert('Please enter at least one valid skill.');
        }
    });
</script>
<script>
flatpickr("#date_of_birth", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>