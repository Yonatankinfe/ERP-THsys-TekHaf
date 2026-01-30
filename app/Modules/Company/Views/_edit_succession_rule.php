<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Succession Rule</h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
            </div>
            <form action="<?= site_url(ADMIN_AREA . '/settings/company/succession-rules/update/' . $successionRule->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Rule Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="rule_name" 
                                   value="<?= old('rule_name', $successionRule->rule_name) ?>" 
                                   placeholder="Enter succession rule name" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">From Position <span class="text-danger">*</span></label>
                            <select class="form-select" name="from_position_id" required>
                                <option value="">Select source position</option>
                                <?php foreach ($positions as $position): ?>
                                    <option value="<?= $position->id ?>" 
                                            <?= (old('from_position_id', $successionRule->from_position_id) == $position->id) ? 'selected' : '' ?>>
                                        <?= esc($position->title) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">To Position <span class="text-danger">*</span></label>
                            <select class="form-select" name="to_position_id" required>
                                <option value="">Select target position</option>
                                <?php foreach ($positions as $position): ?>
                                    <option value="<?= $position->id ?>" 
                                            <?= (old('to_position_id', $successionRule->to_position_id) == $position->id) ? 'selected' : '' ?>>
                                        <?= esc($position->title) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Minimum Years in Position</label>
                            <input type="number" class="form-control" name="minimum_years_in_position" 
                                   value="<?= old('minimum_years_in_position', $successionRule->minimum_years_in_position) ?>" 
                                   min="0" step="1" placeholder="e.g., 2">
                            <small class="form-text text-muted">Leave empty if no minimum required</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Minimum Performance Rating</label>
                            <input type="number" class="form-control" name="minimum_performance_rating" 
                                   value="<?= old('minimum_performance_rating', $successionRule->minimum_performance_rating) ?>" 
                                   min="0" max="5" step="0.1" placeholder="e.g., 3.5">
                            <small class="form-text text-muted">Scale: 0-5, leave empty if no minimum required</small>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" 
                                      placeholder="Enter rule description or requirements"><?= old('description', $successionRule->description) ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Succession Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function closeModal() {
    document.getElementById('modal-backdrop').remove();
    document.getElementById('modal').remove();
    document.body.classList.remove('modal-open');
}
</script>