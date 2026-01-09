
<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= $backLink ?>" class="back">&larr; <?= lang('Hr.performance') ?></a>
    <h2><?= !is_null($performance->id ?? null) ? lang('Grievances.editgrievance') : 'New Goal' ?></h2> 
</x-page-head>
    <?= csrf_field() ?>
   

<x-admin-box>
    
</x-admin-box> 

<?php $this->endSection() ?>