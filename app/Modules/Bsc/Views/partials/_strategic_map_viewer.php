<?php
/**
 * Strategic map viewer.
 *
 * The map can be shown in two ways:
 *   $mapPreview = false  -> just a compact "View" button (compact layouts)
 *   $mapPreview = true   -> a half-width thumbnail that opens the same
 *                           lightbox, so the reader can see the map inline
 *
 * Clicking either opens the full image in a lightbox rather than rendering it
 * at full size, so the detail and edit screens keep their layout and the image
 * is only loaded in full when it is asked for.
 *
 * Expected variables:
 *   $mapUrl     string  resolved image URL, or '' when no map is stored
 *   $mapLabel   string  caption + accessible label for the image
 *   $mapSize    string  optional CSS size modifier on the button
 *   $mapPreview bool    render the inline thumbnail (default false)
 */
$mapUrl     = (string) ($mapUrl ?? '');
$mapLabel   = (string) ($mapLabel ?? lang('Bsc.strategicMap'));
$mapSize    = (string) ($mapSize ?? '');
$mapPreview = (bool) ($mapPreview ?? false);

// Scope ids per instance so more than one viewer can live on the same page.
static $instance = 0;
$uid = 'bsc-map-' . (++$instance);
?>
<?php if ($mapUrl !== ''): ?>
    <div class="bsc-map-view<?= $mapPreview ? ' is-preview' : '' ?>">
        <?php if ($mapPreview): ?>
            <button type="button" class="bsc-map-shot" data-map-open
                    aria-label="<?= esc(lang('Bsc.viewImage')) ?>">
                <img src="<?= esc($mapUrl) ?>" alt="<?= esc($mapLabel) ?>" loading="lazy">
                <span class="bsc-map-shot-zoom">
                    <i class="fas fa-expand"></i> <?= esc(lang('Bsc.viewImage')) ?>
                </span>
            </button>
        <?php else: ?>
            <button type="button"
                    class="mini-btn bsc-map-view-btn<?= $mapSize !== '' ? ' ' . esc($mapSize) : '' ?>"
                    data-map-open
                    aria-label="<?= esc(lang('Bsc.viewImage')) ?>">
                <i class="fas fa-eye"></i> <?= esc(lang('Bsc.viewImage')) ?>
            </button>
        <?php endif; ?>

        <div class="bsc-map-lightbox" data-map-lightbox id="<?= esc($uid) ?>" hidden>
            <button type="button" class="bsc-map-lightbox-close" data-map-close
                    aria-label="<?= esc(lang('Bsc.close')) ?>">
                <i class="fas fa-xmark fa-16"></i>
            </button>
            <img src="<?= esc($mapUrl) ?>" alt="<?= esc($mapLabel) ?>">
        </div>
    </div>

    <script>
    (function () {
        var root  = document.getElementById(<?= json_encode($uid) ?>);
        if (!root) { return; }

        var box   = root;
        var open  = root.parentNode.querySelector('[data-map-open]');
        var close = box.querySelector('[data-map-close]');

        if (!open || !box) { return; }

        function hide() { box.hidden = true; }

        open.addEventListener('click', function () { box.hidden = false; });
        if (close) { close.addEventListener('click', hide); }

        /* Click on the backdrop (but not the image) closes the viewer. */
        box.addEventListener('click', function (e) {
            if (e.target === box) { hide(); }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !box.hidden) { hide(); }
        });
    }());
    </script>
<?php endif; ?>
