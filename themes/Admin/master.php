<!doctype html>
<html lang="<?= service('request')->getLocale() ?>">
<head>

<?= $viewMeta->render('meta') ?>
<?= $viewMeta->render('title') ?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">    
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.bootstrap5.min.css"/>

<?= asset_link('admin/css/admin.css', 'css') ?>
<?= asset_link('other/components/font-awesome/css/all.css', 'css') ?>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.css" rel="stylesheet">

<?= $this->renderSection('styles') ?>
<?= $viewMeta->render('style') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.js"></script>

<!-- <script src="https://cdn.jsdelivr.net/npm/libphonenumber-js@1.10.10/bundle/libphonenumber-js.min.js"></script> -->
<?= asset_link('admin/libphonenumber/libphonenumber-js.min.js', 'js') ?>
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> -->
<?= asset_link('admin/flatpickr/flatpickr.min.css', 'css') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tom-select/2.4.3/css/tom-select.bootstrap5.min.css" integrity="sha512-gKMzEZw+6phm9jAZ9p9x0MdnT2I8U+cv68/UFA0y/RhG4zh2OKSCW4jkjGTzSXvS9oxxKzJD1Om9VD6xKf8y0A==" crossorigin="anonymous" referrerpolicy="no-referrer" />      

<script src="https://cdnjs.cloudflare.com/ajax/libs/tom-select/2.4.3/js/tom-select.complete.js" integrity="sha512-cv8SyZZkoW3eB3rWs0JsM/wNxKZe59+tMN8ewVIu24I1EAeBOT6lqkdty/iMxo3OJGvrFRYIrrGwM5BJqAXsYw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>  

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?= asset_link('admin/flatpickr/flatpickr.js', 'js') ?>
<?= asset_link('admin/js/htmx.min.js', 'js') ?>
<?= asset_link('admin/js/idiomorph-ext.min.js', 'js') ?>
<?= asset_link('admin/js/_hyperscript.min.js', 'js') ?>

<script>

// general config
htmx.config.useTemplateFragments = false;
htmx.onLoad(function (content) {

// Invoices and related
const sortables = content.querySelectorAll('.sortable');

if (sortables.length) {

    for (let i = 0; i < sortables.length; i++) {

        const sortable = sortables[i];

        new Sortable(sortable, {

            handle: '.cursor-move',
            animation: 150,
            ghostClass: 'bg-yellow-lt'

        });

    }
}


    document.body.addEventListener("closeModal", function (ev) {
    closeModal();

    });
});

function closeModal() {

    const container = document.getElementById("modals-container");
    const backdrop = document.getElementById("modal-backdrop");
    const modal = document.getElementById("modal");

    if (modal) {
    modal.classList.remove("show");
    }

    if (backdrop) {
    backdrop.classList.remove("show");
    }

    setTimeout(function () {

    if (container) {
        container.innerHTML = "";    }

    }, 200);
}

</script>
<script>

document.addEventListener("DOMContentLoaded", function () {
    // Toggle angle icons for collapsible groups
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach((link) => {

    link.addEventListener("click", function () {
        const icon = this.querySelector(".float-end");

        if (icon) {
        icon.classList.toggle("fa-angle-down");
        icon.classList.toggle("fa-angle-up");
        }
    });

    });

});
</script>
</head>

<body hx-ext="morph">
<aside id="alerts-wrapper">
{alerts}
</aside>

<!-- Toast Container (add near end of body, before closing </body>) -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
<div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
        <div class="toast-body" id="toastMessage">
            <!-- Message will be inserted here -->
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>

</div>
</div>

<?php if (site_offline()) : ?>

<div class="alert alert-secondary alert-offline">

<?= lang('Bonfire.offlineNotice') ?>

    <a href="<?= site_url(ADMIN_AREA . '/settings/general') ?>"><?= lang('Bonfire.here') ?></a>.

</div>

<?php endif ?>

<div class="main <?= site_offline() ? 'offline' : '' ?>" x-data="{open: (window.innerWidth >= 576)}">
<div class="h-100 d-flex align-items-stretch">
    <nav id="sidebars" class="sidebar" x-bind:class="{ 'collapsed': ! open }">
        <div class="sidebar-wrap h-100 position-relative">

            <x-sidebar />
            <div class="nav-item position-absolute bottom-0 w-100">
                <a href="#" class="nav-link sidebar-toggle" @click="open = !open">
                    <i class="fas fa-angle-double-left"></i>

                    <span><?= lang('Bonfire.collapseSidebar') ?></span>

                </a>

            </div>

        </div>

    </nav>
<main class="ms-sm-auto flex-grow-1" style="overflow: auto">
<?= $this->include('_header') ?>
<div class="px-2 px-md-4" style="margin-top: -48px; padding-top: 48px;">
<?= $this->renderSection('main') ?>
</div>
</main>
</div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>

<!-- Alpine Core -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.14.8/cdn.min.js"></script>

<!-- <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script> -->
<?= asset_link('admin/datatables/dataTables.min.js', 'js') ?>
<!-- <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script> -->
<?= asset_link('admin/datatables/dataTables.bootstrap5.min.js', 'js') ?>
<script src="https://unpkg.com/lucide@latest"></script>

<?= asset_link('admin/datatables/dataTables.responsive.min.js', 'js') ?>
<?= asset_link('admin/datatables/responsive.bootstrap5.min.js', 'js') ?>
<?= asset_link('admin/datatables/dataTables.buttons.min.js', 'js') ?>
<?= asset_link('admin/datatables/buttons.bootstrap5.min.js', 'js') ?>
<?= asset_link('admin/datatables/jszip.min.js', 'js') ?>
<?= asset_link('admin/datatables/buttons.html5.min.js', 'js') ?>
<?= asset_link('admin/datatables/buttons.print.min.js', 'js') ?>
<?= asset_link('admin/alpinejs/alpinejs.min.js', 'js') ?>
<?= asset_link('admin/js/admin.js', 'js') ?>

<div id="modals-container"></div>
<div id="quickview-container"></div>

<?= $this->renderSection('scripts') ?>
<?= $viewMeta->render('script') ?>
<?= $viewMeta->render('rawScripts') ?>

<script>
if (window.lucide && typeof lucide.createIcons === 'function') {
lucide.createIcons();
}
</script>

</body>
</html>