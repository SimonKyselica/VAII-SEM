<?php

// AI: generated with Claude (Anthropic).

use App\Models\Build;
use App\Models\Project;

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project[] $projects */
/** @var array $filters Values from the URL */
?>

<header class="page-header">
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title">Catalog</h1>
      <p class="page-header__lead">Games looking for testers. Pick one, try a build and report what you find.</p>
    </div>
    <?php if ($user->isLoggedIn() && $user->canCreateProject()) : ?>
      <div class="page-header__actions">
        <a class="btn btn--primary" href="<?= $link->url('project.add') ?>">New game</a>
      </div>
    <?php endif ?>
  </div>
</header>

<!-- Works without JavaScript too: the button sends the same filters to the same page -->
<form class="filter-panel" id="catalog-filters" method="get" role="search" aria-label="Filter games"
      data-search-url="<?= $link->url('home.search') ?>">
  <div class="catalog-filters">
    <div class="field">
      <label class="field__label" for="catalog-q">Search by name</label>
      <div class="input-icon">
        <span class="icon icon--search" aria-hidden="true"></span>
        <input class="input" type="search" id="catalog-q" name="q" value="<?= e($filters['q'] ?? '') ?>">
      </div>
    </div>
    <div class="field">
      <label class="field__label" for="catalog-genre">Genre</label>
      <div class="select">
        <select id="catalog-genre" name="genre">
          <option value="">All genres</option>
          <?php foreach (Project::GENRES as $code => $label) : ?>
            <option value="<?= e($code) ?>" <?= ($filters['genre'] ?? '') === $code ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach ?>
        </select>
      </div>
    </div>
    <div class="field">
      <label class="field__label" for="catalog-platform">Platform</label>
      <div class="select">
        <select id="catalog-platform" name="platform">
          <option value="">All platforms</option>
          <?php foreach (Build::PLATFORMS as $code => $label) : ?>
            <option value="<?= e($code) ?>" <?= ($filters['platform'] ?? '') === $code ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach ?>
        </select>
      </div>
    </div>
    <button class="btn" type="submit">Search</button>
  </div>
</form>

<div class="game-grid" id="catalog" aria-live="polite">
  <?php require __DIR__ . '/../_Shared/projectCards.php' ?>
</div>