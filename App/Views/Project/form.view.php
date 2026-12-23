<?php

// AI: generated with Claude (Anthropic).

use App\Helpers\ImageUpload;
use App\Models\Project;

/** @var \App\Models\Project $project */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isNew = $project->getId() === null;
$pageTitle = $isNew ? 'New game' : 'Edit game';
$cancelUrl = $isNew ? $link->url('home.index') : $link->url('project.show', ['id' => $project->getId()]);
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li aria-current="page"><?= e($pageTitle) ?></li>
    </ol>
  </nav>
  <div class="page-header__row">
    <h1 class="page-header__title"><?= e($pageTitle) ?></h1>
  </div>
</header>

<!-- enctype: without it the browser would send only the name of the file, not the file -->
<form class="report-form card" method="post" action="<?= $link->url('project.save') ?>" enctype="multipart/form-data">
  <?= \App\Helpers\Csrf::field() ?>
  <?php if (count($errors) > 0) : ?>
    <div class="form-errors" role="alert">
      <p class="form-errors__title">The game could not be saved:</p>
      <ul class="form-errors__list">
        <?php foreach ($errors as $error) : ?>
          <li><?= e($error) ?></li>
        <?php endforeach ?>
      </ul>
    </div>
  <?php endif ?>

  <input type="hidden" name="id" value="<?= e($project->getId()) ?>">

  <div class="project-form__grid">
    <div class="field">
      <label class="field__label" for="name">Name</label>
      <input class="input" type="text" id="name" name="name" value="<?= e($project->getName()) ?>" maxlength="100" required>
    </div>
    <div class="field">
      <label class="field__label" for="genre">Genre</label>
      <div class="select">
        <select id="genre" name="genre" required>
          <option value="" disabled <?= $project->getGenre() === null ? 'selected' : '' ?>>Choose genre</option>
          <?php foreach (Project::GENRES as $code => $label) : ?>
            <option value="<?= e($code) ?>" <?= $project->getGenre() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach ?>
        </select>
      </div>
    </div>
  </div>

  <div class="field">
    <label class="field__label" for="description">Description</label>
    <textarea class="input" id="description" name="description" rows="6" minlength="20" maxlength="2000" required><?= e($project->getDescription()) ?></textarea>
  </div>

  <div class="field">
    <label class="field__label" for="cover">Cover image</label>
    <img class="game-cover" id="cover-preview" src="<?= $link->asset($project->getCoverPath()) ?>" alt="Cover preview">
    <input class="cover-input" type="file" id="cover" name="cover" aria-describedby="cover-hint"
           accept="<?= e(implode(',', array_keys(ImageUpload::TYPES))) ?>" data-max-size="<?= ImageUpload::MAX_SIZE ?>">
    <p class="field__hint" id="cover-hint">JPG, PNG or WebP, at most 2 MB. <?= $isNew ? 'Optional.' : 'Leave empty to keep the current one.' ?></p>
  </div>

  <div class="report-form__actions">
    <button class="btn btn--primary" type="submit"><?= $isNew ? 'Create game' : 'Save changes' ?></button>
    <a class="btn" href="<?= $cancelUrl ?>">Cancel</a>
  </div>
</form>