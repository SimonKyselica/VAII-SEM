<?php
// AI: partly generated with Claude (Anthropic): link to the game.

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Build[] $builds */

// The page is public: for a guest, $user->can…() would throw, so isLoggedIn() goes first
$canManage = $user->isLoggedIn() && $user->canManageProject($project);
$canViewReports = $user->isLoggedIn() && $user->canViewReports($project);
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li aria-current="page">Builds</li>
    </ol>
  </nav>
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title">Builds</h1>
      <p class="page-header__lead">Test versions of the game. Every report belongs to one build.</p>
    </div>
    <?php if($canManage) : ?>
    <div class="page-header__actions">
      <a class="btn btn--primary" href="<?= $link->url('build.add', ['project' => $project->getId()]) ?>">New build</a>
    </div>
    <?php endif ?>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Build'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <div class="table-card">
      <table class="reports">
        <caption class="visually-hidden">Builds of <?= e($project->getName()) ?></caption>
        <thead>
          <tr>
            <th scope="col">Version</th>
            <th scope="col">Released</th>
            <th scope="col">Changelog</th>
            <th scope="col">Reports</th>
            <?php if($canManage) : ?>
            <th scope="col">Actions</th>
            <?php endif ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($builds as $build) : ?>
            <?php $reports = $build->getReports() ?>
            <tr>
              <td>
                <span class="reports__version"><?= e($build->getVersion()) ?></span>
                <span class="reports__platform"><?= e($build->getPlatformLabel()) ?></span>
              </td>
              <td><?= e(date('M j, Y', strtotime($build->getReleasedAt()))) ?></td>
              <td>
                <?= e($build->getChangelog()) ?>
                <?php if ($build->getDownloadUrl() !== '') : ?>
                <br><a href="<?= e($build->getDownloadUrl()) ?>" target="_blank" rel="noopener">Download</a>
                <?php endif ?>
                <?php if ($user->isLoggedIn() && $user->canFillQuestionnaire($build)) : ?>
                  <br><a href="<?= $link->url('submission.add', ['build' => $build->getId()]) ?>">Fill in the questionnaire</a>
                <?php endif ?>
              </td>
              <td>
                <?php $reportsLabel = count($reports) . (count($reports) === 1 ? ' report' : ' reports') ?>
                <?php if ($canViewReports) : ?>
                  <!-- The report list filtered to this build -->
                  <a href="<?= $link->url('report.index', ['project' => $project->getId(), 'build' => $build->getId()]) ?>"><?= $reportsLabel ?></a>
                <?php else : ?>
                  <?= $reportsLabel ?>
                <?php endif ?>
              </td>
              <?php if($canManage) : ?>
              <td>
                <div class="row-actions">
                <a class="btn btn--small" href="<?= $link->url('build.edit', ['id' => $build->getId()]) ?>">Edit</a>
                <?php if (count($reports) === 0) : ?>
                    <!-- A build with reports cannot be deleted, so the button is shown only for empty builds -->
                    <form method="post" action="<?= $link->url('build.delete') ?>" data-confirm="Delete build <?= e($build->getVersion()) ?>?">
                      <?= \App\Helpers\Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= e($build->getId()) ?>">
                    <button class="btn btn--small btn--danger" type="submit">Delete</button>
                    </form>
                <?php endif ?>
                </div>
              </td>
              <?php endif ?>
            </tr>
          <?php endforeach ?>
          <?php if (count($builds) === 0) : ?>
            <tr>
              <td colspan="<?= $canManage ? 5 : 4 ?>">No builds yet.</td>
            </tr>
          <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>
</div>