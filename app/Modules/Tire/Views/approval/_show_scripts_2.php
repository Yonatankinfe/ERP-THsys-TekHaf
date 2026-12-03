<script>
(() => {
    const source = document.getElementById('ta-source');
    if (!source) return;
    const available = document.querySelector('.ta-source-tire');
    const donor = document.querySelector('.ta-donor-tire');
    const canibal = document.querySelectorAll('.ta-cannibalize');
    const rotation = document.querySelector('.ta-rotation');
    const availableSelect = document.getElementById('ta-tire');
    const donorSelect = document.getElementById('ta-donor');
    const targetVehicle = document.getElementById('ta-target-vehicle');
    const targetPosition = document.getElementById('ta-target-position');
    const canibalReason = document.getElementById('ta-cannibalize-reason');
    const sourceOdo = document.getElementById('ta-source-odo');
    const donorCondition = document.getElementById('ta-donor-condition');
    const returnDate = document.getElementById('ta-return-date');
    const partPrice = document.getElementById('ta-part-price');
    const mechanic = document.getElementById('ta-mechanic');
    if (mechanic && window.TomSelect && !mechanic.tomselect) {
        const mechanicOptions = Array.from(mechanic.options)
            .filter((option) => option.value !== '')
            .map((option) => ({value: option.value, text: option.textContent.trim()}));
        new TomSelect(mechanic, {
            create: false,
            allowEmptyOption: true,
            closeAfterSelect: true,
            dropdownParent: 'body',
            dropdownClass: 'ta-final-approval-dropdown',
            maxOptions: null,
            options: mechanicOptions,
            items: mechanic.value ? [mechanic.value] : [],
            placeholder: mechanic.dataset.tomSelectPlaceholder || 'Search mechanics',
            searchField: ['text'],
            onDropdownOpen: function () {
                this.dropdown.style.zIndex = '2000';
                this.positionDropdown();
            },
        });
    }
    const sync = () => {
        const value = source.value;
        available.classList.toggle('ta-hidden', !['NEW', 'RETREAD', 'INVENTORY'].includes(value));
        donor.classList.toggle('ta-hidden', value !== 'CANNIBALIZE');
        canibal.forEach((el) => el.classList.toggle('ta-hidden', value !== 'CANNIBALIZE'));
        rotation.classList.toggle('ta-hidden', value !== 'ROTATE');
        availableSelect.required = ['NEW', 'RETREAD', 'INVENTORY'].includes(value);
        donorSelect.required = value === 'CANNIBALIZE';
        availableSelect.disabled = !availableSelect.required;
        donorSelect.disabled = !donorSelect.required;
        canibalReason.required = sourceOdo.required = donorCondition.required = returnDate.required = partPrice.required = value === 'CANNIBALIZE';
        targetVehicle.required = targetPosition.required = value === 'ROTATE';
        targetVehicle.disabled = targetPosition.disabled = value !== 'ROTATE';
        mechanic.required = true;
    };
    source.addEventListener('change', sync);
    sync();
})();
document.getElementById('ta-approve-confirm-modal')?.addEventListener('show.bs.modal', (event) => {
    const form = document.getElementById('ta-approval-form');
    if (form && !form.reportValidity()) event.preventDefault();
});
document.getElementById('ta-approval-form')?.addEventListener('submit', () => {
    const button = document.querySelector('[data-approval-submit]');
    if (!button) return;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Approving…';
});
</script>
