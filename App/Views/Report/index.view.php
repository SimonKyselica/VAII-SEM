<?php

use App\Models\Report;

// AI: partly generated with Claude (Anthropic): link to the game and the status select.

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Report[] $reports */
/** @var \App\Models\Build[] $builds */
?>

<!-- Page header: breadcrumbs, title, actions -->
<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li aria-current="page">Reports</li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title">Reports</h1>
      <p class="page-header__lead">Bugs and feedback from testers across all builds of the project</p>
    </div>
    <div class="page-header__actions">
      <?php if($user->canCreateReport($project)) : ?>
      <a class="btn btn--primary" href="<?= $link->url('report.add', ['project' => $project->getId()]) ?>">New report</a>
      <?php endif ?>
    </div>
  </div>
</header>

<div class="project-layout">
  <!-- Project menu -->
  <?php $activeItem = 'Report'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <!-- Filters -->
    <form class="report-filters" id="filters" action="<?= $link->url('report.index') ?>" method="get" role="search" aria-label="Filter reports">
      <!-- A GET form drops ?c=report from its action, so the controller is sent as a hidden field -->
      <input type="hidden" name="c" value="report">
      <input type="hidden" name="project" value="<?= e($project->getId()) ?>">
      <fieldset class="status-tabs">
        <legend class="visually-hidden">Report status</legend>
        <label class="status-tab">
          <input type="radio" name="status" value="" checked>
          All
          <span class="status-tab__count" data-count-for=""></span>
        </label>
        <label class="status-tab">
          <input type="radio" name="status" value="new">
          <span class="icon icon--new" aria-hidden="true"></span>
          New
          <span class="status-tab__count" data-count-for="new"></span>
        </label>
        <label class="status-tab">
          <input type="radio" name="status" value="confirmed">
          <span class="icon icon--confirmed" aria-hidden="true"></span>
          Confirmed
          <span class="status-tab__count" data-count-for="confirmed"></span>
        </label>
        <label class="status-tab">
          <input type="radio" name="status" value="in_progress">
          <span class="icon icon--progress" aria-hidden="true"></span>
          In progress
          <span class="status-tab__count" data-count-for="in_progress"></span>
        </label>
        <label class="status-tab">
          <input type="radio" name="status" value="fixed">
          <span class="icon icon--fixed" aria-hidden="true"></span>
          Fixed
          <span class="status-tab__count" data-count-for="fixed"></span>
        </label>
        <label class="status-tab">
          <input type="radio" name="status" value="rejected">
          <span class="icon icon--rejected" aria-hidden="true"></span>
          Rejected
          <span class="status-tab__count" data-count-for="rejected"></span>
        </label>
      </fieldset>

      <div class="filter-panel">
        <div class="filter-grid">
          <div class="field field--search">
            <label class="field__label" for="filter-q">Search in title</label>
            <div class="input-icon">
              <span class="icon icon--search" aria-hidden="true"></span>
              <input class="input" type="search" id="filter-q" name="q" placeholder="e.g. crash, ladder, sound…">
            </div>
          </div>
          <div class="field">
            <label class="field__label" for="filter-build">Build</label>
            <div class="select">
              <select id="filter-build" name="build">
                <option value="">All builds</option>
                <?php foreach ($builds as $build) : ?>
                  <option value="<?= e($build->getId()) ?>"><?= e($build->getVersion()) ?></option>
                <?php endforeach ?>
              </select>
            </div>
          </div>
          <div class="field">
            <label class="field__label" for="filter-type">Type</label>
            <div class="select">
              <select id="filter-type" name="type">
                <option value="">All types</option>
                <option value="bug">Bug</option>
                <option value="crash">Crash</option>
                <option value="suggestion">Suggestion</option>
                <option value="other">Other</option>
              </select>
            </div>
          </div>
          <div class="field">
            <label class="field__label" for="filter-severity">Severity</label>
            <div class="select">
              <select id="filter-severity" name="severity">
                <option value="">All</option>
                <option value="critical">Critical</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
              </select>
            </div>
          </div>
        </div>

        <div class="filter-tags">
          <button class="filter-reset" type="reset">Clear filters</button>
        </div>

        <!-- reports.js filters the table while you type; the button lets Enter submit when JavaScript is off -->
        <button class="visually-hidden" type="submit">Filter</button>
      </div>
    </form>

    <!-- Report list -->
    <section aria-labelledby="reports-title">
      <h2 class="visually-hidden" id="reports-title">Report list</h2>

      <div class="results-bar">
        <p class="results-bar__count" id="results-count" aria-live="polite">
          Showing <strong><?= count($reports) ?></strong> <span data-noun><?= count($reports) === 1 ? 'report' : 'reports' ?></span>
        </p>
        <div class="sort">
          <label class="sort__label" for="sort">Sort by</label>
          <div class="select">
            <select id="sort" name="sort" form="filters">
              <option value="newest">Newest</option>
              <option value="oldest">Oldest</option>
              <option value="severity">Highest severity</option>
              <option value="title">Title A-Z</option>
            </select>
          </div>
        </div>
      </div>

      <p class="form-errors" id="status-error" role="alert" hidden></p>

      <div class="table-card">
        <table class="reports" id="report-table" data-status-url="<?= $link->url('report.status') ?>">
          <caption class="visually-hidden">Reports of <?= e($project->getName()) ?></caption>
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Report</th>
              <th scope="col">Type</th>
              <th scope="col">Severity</th>
              <th scope="col">Build</th>
              <th scope="col">Status</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reports as $report) : ?>
              <tr data-id="<?= e($report->getId()) ?>"
                  data-status="<?= e($report->getStatus()) ?>"
                  data-type="<?= e($report->getType()) ?>"
                  data-severity="<?= e($report->getSeverity()) ?>"
                  data-build="<?= e($report->getBuildId()) ?>"
                  data-created="<?= e($report->getCreatedAt()) ?>">
                <td class="reports__id">#<?= e($report->getId()) ?></td>
                <td class="reports__title">
                  <?php if ($user->canEditReport($report)) : ?>
                    <a class="report-link" href="<?= $link->url('report.edit', ['id' => $report->getId()]) ?>"><?= e($report->getTitle()) ?></a>
                  <?php else : ?>
                    <!-- reports.js reads the title from .report-link, so the class stays on the plain text -->
                    <span class="report-link"><?= e($report->getTitle()) ?></span>
                  <?php endif ?>
                  <div class="report-meta">
                    <span>by <?= e($report->getAuthor()?->getName()) ?></span>
                    <span><time datetime="<?= e(date('Y-m-d\TH:i', strtotime($report->getCreatedAt()))) ?>"><?= e(date('M j, Y', strtotime($report->getCreatedAt()))) ?></time></span>
                  </div>
                </td>
                <td class="reports__type"><?= e($report->getTypeLabel()) ?></td>
                <td class="reports__severity"><span class="severity severity--<?= e($report->getSeverity()) ?>"><?= e($report->getSeverityLabel()) ?></span></td>
                <?php $build = $report->getBuild() ?>
                <td class="reports__build" data-label="Build">
                  <span class="reports__version"><?= e($build?->getVersion()) ?></span>
                  <span class="reports__platform"><?= e($build?->getPlatformLabel()) ?></span>
                </td>
                <td class="reports__status" data-label="Status">
                  <?php if ($user->canManageProject($project)) : ?>
                    <!-- reports.js saves the change right away -->
                    <div class="select select--compact select--status">
                      <select data-status-select aria-label="Status of report #<?= e($report->getId()) ?>">
                        <?php foreach (Report::STATUSES as $code => $label) : ?>
                          <option value="<?= e($code) ?>" <?= $report->getStatus() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach ?>
                      </select>
                    </div>
                  <?php else : ?>
                    <?= e($report->getStatusLabel()) ?>
                  <?php endif ?>
                </td>
                <td class="reports__actions" data-label="Actions">
                  <div class="row-actions">
                    <?php if($user->canEditReport($report)) : ?>
                    <a class="btn btn--small" href="<?= $link->url('report.edit', ['id' => $report->getId()]) ?>">Edit</a>
                    <?php endif ?>
                    <?php if($user->canDeleteReport($report)) : ?>
                    <!-- Deleting changes data, so it is a small POST form, not a link -->
                    <form method="post" action="<?= $link->url('report.delete') ?>" data-confirm="Delete report #<?= e($report->getId()) ?>?">
                      <input type="hidden" name="id" value="<?= e($report->getId()) ?>">
                      <button class="btn btn--small btn--danger" type="submit">Delete</button>
                    </form>
                    <?php endif ?>
                  </div>
                </td>
              </tr>
            <?php endforeach ?>
            <?php if (count($reports) === 0) : ?>
              <tr>
                <td colspan="7">No reports yet.</td>
              </tr>
            <?php endif ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>