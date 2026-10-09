<div class="row">
    <div class="col-12 d-flex justify-content-center">
        <?= isset($item) ? $item->renderAvatar(140) : '<img src="' . base_url('assets/images/default-item.jpg') . '" width="140" height="140" class="rounded-circle">' ?>
    </div>
    <div class="col-12 mt-4">
        <?php if (!empty($item->avatar)) : ?>
            <p class="small"><a href="<?= url_to('item-avatar-delete', $item->id) ?>" hx-confirm="Are you sure you wish to remove the image? It cannot be restored" hx-get="<?= url_to('item-avatar-delete', $item->id) ?>" hx-target="#avatar-place"> Delete uploaded image</a></p>
        <?php endif; ?>
        <input type="file" class="form-control btn-upload" name="avatar" accept="image/*" />
    </div>
</div>




