<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Build[] $builds */

$canJoin = $user->isLoggedIn() && $user->canJoinProject($project);
$isTester = $user->isLoggedIn() && $project->hasTester($user->getId());
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li aria-current="page"><?= e($project->getName()) ?></li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title"><?= e($project->getName()) ?></h1>
      <p class="page-header__lead"><?= e($project->getGenreLabel()) ?> · by <?= e($project->getOwner()?->getName()) ?></p>
    </div>
    <div class="page-header__actions">
      <?php if (!$user->isLoggedIn()) : ?>
        <a class="btn btn--primary" href="<?= $link->url('auth.login') ?>">Log in to join testing</a>
      <?php elseif ($canJoin) : ?>
        <!-- Without JavaScript the form just loads the page again; projects.js sends it with fetch() -->
        <form id="join-form" method="post"
              action="<?= $link->url($isTester ? 'project.leave' : 'project.join') ?>"
              data-join-url="<?= $link->url('project.join') ?>"
              data-leave-url="<?= $link->url('project.leave') ?>">
          <?= \App\Helpers\Csrf::field() ?>
          <input type="hidden" name="id" value="<?= e($project->getId()) ?>">
          <button class="btn<?= $isTester ? '' : ' btn--primary' ?>" type="submit"><?= $isTester ? 'Leave testing' : 'Join testing' ?></button>
        </form>
      <?php endif ?>
      <?php if ($user->isLoggedIn() && $user->canDeleteProject($project)) : ?>
        <form method="post" action="<?= $link->url('project.delete') ?>"
              data-confirm="Delete <?= e($project->getName()) ?> with all its builds and reports?">
          <?= \App\Helpers\Csrf::field() ?>
          <input type="hidden" name="id" value="<?= e($project->getId()) ?>">
          <button class="btn btn--danger" type="submit">Delete game</button>
        </form>
      <?php endif ?>
    </div>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Main'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <img class="game-cover" src="<?= $link->asset($project->getCoverPath()) ?>" alt="Cover of <?= e($project->getName()) ?>">

    <section class="section card" aria-labelledby="about-title">
      <h2 class="section__title" id="about-title">About the game</h2>
      <p class="game-description"><?= e($project->getDescription()) ?></p>
      <p><strong id="testers-count"><?= count($project->getTesters()) ?></strong> testing this game</p>
    </section>

    <section class="section" aria-labelledby="builds-title">
      <h2 class="section__title" id="builds-title">Latest builds</h2>
      <div class="card-grid">
        <?php foreach (array_slice($builds, 0, 3) as $build) : ?>
          <article class="card">
            <h3 class="card__title"><?= e($build->getVersion()) ?> · <?= e($build->getPlatformLabel()) ?></h3>
            <p><?= e($build->getChangelog()) ?></p>
            <?php if ($build->getDownloadUrl() !== '') : ?>
              <p><a href="<?= e($build->getDownloadUrl()) ?>" target="_blank" rel="noopener">Download</a></p>
            <?php endif ?>
          </article>
        <?php endforeach ?>
      </div>
      <?php if (count($builds) === 0) : ?>
        <p>No builds yet.</p>
      <?php endif ?>
    </section>
  </div>
</div>