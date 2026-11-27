(function () {
    'use strict';

    const container = document.getElementById('modals-container');
    const message = container?.dataset.successMessage?.trim();
    const toast = document.getElementById('successToast');
    const toastMessage = document.getElementById('toastMessage');

    if (!message || !toast || !toastMessage || !window.bootstrap?.Toast) return;

    toastMessage.textContent = message;
    toast.classList.remove('bg-danger');
    toast.classList.add('bg-success');
    window.bootstrap.Toast.getOrCreateInstance(toast).show();
})();
