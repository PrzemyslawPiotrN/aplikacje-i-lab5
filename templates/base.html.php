<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/assets/dist/style.min.css">
    <title><?= $title ?? 'Custom Framework' ?></title>
    <style>
        nav {
            margin-bottom: 2rem;
        }
        footer {
            margin-top: 2rem;
        }
        .content-wrapper {
            display: flex;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        main {
            flex: 1;
            min-width: 0;
        }
        .sidebar {
            width: 300px;
            flex-shrink: 0;
        }
        .advertisement-widget {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .advertisement-widget h3 {
            margin-top: 0;
            font-size: 16px;
            color: #333;
        }
        .advertisement-widget img {
            max-width: 100%;
            height: auto;
            margin: 10px 0;
        }
        .advertisement-widget p {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }
        .advertisement-widget a {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
        }
        .advertisement-widget a:hover {
            background: #0056b3;
        }
        @media (max-width: 768px) {
            .content-wrapper {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body <?= isset($bodyClass) ? "class='$bodyClass'" : '' ?>>
<nav><?php require(__DIR__ . DIRECTORY_SEPARATOR . 'nav.html.php') ?></nav>
<div class="content-wrapper">
    <main><?= $main ?? null ?></main>
    <aside class="sidebar">
        <?php
        $activeAds = \App\Model\Advertisement::findActive();
        if (!empty($activeAds)):
            ?>
            <h2>Advertisements</h2>
            <?php foreach (array_slice($activeAds, 0, 3) as $ad): ?>
            <div class="advertisement-widget">
                <h3><?= htmlspecialchars($ad->getTitle()) ?></h3>
                <?php if ($ad->getImageUrl()): ?>
                    <img src="<?= htmlspecialchars($ad->getImageUrl()) ?>" alt="<?= htmlspecialchars($ad->getTitle()) ?>">
                <?php endif; ?>
                <p><?= htmlspecialchars(substr($ad->getDescription(), 0, 100)) ?><?= strlen($ad->getDescription()) > 100 ? '...' : '' ?></p>
                <?php if ($ad->getUrl()): ?>
                    <a href="<?= htmlspecialchars($ad->getUrl()) ?>" target="_blank">Learn More</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </aside>
</div>
<footer>&copy;<?= date('Y') ?> Custom Framework</footer>
</body>
</html>
