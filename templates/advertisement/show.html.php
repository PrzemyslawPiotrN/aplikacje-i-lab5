<?php

/** @var \App\Model\Advertisement $advertisement */
/** @var \App\Service\Router $router */

$title = "{$advertisement->getTitle()} ({$advertisement->getId()})";
$bodyClass = 'show';

ob_start(); ?>
    <h1><?= $advertisement->getTitle() ?></h1>

    <article>
        <?php if ($advertisement->getImageUrl()): ?>
            <div class="advertisement-image">
                <img src="<?= $advertisement->getImageUrl() ?>" alt="<?= $advertisement->getTitle() ?>" style="max-width: 400px;">
            </div>
        <?php endif; ?>

        <p><strong>Description:</strong></p>
        <p><?= nl2br($advertisement->getDescription()) ?></p>

        <?php if ($advertisement->getUrl()): ?>
            <p><strong>URL:</strong> <a href="<?= $advertisement->getUrl() ?>" target="_blank"><?= $advertisement->getUrl() ?></a></p>
        <?php endif; ?>

        <p><strong>Status:</strong> <?= $advertisement->isActive() ? '<span style="color: green;">Active</span>' : '<span style="color: red;">Inactive</span>' ?></p>
    </article>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('advertisement-index') ?>">Back to list</a></li>
        <li><a href="<?= $router->generatePath('advertisement-edit', ['id'=> $advertisement->getId()]) ?>">Edit</a></li>
    </ul>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';

