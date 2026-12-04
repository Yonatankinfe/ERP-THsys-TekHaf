<script>
(() => {
    const disposition = document.getElementById('tx-disposition');
    const locationField = document.querySelector('.tx-location');
    const location = document.getElementById('tx-location');
    const form = document.getElementById('tx-execution-form');
    const lostNotes = document.getElementById('tx-disposition-notes');
    const accessoryFields = document.querySelector('.tx-accessory-fields');
    const submit = document.getElementById('tx-submit');
    if (!form) return;
    const sync = () => {
        const value = disposition?.value || '';
        const locationRequired = ['RETURN_TO_STORE', 'SEND_TO_REPAIR', 'SCRAP'].includes(value);
        locationField?.classList.toggle('tx-hidden', !locationRequired);
        if (location) location.required = locationRequired;
        const lost = value === 'LOST';
        document.querySelector('.tx-lost-reason')?.classList.toggle('tx-hidden', !lost);
        if (lostNotes) lostNotes.required = lost;
        accessoryFields?.classList.toggle('tx-hidden', value !== 'STRIP_ACCESSORY');
    };
    disposition?.addEventListener('change', sync);
    sync();
    let sending = false;
    form.addEventListener('submit', (event) => {
        if (sending) { event.preventDefault(); return; }
        if (!window.confirm('Save tire execution and complete the linked work order?')) { event.preventDefault(); return; }
        sending = true;
        if (submit) { submit.disabled = true; submit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Saving execution…'; }
    });
})();
</script>
