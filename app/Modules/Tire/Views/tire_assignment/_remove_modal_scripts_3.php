<script>
(() => {
 const form = document.querySelector('#modal form');
 window.tireLiveValidate({
  form, url: <?= json_encode(url_to('tire-assignment-validate')) ?>,
  fixedTireId: <?= (int) $assignment->tire_id ?>, reassignHash: <?= json_encode($assignment->hash_id) ?>,
  feedback: document.getElementById('reassign-live'), ackWrap: document.getElementById('reassign-ack-wrap'),
  labels: {ready: <?= json_encode(lang('Tire.liveChecksPassed')) ?>, axle: <?= json_encode(lang('Tire.liveSameAxle')) ?>},
 });
 form.elements.installed_date?.addEventListener('blur', () => form.elements.installed_date.dispatchEvent(new Event('change')));
})();
</script>
