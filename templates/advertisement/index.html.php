<?php

/** @var \App\Model\Advertisement[] $advertisements */
/** @var \App\Service\Router $router */

$title = 'Advertisement List';
$bodyClass = 'index';

ob_start(); ?>
    <h1>Advertisements List</h1>

    <a href="<?= $router->generatePath('advertisement-create') ?>">Create new</a>

    <ul class="index-list">
        <?php foreach ($advertisements as $advertisement): ?>
            <li>
                <h3><?= $advertisement->getTitle() ?></h3>
                <p><?= substr($advertisement->getDescription(), 0, 100) ?><?= strlen($advertisement->getDescription()) > 100 ? '...' : '' ?></p>
                <p>Status: <strong><?= $advertisement->isActive() ? 'Active' : 'Inactive' ?></strong></p>
                <ul class="action-list">
                    <li><a href="<?= $router->generatePath('advertisement-show', ['id' => $advertisement->getId()]) ?>">Details</a></li>
                    <li><a href="<?= $router->generatePath('advertisement-edit', ['id' => $advertisement->getId()]) ?>">Edit</a></li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';

