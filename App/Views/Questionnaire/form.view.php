<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Questionnaire $questionnaire */
/** @var \App\Models\Question[] $questions */
/** @var string[] $errors */

$isNew = $questionnaire->getId() === null;
$pageTitle = $isNew ? 'New questionnaire' : 'Edit questionnaire';
$listUrl = $link->url('questionnaire.index', ['project' => $project->getId()]);
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li><a href="<?= $listUrl ?>">Questionnaires</a></li>
      <li aria-current="page"><?= e($pageTitle) ?></li>
    </ol>
  </nav>
  <div class="page-header__row">
    <h1 class="page-header__title"><?= e($pageTitle) ?></h1>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Questionnaire'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <form class="report-form card" method="post" action="<?= $link->url('questionnaire.save') ?>">
      <?= \App\Helpers\Csrf::field() ?>
      <?php if (count($errors) > 0) : ?>
        <div class="form-errors" role="alert">
          <p class="form-errors__title">The questionnaire could not be saved:</p>
          <ul class="form-errors__list">
            <?php foreach ($errors as $error) : ?>
              <li><?= e($error) ?></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif ?>

      <input type="hidden" name="id" value="<?= e($questionnaire->getId()) ?>">
      <input type="hidden" name="project" value="<?= e($project->getId()) ?>">

      <div class="field">
        <label class="field__label" for="title">Title</label>
        <input class="input" type="text" id="title" name="title" value="<?= e($questionnaire->getTitle()) ?>" maxlength="100" required>
      </div>

      <ol class="question-list" id="questions">
        <?php foreach ($questions as $index => $question) : ?>
          <?php require __DIR__ . '/../_Shared/questionRow.php' ?>
        <?php endforeach ?>
      </ol>
      <!-- Not displayed. questionnaire.js copies it for every new question. -->
      <template id="question-template">
        <?php $index = '__INDEX__'; $question = new \App\Models\Question(); require __DIR__ . '/../_Shared/questionRow.php' ?>
      </template>

      <div class="report-form__actions">
        <button class="btn" type="button" id="add-question">Add question</button>
        <button class="btn btn--primary" type="submit"><?= $isNew ? 'Create questionnaire' : 'Save changes' ?></button>
        <a class="btn" href="<?= $listUrl ?>">Cancel</a>
      </div>
    </form>
  </div>
</div>