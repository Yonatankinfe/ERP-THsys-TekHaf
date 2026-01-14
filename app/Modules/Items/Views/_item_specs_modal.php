<div class="modal fade" id="itemSpecsModal" tabindex="-1" aria-labelledby="itemSpecsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-0 pb-2">
                <div class="d-flex flex-column">
                    <h5 class="modal-title fw-semibold" id="itemSpecsModalLabel">
                        <i class="fas fa-sliders-h me-2 text-primary"></i>
                        <?= lang('Items.specifications') ?>
                    </h5>
   
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="itemSpecsBody">
                <p class="text-muted mb-0"><?= lang('Items.loadingSpecifications') ?></p>
            </div>
        </div>
    </div>
</div>

<style>
    #itemSpecsModal .specs-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #6c757d;
        border-bottom-color: #dee2e6;
        font-weight: 600;
    }

    #itemSpecsModal .specs-table tbody td {
        font-size: 0.82rem;
        color: #343a40;
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
        vertical-align: middle;
        border-top-color: #f1f3f5;
    }

    #itemSpecsModal .specs-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    #itemSpecsModal .specs-table {
        table-layout: fixed;
    }

    #itemSpecsModal .specs-table th:nth-child(1),
    #itemSpecsModal .specs-table td:nth-child(1) {
        width: 35%;
    }

    #itemSpecsModal .specs-table th:nth-child(2),
    #itemSpecsModal .specs-table td:nth-child(2) {
        width: 20%;
    }

    #itemSpecsModal .specs-table th:nth-child(3),
    #itemSpecsModal .specs-table td:nth-child(3) {
        width: 45%;
    }

    #itemSpecsModal .specs-table td:nth-child(3) input.form-control {
        width: 100%;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var specsModal = document.getElementById('itemSpecsModal');
        if (!specsModal) {
            return;
        }


        document.body.addEventListener('click', function (event) {
            var btn = event.target.closest('.js-item-specs-link');
            if (!btn) {
                return;
            }

            var itemId = btn.getAttribute('data-item-id');
            var categoryName = btn.getAttribute('data-category-name') || '';

            if (!itemId) {
                return;
            }


            var modal = new bootstrap.Modal(specsModal);
            modal.show();
        });
    });
</script>
