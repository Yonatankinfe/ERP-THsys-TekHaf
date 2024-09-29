<!doctype html>
<html lang="<?= service('request')->getLocale() ?>">
<head>
	<?= $viewMeta->render('meta') ?>

    <?= $viewMeta->render('title') ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <?= asset_link('auth/css/auth.css', 'css') ?>
    <?= asset_link('other/components/font-awesome/css/all.css', 'css') ?>
    <?= $this->renderSection('styles') ?>
    <?= $viewMeta->render('style') ?>
</head>
<body>

    <aside id="alerts-wrapper">
    {alerts}
    </aside>

    <div class="container">
        <main class="ms-sm-auto px-md-4 py-5">
            <?= $this->renderSection('main') ?>
        </main>
    </div>

    <footer class="border-top text-center p-5">
        <div class="environment">
            <p>Page rendered in {elapsed_time} seconds  &hearts;  Environment: <?= ENVIRONMENT ?></p>
        </div>
    </footer>

    <?= $viewMeta->render('script') ?>
</body></html>
