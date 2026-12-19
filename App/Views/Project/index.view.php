<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project[] $owned */
/** @var \App\Models\Project[] $tested */
?>

<header class="page-header">
  <div class="page-header__row">
    <h1 class="page-header__title">My games</h1>
    <?php if ($user->canCreateProject()) : ?>
      <div class="page-header__actions">
        <a class="btn btn--primary" href="<?= $link->url('project.add') ?>">New game</a>
      </div>
    <?php endif ?>
  </div>
</header>

<?php if ($user->canCreateProject()) : ?>
  <section class="section" aria-labelledby="owned-title">
    <h2 class="section__title" id="owned-title">Games I develop</h2>
    <div class="game-grid">
      <?php $projects = $owned; require __DIR__ . '/../_Shared/projectCards.php' ?>
    </div>
  </section>
<?php endif ?>

<section class="section" aria-labelledby="tested-title">
  <h2 class="section__title" id="tested-title">Games I test</h2>
  <div class="game-grid">
    <?php $projects = $tested; require __DIR__ . '/../_Shared/projectCards.php' ?>
  </div>
</section>