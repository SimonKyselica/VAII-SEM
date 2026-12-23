<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// URL of a file in public/ with its modification time (e.g. css/main.css?v=1762531309). After every change of the
// file the URL is different, so the browser downloads it again instead of using an old copy from its cache.
$versioned = fn (string $path): string => $link->asset($path) . '?v=' . filemtime(dirname(__DIR__, 3) . '/public/' . $path);
// Current page as "controller.action", to highlight the item in the main menu
$page = strtolower(($_GET['c'] ?? 'home') . '.' . ($_GET['a'] ?? 'index'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(\App\Helpers\Csrf::token()) ?>">
    <meta name="description" content="PlaytestHub – a platform for playtesting games before release.">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="icon" href="<?= $link->asset('images/logo.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= $versioned('css/main.css') ?>">
    <link rel="stylesheet" href="<?= $versioned('css/hlasenia.css') ?>">
    <link rel="stylesheet" href="<?= $versioned('css/projects.css') ?>">
    <script src="<?= $versioned('js/script.js') ?>" defer></script>
    <script src="<?= $versioned('js/reports.js') ?>" defer></script>
    <script src="<?= $versioned('js/report-form.js') ?>" defer></script>
    <script src="<?= $versioned('js/projects.js') ?>" defer></script>
    <script src="<?= $versioned('js/questionnaire.js') ?>" defer></script>
    <script src="<?= $versioned('js/comments.js') ?>" defer></script>
    
</head>
<body>
<a class="skip-link" href="#content">Skip to content</a>

<!-- Header: logo, name, main menu, account -->
<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <img class="brand__logo" src="<?= $link->asset('images/logo.svg') ?>" alt="" width="36" height="36">
            <span class="brand__name">PlaytestHub</span>
        </a>

        <!-- On smaller screens the menu opens with a checkbox (no JavaScript) -->
        <input class="nav-toggle visually-hidden" type="checkbox" id="nav-toggle">
        <label class="nav-toggle__button" for="nav-toggle">
            <span class="icon icon--menu" aria-hidden="true"></span>
            <span class="visually-hidden">Show menu</span>
        </label>

        <nav class="main-nav" aria-label="Main menu">
            <ul class="main-nav__list">
                    <li><a class="main-nav__link" href="<?= $link->url('home.index') ?>"<?= $page === 'home.index' ? ' aria-current="page"' : '' ?>>Catalog</a></li>
                <?php if ($user->isLoggedIn() && !$user->isAdmin()) : ?>
                    <li><a class="main-nav__link" href="<?= $link->url('project.index') ?>"<?= $page === 'project.index' ? ' aria-current="page"' : '' ?>>My games</a></li>
                <?php endif ?>
            </ul>
        </nav>

        <?php if ($user->isLoggedIn()) : ?>
            <details class="account">
                <summary class="account__summary">
                    <span class="avatar" aria-hidden="true"><?= e($user->getInitials()) ?></span>
                    <span class="account__text">
                        <span class="account__name"><?= e($user->getName()) ?></span>
                        <span class="account__role"><?= e($user->getRoleLabel()) ?></span>
                    </span>
                    <span class="visually-hidden">Account menu</span>
                    <span class="icon icon--chevron account__chevron" aria-hidden="true"></span>
                </summary>
                <ul class="account__menu">
                    <?php if ($user->isAdmin()) : ?>
                        <li><a href="<?= $link->url('admin.index') ?>">Users</a></li>
                    <?php endif ?>
                    <li class="account__menu-sep">
                        <!-- Logging out changes the state, so it is a POST form like Delete, not a link -->
                        <form method="post" action="<?= $link->url('auth.logout') ?>">
                            <?= \App\Helpers\Csrf::field() ?>
                            <button class="account__menu-button" type="submit">Log out</button>
                        </form>
                    </li>
                </ul>
            </details>
        <?php else : ?>
            <div class="account-actions">
                <a class="btn btn--small" href="<?= $link->url('auth.login') ?>">Log in</a>
                <a class="btn btn--small btn--primary" href="<?= $link->url('auth.register') ?>">Sign up</a>
            </div>
        <?php endif ?>
    </div>
</header>

<main class="page" id="content">
    <div class="container">
        <?= $contentHTML ?>
    </div>
</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="container site-footer__inner">
        <p>© 2026 PlaytestHub</p>
        <p>Semester project · 5ZYI31</p>
    </div>
</footer>
</body>
</html>
