<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('ta-final-approve-modal');
    const form = document.getElementById('ta-final-approval-modal-form');
    const source = document.getElementById('ta-final-source');
    if (!modal || !form || !source) return;

    const availableWrap = modal.querySelector('.ta-source-tire');
    const donorWrap = modal.querySelector('.ta-donor-tire');
    const cannibalWraps = modal.querySelectorAll('.ta-cannibalize');
    const rotationWrap = modal.querySelector('.ta-rotation');
    const newWorkOrderWrap = modal.querySelector('.ta-new-work-order');
    const availableTire = document.getElementById('ta-final-tire');
    const donorTire = document.getElementById('ta-final-donor');
    const targetVehicle = document.getElementById('ta-final-target-vehicle');
    const targetPosition = document.getElementById('ta-final-target-position');
    const mechanic = document.getElementById('ta-final-mechanic');
    const cannibalInputs = modal.querySelectorAll('.ta-cannibalize input, .ta-cannibalize select, .ta-cannibalize textarea');

    if (mechanic && window.TomSelect && !mechanic.tomselect) {
        const mechanicOptions = Array.from(mechanic.options)
            .filter((option) => option.value !== '')
            .map((option) => ({value: option.value, text: option.textContent.trim()}));
        new TomSelect(mechanic, {
            create: false,
            allowEmptyOption: true,
            closeAfterSelect: true,
            dropdownParent: modal,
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

    const syncFields = () => {
        const value = source.value;
        const needsInventory = ['NEW', 'RETREAD', 'INVENTORY'].includes(value);
        const needsCannibal = value === 'CANNIBALIZE';
        const needsRotation = value === 'ROTATE';
        availableWrap.classList.toggle('ta-approval-hidden', !needsInventory);
        donorWrap.classList.toggle('ta-approval-hidden', !needsCannibal);
        cannibalWraps.forEach((wrap) => wrap.classList.toggle('ta-approval-hidden', !needsCannibal));
        rotationWrap.classList.toggle('ta-approval-hidden', !needsRotation);
        availableTire.disabled = !needsInventory;
        availableTire.required = needsInventory;
        donorTire.disabled = !needsCannibal;
        donorTire.required = needsCannibal;
        cannibalInputs.forEach((input) => { input.disabled = !needsCannibal; input.required = needsCannibal; });
        targetVehicle.disabled = !needsRotation;
        targetVehicle.required = needsRotation;
        targetPosition.disabled = !needsRotation;
        targetPosition.required = needsRotation;

        newWorkOrderWrap.classList.remove('ta-approval-hidden');
        mechanic.required = true;
    };
    source.addEventListener('change', syncFields);
    syncFields();

    form.addEventListener('submit', () => {
        const button = modal.querySelector('[data-final-approval-submit]');
        if (!button) return;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Approving…';
    });

    if (modal.dataset.openOnLoad === 'true' && window.bootstrap?.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modal).show();
    }
});
</script>
