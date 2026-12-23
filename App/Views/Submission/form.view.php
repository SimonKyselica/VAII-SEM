<?php

// AI: generated with Claude (Anthropic).

use App\Models\Question;

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Build $build */
/** @var \App\Models\Questionnaire $questionnaire */
/** @var array<int, string> $values Id of the question => answer */
/** @var string[] $errors */

$listUrl = $link->url('build.index', ['project' => $project->getId()]);
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li><a href="<?= $listUrl ?>">Builds</a></li>
      <li aria-current="page">Questionnaire</li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title"><?= e($questionnaire->getTitle()) ?></h1>
      <p class="page-header__lead">Build <?= e($build->getVersion()) ?> · <?= e($build->getPlatformLabel()) ?>. You can send it only once.</p>
    </div>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Build'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <form class="report-form card" method="post" action="<?= $link->url('submission.save') ?>">
      <?= \App\Helpers\Csrf::field() ?>
      <?php if (count($errors) > 0) : ?>
        <div class="form-errors" role="alert">
          <p class="form-errors__title">The questionnaire could not be sent:</p>
          <ul class="form-errors__list">
            <?php foreach ($errors as $error) : ?>
              <li><?= e($error) ?></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif ?>

      <input type="hidden" name="build" value="<?= e($build->getId()) ?>">

      <?php foreach ($questionnaire->getQuestions() as $question) : ?>
        <?php
        $fieldId = 'answer-' . $question->getId();
        $name = 'answers[' . $question->getId() . ']';
        $value = $values[$question->getId()] ?? '';
        $required = $question->isRequired() ? 'required' : '';
        ?>
        <?php if ($question->getType() === 'scale') : ?>
          <fieldset class="field check-list">
            <legend class="field__label"><?= e($question->getText()) ?><?= $required ? ' *' : '' ?></legend>
            <?php foreach (['1', '2', '3', '4', '5'] as $number) : ?>
              <label><input type="radio" name="<?= e($name) ?>" value="<?= $number ?>" <?= $value === $number ? 'checked' : '' ?> <?= $required ?>> <?= $number ?></label>
            <?php endforeach ?>
          </fieldset>
        <?php else : ?>
          <div class="field">
            <label class="field__label" for="<?= e($fieldId) ?>"><?= e($question->getText()) ?><?= $required ? ' *' : '' ?></label>
            <?php if ($question->getType() === 'long') : ?>
              <textarea class="input" id="<?= e($fieldId) ?>" name="<?= e($name) ?>" rows="5" maxlength="<?= Question::ANSWER_MAX ?>" <?= $required ?>><?= e($value) ?></textarea>
            <?php else : ?>
              <input class="input" type="text" id="<?= e($fieldId) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>" maxlength="<?= Question::ANSWER_MAX ?>" <?= $required ?>>
            <?php endif ?>
          </div>
        <?php endif ?>
      <?php endforeach ?>

      <div class="report-form__actions">
        <button class="btn btn--primary" type="submit">Send answers</button>
        <a class="btn" href="<?= $listUrl ?>">Cancel</a>
      </div>
    </form>
  </div>
</div>