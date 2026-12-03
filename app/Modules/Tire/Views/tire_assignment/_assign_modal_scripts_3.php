<script>
(() => {
 const form = document.querySelector('#modal form');
 window.tireLiveValidate({
  form, url: <?= json_encode(url_to('tire-assignment-validate')) ?>,
  feedback: document.getElementById('assign-live'), ackWrap: document.getElementById('axle-ack-wrap'),
  labels: {ready: <?= json_encode(lang('Tire.liveChecksPassed')) ?>, axle: <?= json_encode(lang('Tire.liveSameAxle')) ?>},
 });
 // flatpickr writes the date without a native change event on the input
 form.elements.installed_date?.addEventListener('blur', () => form.elements.installed_date.dispatchEvent(new Event('change')));
})();
</script>
