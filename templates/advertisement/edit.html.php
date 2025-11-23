<?php

/** @var \App\Model\Advertisement $advertisement */
/** @var \App\Service\Router $router */

$title = "Edit Advertisement {$advertisement->getTitle()} ({$advertisement->getId()})";
$bodyClass = "edit";

ob_start(); ?>
    <h1><?= $title ?></h1>
    <form action="<?= $router->generatePath('advertisement-edit') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="advertisement-edit">
        <input type="hidden" name="id" value="<?= $advertisement->getId() ?>">
    </form>

    <ul class="action-list">
        <li>
            <a href="<?= $router->generatePath('advertisement-index') ?>">Back to list</a></li>
        <li>
            <form action="<?= $router->generatePath('advertisement-delete') ?>" method="post">
                <input type="submit" value="Delete" onclick="return confirm('Are you sure?')">
                <input type="hidden" name="action" value="advertisement-delete">
                <input type="hidden" name="id" value="<?= $advertisement->getId() ?>">
            </form>
        </li>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';

