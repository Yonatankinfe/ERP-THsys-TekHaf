<?php $this->extend('master') ?>

<?php $this->section('main') ?>


<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/qpmmetrics') ?>"
        class="back">&larr;
        <?= lang('Qpmmetrics.qpmmetricTitle') ?></a>
    <h2><?= ! is_null($qpmmetric->id) ? lang('Qpmmetrics.editPeriod') : lang('Qpmmetrics.newPeriod') ?>
    </h2>
</x-page-head>

<?php if (isset($qpmmetric) && $qpmmetric->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Qpmmetrics.qpmmetricWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($qpmmetric->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'qpmmetrics', $qpmmetric->id) ?>"><?= lang('Qpmmetrics.restorePage')?></a>
</div>
<?php endif; ?>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($qpmmetric->id)) : ?>
        <input type="hidden" name="id" value="<?= $qpmmetric->id ?>">
        <?php endif; ?>

        <fieldset class="first">
            <!-- <legend>Main Info</legend> todo: lang -->
            <div class="row">
                <!-- Title -->
                <div class="form-group cardDiv col-12 col-lg-12">
                    <label for="period"
                        class="form-label"><?= lang('Qpmmetrics.period') ?></label>
                    <input readonly placeholder="<?= lang('Qpmmetrics.period') ?>" type="text" hx-target="#period_error"
                        hx-post="<?= $adminLink . 'validateField/period' ?>"
                        name="period" id="period" class="form-control" autocomplete="period"
                        value="<?= old('period', $qpmmetric->period ?? '') ?>">
                    <p id="period_error" class="text-danger">
                        <?php if (has_error('period')) {
                            echo error('period');
                        } ?>
                    </p>
                </div>  
          
            </div>


               <div class="row">
                <!-- Content -->
            
            </div>    


            <div class="row">


        <div class="form-group cardDiv col-12 col-lg-6">
        <label for="month"
        class="form-label"><?= lang('Qpmmetrics.month') ?></label>

        <?php
        $currentMonth = date('m');
        $pMonth = old('month', $qpmmetric->month ?? '');
        ?>

            <?php
            $monthList = "<select id='month' name='month' class='form-control cardNum' required>";
            $monthList .= "<option value=''>Month</option>";
            $monthList .= "<option value=\"01\"";
            if ($pMonth == "01") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "January" . "</option>";
            $monthList .= "<option value=\"02\"";
            if (@$pMonth == "02") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "February" . "</option>";
            $monthList .= "<option value=\"03\"";
            if (@$pMonth == "03") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "March" . "</option>";
            $monthList .= "<option value=\"04\"";
            if (@$pMonth == "04") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "April" . "</option>";
            $monthList .= "<option value=\"05\"";
            if (@$pMonth == "05") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "May" . "</option>";
            $monthList .= "<option value=\"06\"";
            if (@$pMonth == "06") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "June" . "</option>";
            $monthList .= "<option value=\"07\"";
            if (@$pMonth == "07") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "July" . "</option>";
            $monthList .= "<option value=\"08\"";
            if (@$pMonth == "08") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "August" . "</option>";
            $monthList .= "<option value=\"09\"";
            if (@$pMonth == "09") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "September" . "</option>";
            $monthList .= "<option value=\"10\"";
            if (@$pMonth == "10") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "October" . "</option>";
            $monthList .= "<option value=\"11\"";
            if (@$pMonth == "11") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "November" . "</option>";
            $monthList .= "<option value=\"12\"";
            if (@$pMonth == "12") {
            $monthList .= " selected";
            }
            $monthList .= ">" . "December" . "</option>";
            $monthList .= "</select>";
            echo $monthList;
            ?>


        <p id="month_error" class="text-danger">
        <?php if (has_error('month')) {
        echo error('month');
        } ?>
        </p>
        </div>


                <!-- Content -->
        <div class="form-group cardDiv col-12 col-lg-6">
        <label for="year"
        class="form-label"><?= lang('Qpmmetrics.year') ?></label>
       
        <?php     
        $startYear = 2021;   
        $currentYear = date('Y');

        $year = old('year', $qpmmetric->year ??  $currentYear);

       /* echo '
        <select id="year" name="year"  class="form-control cardNum" required>' . PHP_EOL;
        echo ' <option value="">Year</option>';


        for ($y = $currentYear; $y>=$startYear; $y--) {
        echo '  <option value="' . $y . '" >' . $y . '</option>' . PHP_EOL;
        }  
        echo '
        </select>' . PHP_EOL;
        */
        
        ?>


        <select id="year" name="year" class="form-control cardNum" required>
        <option value="">Year</option>
        <?php for ($y = $currentYear; $y>=$startYear; $y--) : ?>
        <option value="<?= $y ?>" <?php if ($year == $y) : ?> selected <?php endif ?>>
        <?= $y ?>
        </option>
        <?php endfor ?>
        </select>


        <p id="year_error" class="text-danger">
        <?php if (has_error('year')) {
        echo error('year');
        } ?>
        </p>
        </div>
        </div>    


            


        
         
        </fieldset>

        <!-- Qpmmetrics Meta Fields -->
        <?= view_cell('\App\Modules\Qpmmetrics\Libraries\QpmmetricCells::metaFormFields', ['qpmmetric' => $qpmmetric]) ?>

        <x-button-container>
            <x-button><?= lang('Qpmmetrics.save') ?></x-button>
        </x-button-container>

    </form>



</x-admin-box>



<script>
$(document).ready(function(){
 
 $(".cardNum").change(function() {
var str = "";
$(".cardDiv .cardNum").each(function(){
str += $(this).val();
});
$("#period").val(str);
});

});
</script>



<?php $this->endSection() ?>
