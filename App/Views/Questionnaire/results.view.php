<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Questionnaire $questionnaire */
/** @var \App\Models\Build[] $builds */
/** @var array[] $averages */
/** @var array[] $textAnswers */
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li><a href="<?= $link->url('questionnaire.index', ['project' => $project->getId()]) ?>">Questionnaires</a></li>
      <li aria-current="page">Answers</li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title"><?= e($questionnaire->getTitle()) ?></h1>
      <p class="page-header__lead">Answers of testers, the newest build first.</p>
    </div>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Questionnaire'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <?php foreach ($builds as $build) : ?>
      <?php
      $ofBuild = fn (array $row) => (int)$row['buildId'] === $build->getId();
      $count = $questionnaire->countSubmissions($build);
      ?>
      <section class="section card" aria-labelledby="build-<?= e($build->getId()) ?>">
        <h2 class="section__title" id="build-<?= e($build->getId()) ?>"><?= e($build->getVersion()) ?> · <?= e($build->getPlatformLabel()) ?></h2>
        <p><?= $count ?> <?= $count === 1 ? 'tester' : 'testers' ?> answered.</p>

        <dl class="results">
          <?php foreach (array_filter($averages, $ofBuild) as $row) : ?>
            <div>
              <dt><?= e($row['question']) ?></dt>
              <dd>
                <meter min="0" max="5" value="<?= e($row['average']) ?>"><?= e($row['average']) ?></meter>
                <strong><?= e($row['average']) ?></strong> / 5
              </dd>
            </div>
          <?php endforeach ?>
          <?php foreach (array_filter($textAnswers, $ofBuild) as $row) : ?>
            <div>
              <dt><?= e($row['question']) ?></dt>
              <dd class="report-text"><?= e($row['answer']) ?> <span class="field__hint">– <?= e($row['username']) ?></span></dd>
            </div>
          <?php endforeach ?>
        </dl>
      </section>
    <?php endforeach ?>
    <?php if (count($builds) === 0) : ?>
      <p>No build uses this questionnaire yet. Choose it in the form of a build.</p>
    <?php endif ?>
  </div>
</div>