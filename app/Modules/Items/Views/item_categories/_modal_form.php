<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="categoryModalLabel"><?= lang('Items.itemCategory') ?></h5>
            </div>

               <div>
                    <button
                        type="button"
                        class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
            <form action="<?= $adminLink . 'save' ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="category_id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="category_name" class="form-label"><?= lang('Items.name') ?></label>
                        <input type="text"
                               name="name"
                               id="category_name"
                               class="form-control"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="category_description" class="form-label"><?= lang('Items.description') ?></label>
                        <textarea name="description" id="category_description" class="form-control" rows="3"></textarea>
                    </div>
                </div> 
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Items.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var categoryModal = document.getElementById('categoryModal');
        if (!categoryModal) {
            return;
        }

        categoryModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) {
                document.getElementById('category_id').value = '';
                document.getElementById('category_name').value = '';
                document.getElementById('category_description').value = '';
                document.getElementById('categoryModalLabel').textContent = '<?= esc(lang('Items.newCategory')) ?>';
                return;
            }

            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');
            var description = button.getAttribute('data-description');

            document.getElementById('category_id').value = id || '';
            document.getElementById('category_name').value = name || '';
            document.getElementById('category_description').value = description || '';
            document.getElementById('categoryModalLabel').textContent = id
                ? '<?= esc(lang('Items.editCategory')) ?>'
                : '<?= esc(lang('Items.newCategory')) ?>';
        });
    });
</script>
