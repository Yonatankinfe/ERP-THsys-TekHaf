<?php
 $errors = (array) ($errors ?? []);
 $flat   = [];
foreach ($errors as $e) {
    $flat = array_merge($flat, is_array($e) ? array_map('strval', $e) : [(string) $e]);
}
 $flat  = array_values(array_filter($flat));
 $first = $flat[0] ?? 'Please check the form and try again.';
?>
<div data-dk-toast="error" data-dk-message="<?= esc($first) ?>" hidden></div>
<div class="dkm-errors" role="alert">
    <div class="dkm-errors-title"><i class="fas fa-circle-exclamation"></i> Please fix the following:</div>
    <ul>
        <?php foreach ($flat as $msg): ?>
            <li><?= esc($msg) ?></li>
        <?php endforeach; ?>
    </ul>
</div>