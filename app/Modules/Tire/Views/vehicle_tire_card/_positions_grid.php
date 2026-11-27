<?php /** Grouped axle layout: expected positions by axle, left/right columns. */
$card = $card ?? null;
?>
<?php
  $axleGroups = [];
  foreach ($card['positions'] as $position) { $axleGroups[(int) ($position->axle_number ?? 0)][] = $position; }
  ksort($axleGroups);
  $cardArgs = ['card' => $card, 'canAssign' => $canAssign, 'canRemove' => $canRemove, 'canReassign' => $canReassign ?? false, 'canViewTires' => $canViewTires, 'canViewAssignments' => $canViewAssignments ?? false];
  ?>
  <div class="ta-axles">
  <?php foreach ($axleGroups as $axleNumber => $axlePositions): ?>
   <?php
   $left = array_values(array_filter($axlePositions, static fn ($p): bool => ($p->side ?? '') !== 'right'));
   $right = array_values(array_filter($axlePositions, static fn ($p): bool => ($p->side ?? '') === 'right'));
   $axleType = ucfirst((string) ($axlePositions[0]->axle_type ?? ''));
   $axleFilled = count(array_filter($axlePositions, static fn ($p): bool => (bool) $p->is_occupied));
   ?>
   <section class="ta-axle-group"<?= $axleFilled > 0 ? ' aria-label="' . esc(lang('Tire.axleLabel') . ' ' . $axleNumber) . '"' : '' ?>>
    <?php if ($axleFilled > 0): ?><header class="ta-axle-head"><span class="ta-axle-no"><?= $axleNumber > 0 ? esc(lang('Tire.axleLabel') . ' ' . $axleNumber) : esc(lang('Tire.otherPositions')) ?></span><small><?= esc($axleType) ?></small><span class="ta-axle-fill"><?= $axleFilled ?> / <?= count($axlePositions) ?></span></header><?php endif; ?>
    <div class="ta-axle-row">
     <div class="ta-axle-col is-left"><span class="ta-side-label"><?= esc(lang('Tire.sideLeft')) ?></span><?php foreach ($left as $position): ?><?= view('App\Modules\Tire\Views\vehicle_tire_card\_position_card', ['position' => $position, ...$cardArgs]) ?><?php endforeach; ?></div>
     <div class="ta-axle-col is-right"><span class="ta-side-label"><?= esc(lang('Tire.sideRight')) ?></span><?php foreach ($right as $position): ?><?= view('App\Modules\Tire\Views\vehicle_tire_card\_position_card', ['position' => $position, ...$cardArgs]) ?><?php endforeach; ?></div>
    </div>
   </section>
  <?php endforeach; ?>
  </div>
