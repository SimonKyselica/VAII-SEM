<?php

// AI: generated with Claude (Anthropic).

/** @var \App\Models\Project $project */
/** @var \App\Models\Report $report */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$build = $report->getBuild();
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li><a href="<?= $link->url('report.index', ['project' => $project->getId()]) ?>">Reports</a></li>
      <li aria-current="page">#<?= e($report->getId()) ?></li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title"><?= e($report->getTitle()) ?></h1>
      <p class="page-header__lead">by <?= e($report->getAuthor()?->getName()) ?> · <?= e(date('M j, Y', strtotime($report->getCreatedAt()))) ?></p>
    </div>
    <div class="page-header__actions">
      <?php if ($user->canEditReport($report)) : ?>
        <a class="btn" href="<?= $link->url('report.edit', ['id' => $report->getId()]) ?>">Edit</a>
      <?php endif ?>
      <?php if ($user->canDeleteReport($report)) : ?>
        <form method="post" action="<?= $link->url('report.delete') ?>" data-confirm="Delete report #<?= e($report->getId()) ?>?">
          <input type="hidden" name="id" value="<?= e($report->getId()) ?>">
          <button class="btn btn--danger" type="submit">Delete</button>
        </form>
      <?php endif ?>
    </div>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Report'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <section class="card" aria-label="Report">
      <dl class="report-facts">
        <div><dt>Status</dt><dd><?= e($report->getStatusLabel()) ?></dd></div>
        <div><dt>Type</dt><dd><?= e($report->getTypeLabel()) ?></dd></div>
        <div><dt>Severity</dt><dd><span class="severity severity--<?= e($report->getSeverity()) ?>"><?= e($report->getSeverityLabel()) ?></span></dd></div>
        <div><dt>Build</dt><dd><?= e($build?->getVersion()) ?> · <?= e($build?->getPlatformLabel()) ?></dd></div>
      </dl>

      <h2 class="section__title">Description</h2>
      <p class="report-text"><?= e($report->getDescription() ?: 'No description.') ?></p>
        <?php if ($report->getSteps() !== '') : ?>
        <h2 class="section__title">Steps to reproduce</h2>
        <p class="report-text"><?= e($report->getSteps()) ?></p>
      <?php endif ?>
    </section>
  </div>
</div>