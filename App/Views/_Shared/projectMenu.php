<?php

// AI: partly generated with Claude (Anthropic): links to the pages of one game.

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var string $activeItem Set by the view before the require: 'Main', 'Build', 'Report' or 'Edit' */

$projectId = $project->getId();
$canViewReports = $user->isLoggedIn() && $user->canViewReports($project);
?>
<aside class="project-menu" aria-label="Project">
  <div class="project-card">
    <img class="project-card__cover" src="<?= $link->asset($project->getCoverPath()) ?>" alt="" width="56" height="56">
    <div>
      <p class="project-card__name"><?= e($project->getName()) ?></p>
      <p class="project-card__meta"><?= e($project->getGenreLabel()) ?></p>
    </div>
  </div>
  <nav class="project-nav" aria-label="Project menu">
    <ul class="project-nav__list">
      <li><a class="project-nav__link" href="<?= $link->url('project.show', ['id' => $projectId]) ?>"<?= $activeItem === 'Main' ? ' aria-current="page"' : '' ?>>Overview</a></li>
      <li><a class="project-nav__link" href="<?= $link->url('build.index', ['project' => $projectId]) ?>"<?= $activeItem === 'Build' ? ' aria-current="page"' : '' ?>>Builds</a></li>
      <!-- Always in the HTML, so projects.js can show it right after joining. The server checks the permission anyway. -->
      <li data-testers-only <?= $canViewReports ? '' : 'hidden' ?>><a class="project-nav__link" href="<?= $link->url('report.index', ['project' => $projectId]) ?>"<?= $activeItem === 'Report' ? ' aria-current="page"' : '' ?>>Reports</a></li>
      <?php if ($user->isLoggedIn() && $user->canManageProject($project)) : ?>
        <li><a class="project-nav__link" href="<?= $link->url('questionnaire.index', ['project' => $projectId]) ?>"<?= $activeItem === 'Questionnaire' ? ' aria-current="page"' : '' ?>>Questionnaires</a></li>
        <li><a class="project-nav__link" href="<?= $link->url('project.edit', ['id' => $projectId]) ?>"<?= $activeItem === 'Edit' ? ' aria-current="page"' : '' ?>>Edit game</a></li>
      <?php endif ?>
    </ul>
  </nav>
</aside>