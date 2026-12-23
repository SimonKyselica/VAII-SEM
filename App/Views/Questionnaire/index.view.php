<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Project $project */
/** @var \App\Models\Questionnaire[] $questionnaires */
?>

<header class="page-header">
  <nav class="breadcrumbs" aria-label="Breadcrumbs">
    <ol class="breadcrumbs__list">
      <li><a href="<?= $link->url('home.index') ?>">Catalog</a></li>
      <li><a href="<?= $link->url('project.show', ['id' => $project->getId()]) ?>"><?= e($project->getName()) ?></a></li>
      <li aria-current="page">Questionnaires</li>
    </ol>
  </nav>
  <div class="page-header__row">
    <h1 class="page-header__title">Questionnaires</h1>
    <div class="page-header__actions">
      <a class="btn btn--primary" href="<?= $link->url('questionnaire.add', ['project' => $project->getId()]) ?>">New questionnaire</a>
    </div>
  </div>
</header>

<div class="project-layout">
  <?php $activeItem = 'Questionnaire'; require __DIR__ . '/../_Shared/projectMenu.php' ?>

  <div class="project-content">
    <div class="table-card">
      <table class="reports">
        <caption class="visually-hidden">Questionnaires of <?= e($project->getName()) ?></caption>
        <thead>
          <tr>
            <th scope="col">Title</th>
            <th scope="col">Questions</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($questionnaires as $questionnaire) : ?>
            <tr>
              <td class="questionnaire-title"><?= e($questionnaire->getTitle()) ?></td>
              <td><?= count($questionnaire->getQuestions()) ?></td>
              <td>
                <div class="row-actions">
                  <a class="btn btn--small" href="<?= $link->url('questionnaire.results', ['id' => $questionnaire->getId()]) ?>">Answers</a>
                  <?php if (!$questionnaire->isLocked()) : ?>
                    <a class="btn btn--small" href="<?= $link->url('questionnaire.edit', ['id' => $questionnaire->getId()]) ?>">Edit</a>
                    <form method="post" action="<?= $link->url('questionnaire.delete') ?>" data-confirm="Delete questionnaire <?= e($questionnaire->getTitle()) ?>?">
                      <?= \App\Helpers\Csrf::field() ?>
                      <input type="hidden" name="id" value="<?= e($questionnaire->getId()) ?>">
                      <button class="btn btn--small btn--danger" type="submit">Delete</button>
                    </form>
                  <?php endif ?>
                </div>
              </td>
            </tr>
          <?php endforeach ?>
          <?php if (count($questionnaires) === 0) : ?>
            <tr>
              <td colspan="3">No questionnaires yet.</td>
            </tr>
          <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>
</div>