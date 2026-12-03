<script>
(() => {
    const source = document.getElementById('authorized-source');
    const target = document.getElementById('rotation-target');
    const vehicle = document.getElementById('target-vehicle');
    const position = document.getElementById('target-position');
    const note = document.getElementById('transport-head-note');
    if (!source) return;
    const sync = () => {
        const rotate = source.value === 'ROTATE';
        target.hidden = !rotate;
        vehicle.required = rotate;
        position.required = rotate;
        note.hidden = source.value !== 'CANNIBALIZE';
    };
    source.addEventListener('change', sync);
    sync();
})();
</script>
