<?php

/** @var \App\Model\Advertisement $advertisement */
/** @var \App\Service\Router $router */

$title = 'Create Advertisement';
$bodyClass = "edit";

ob_start(); ?>
    <h1>Create Advertisement</h1>
    <form action="<?= $router->generatePath('advertisement-create') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="advertisement-create">
    </form>

    <a href="<?= $router->generatePath('advertisement-index') ?>">Back to list</a>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';

