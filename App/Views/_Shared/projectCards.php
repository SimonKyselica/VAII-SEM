<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project[] $projects Set by the view before the require */
?>
<?php foreach ($projects as $project) : ?>
  <article class="game-card">
    <img class="game-card__cover" src="<?= $link->asset($project->getCoverPath()) ?>" alt="" loading="lazy">
    <div class="game-card__body">
      <h2 class="game-card__title">
        <!-- The link covers the whole card (see .game-card__link::after) -->
        <a class="game-card__link" href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a>
      </h2>
      <p class="game-card__meta"><?= e($project->getGenreLabel()) ?> · by <?= e($project->getOwner()?->getName()) ?></p>
      <p class="game-card__text"><?= e(mb_strimwidth($project->getDescription(), 0, 110, '…')) ?></p>
      <p class="game-card__meta">
        <?= count($project->getTesters()) ?> <?= count($project->getTesters()) === 1 ? 'tester' : 'testers' ?>
        · <?= e(implode(', ', $project->getPlatformLabels()) ?: 'no builds yet') ?>
      </p>
      <?php if ($user->isLoggedIn() && $user->canManageProject($project)) : ?>
        <span class="badge">Your game</span>
      <?php elseif ($user->isLoggedIn() && $project->hasTester($user->getId())) : ?>
        <span class="badge">Testing</span>
      <?php endif ?>
    </div>
  </article>
<?php endforeach ?>
<?php if (count($projects) === 0) : ?>
  <p class="game-grid__empty">No games found.</p>
<?php endif ?>