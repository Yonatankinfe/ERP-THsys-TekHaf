<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/pages') ?>"
        class="back">&larr;
        <?= lang('Pages.pageTitle') ?></a>
    <h2><?= ! is_null($page->id) ? lang('Pages.editPage') : lang('Pages.newPage') ?>
    </h2>
</x-page-head>

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($page->id)) : ?>
        <input type="hidden" name="id" value="<?= $page->id ?>">
        <?php endif; ?>

        <fieldset class="first">
            <!-- <legend>Main Info</legend> todo: lang -->
            <div class="row">
                <!-- Title -->
                <div class="form-group col-12 col-lg-12">
                    <label for="title"
                        class="form-label"><?= lang('Pages.title') ?></label>
                    <input placeholder="<?= lang('Pages.title') ?>" type="text" hx-target="#title_error"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        name="title" class="form-control" autocomplete="title"
                        value="<?= old('title', $page->title ?? '') ?>">
                    <p id="title_error" class="text-danger">
                        <?php if (has_error('title')) {
                            echo error('title');
                        } ?>
                    </p>
                </div>

                <!-- URL slug -->
                <?php if (! is_null($page->id)) : ?>
                <div class="form-group col-12 col-lg-12">
                    <label for="slug"
                        class="form-label"><?= lang('Pages.urlSlug') ?></label>
                    <input type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/slug' ?>"
                        name="slug" class="form-control form-control-sm" autocomplete="slug"
                        value="<?= old('slug', $page->slug ?? '') ?>">
                    <p id="slug_error" class="text-danger">
                        <?php if (has_error('slug')) {
                            echo error('slug');
                        } ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>

            <div class="row">
                <!-- Content -->
                <div class="form-group col-12">
                    <label for="content"
                        class="form-label"><?= lang('Pages.content') ?></label>
                    <textarea id="content" name="content" hx-target="#content_error"
                        hx-post="<?= $adminLink . 'validateField/content' ?>"
                        class="form-control" rows="5"
                        autocomplete="content"><?= old('content', $page->content ?? '') ?></textarea>
                    <p id="content_error" class="text-danger">
                        <?php if (has_error('content')) {
                            echo error('content');
                        } ?>
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Category -->
                <div class="form-group col-12 col-sm-6">
                    <label for="category"
                        class="form-label"><?= lang('Pages.category') ?></label>
                    <select name="category" class="form-select">
                        <?php foreach ($pageCategories as $key => $value) : ?>
                        <option value="<?= $key ?>" <?php if (isset($page) && $page->category == $key) : ?>
                            selected <?php endif ?>>
                            <?= $value ?>
                        </option>
                        <?php endforeach ?>
                    </select>

                    <?php if (has_error('category')) : ?>
                    <p class="text-danger">
                        <?= error('category') ?>
                    </p>
                    <?php endif ?>
                </div>
            </div>
        </fieldset>

        <!-- Pages Meta Fields -->
        <?= view_cell('\App\Modules\Pages\Libraries\PageCells::metaFormFields', ['page' => $page]) ?>

        <x-button-container>
            <x-button><?= lang('Pages.savePage') ?></x-button>
        </x-button-container>

    </form>


<div class="table-responsive">
<table class="table table-border table-hover table-99nowrap">
<thead>
<tr>
<td class="w-50">

<div class="text9-wrap">
የእቅድ ጥራት አፈፃፀም መለኪያ
</div>
</td>

<td class="text-center">
ነጥብ
</td>

<td class="text-center">
<div class="text-uppercase text-secondary font-weight-medium">Transport</div>
</td>
<td class="text-center">
<div class="text-uppercase text-secondary font-weight-medium">Finance</div>
</td>
<td class="text-center">
<div class="text-uppercase text-secondary font-weight-medium">HR</div>
</td>
<td class="text-center">
<div class="text-uppercase text-secondary font-weight-medium">Procurement</div>
</td>
<td class="text-center">
<div class="text-uppercase text-secondary font-weight-medium">Marketing</div>
</td>
</tr>
</thead>
<tbody>

<tr>
<td>የሚለካ ግብ መቀምጡ (መጠን፥ ጥራት፥ ወጪ፥ ጊዜ)</td>

<td class="text-center"><!-- Download SVG icon from http://tabler-icons.io/i/check -->
3
</td>

<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
</tr>
<tr>
<td>ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ</td>

<td class="text-center"><!-- Download SVG icon from http://tabler-icons.io/i/check -->
2
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
</tr>
<tr>
<td>የተጣራ መሆኑ</td>
<td class="text-center"><!-- Download SVG icon from http://tabler-icons.io/i/check -->
1
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
</tr>

<tr>
<td>ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)</td>
<td class="text-center"><!-- Download SVG icon from http://tabler-icons.io/i/check -->
2
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
</tr>
<tr>
<td>በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ</td>
<td class="text-center"><!-- Download SVG icon from http://tabler-icons.io/i/check -->
2
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
<td class="text-center"> 
<input type="text" class="form-control form-control-sm" id="exampleFormControlInput1" placeholder="">
</td>
</tr>



</tbody>


</table>
</div>


</x-admin-box>

 
            
            
            
          





<?php $this->endSection() ?>
