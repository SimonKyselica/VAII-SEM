<?php

use App\Models\Report;

// AI: partly generated with Claude (Anthropic): link to the game and the description limit.

/** @var \App\Models\Project $project */
/** @var \App\Models\Report $report */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

// The same form is used for a new report (add) and for an existing one (edit)
$isNew = $report->getId() === null;
$pageTitle = $isNew ? 'New report' : 'Edit report #' . $report->getId();
?>

<!-- Page header: breadcrumbs, title -->
<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li><a href="<?= $link->url('report.index', ['project' => $project->getId()]) ?>">Reports</a></li>
      <li aria-current="page"><?= e($pageTitle) ?></li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title"><?= e($pageTitle) ?></h1>
      <p class="page-header__lead"><?= $isNew ? 'Describe the bug or feedback for a specific build of the game.' : 'Change the details or the status of the report.' ?></p>
    </div>
  </div>
</header>

<div class="project-layout">
  <!-- Project menu -->
  <?php $activeItem = 'Report'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
        <form class="report-form card" id="report-form" method="post" action="<?= $link->url('report.save') ?>"
          data-draft-key="<?= $isNew ? e('report-draft-' . $user->getId() . '-' . $project->getId()) : '' ?>">
      <!-- Shown by report-form.js when it finds a saved draft -->
      <p class="draft-note" id="draft-note" role="status" hidden>
        Your unsent report was restored.
        <button class="btn btn--small" id="draft-discard" type="button">Discard draft</button>
      </p>
      <?= \App\Helpers\Csrf::field() ?>
      <?php if (count($errors) > 0) : ?>
        <div class="form-errors" role="alert">
          <p class="form-errors__title">The report could not be saved:</p>
          <ul class="form-errors__list">
            <?php foreach ($errors as $error) : ?>
              <li><?= e($error) ?></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif ?>

      <!-- Empty for a new report, the report's id when editing -->
      <input type="hidden" name="id" value="<?= e($report->getId()) ?>">
      <input type="hidden" name="project" value="<?= e($project->getId()) ?>">

      <div class="field">
        <label class="field__label" for="title">Title</label>
        <input class="input" type="text" id="title" name="title" value="<?= e($report->getTitle()) ?>"
               maxlength="200" required placeholder="e.g. Game crashes when loading a saved position">
      </div>

      <div class="report-form__grid">
        <div class="field">
          <label class="field__label" for="type">Type</label>
          <div class="select">
            <select id="type" name="type" required>
              <option value="" disabled <?= $report->getType() === null ? 'selected' : '' ?>>Choose type</option>
              <?php foreach (Report::TYPES as $code => $label) : ?>
                <option value="<?= e($code) ?>" <?= $report->getType() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach ?>
            </select>
          </div>
        </div>

        <div class="field">
          <label class="field__label" for="severity">Severity</label>
          <div class="select">
            <select id="severity" name="severity" required>
              <option value="" disabled <?= $report->getSeverity() === null ? 'selected' : '' ?>>Choose severity</option>
              <?php foreach (Report::SEVERITIES as $code => $label) : ?>
                <option value="<?= e($code) ?>" <?= $report->getSeverity() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach ?>
            </select>
          </div>
        </div>

        <!-- Only the owner changes the status; the controller ignores the field for others anyway -->
        <?php if ($user->canManageProject($project)) : ?>
        <div class="field">
          <label class="field__label" for="status">Status</label>
          <div class="select">
            <select id="status" name="status" required>
              <?php foreach (Report::STATUSES as $code => $label) : ?>
                <option value="<?= e($code) ?>" <?= $report->getStatus() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach ?>
            </select>
          </div>
        </div>
        <?php endif ?>

        <div class="field">
          <label class="field__label" for="buildId">Build</label>
          <div class="select">
            <select id="buildId" name="buildId" required>
              <option value="" disabled <?= $report->getBuildId() === null ? 'selected' : '' ?>>Choose build</option>
              <?php foreach ($builds as $build) : ?>
                <option value="<?= e($build->getId()) ?>" <?= $report->getBuildId() === $build->getId() ? 'selected' : '' ?>>
                  <?= e($build->getVersion() . ' · ' . $build->getPlatformLabel()) ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>
        </div>
      </div>

      <div class="field">
        <label class="field__label" for="description">Description</label>
        <textarea class="input" id="description" name="description" rows="8" maxlength="<?= Report::DESCRIPTION_MAX ?>"
                  aria-describedby="description-hint"><?= e($report->getDescription()) ?></textarea>
        <p class="field__hint" id="description-hint">What happened and what you expected.</p>
      </div>

        <div class="field">
          <label class="field__label" for="steps">Steps to reproduce</label>
          <textarea class="input" id="steps" name="steps" rows="5" maxlength="<?= Report::DESCRIPTION_MAX ?>"
                    placeholder="1. Open the second cave…"><?= e($report->getSteps()) ?></textarea>
      </div>

      <div class="report-form__actions">
        <button class="btn btn--primary" type="submit"><?= $isNew ? 'Create report' : 'Save changes' ?></button>
        <a class="btn" href="<?= $link->url('report.index', ['project' => $project->getId()]) ?>">Cancel</a>
      </div>
    </form>
  </div>
</div>