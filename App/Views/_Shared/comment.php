<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Comment $comment Set by the view before the require */
?>
<li class="comment">
  <p class="comment__meta">
    <strong><?= e($comment->getAuthor()?->getName()) ?></strong>
    <time datetime="<?= e(date('Y-m-d\TH:i', strtotime($comment->getCreatedAt()))) ?>"><?= e(date('M j, Y H:i', strtotime($comment->getCreatedAt()))) ?></time>
  </p>
  <p class="report-text"><?= e($comment->getText()) ?></p>
  <?php if ($user->canDeleteComment($comment)) : ?>
    <form method="post" action="<?= $link->url('comment.delete') ?>" data-confirm="Delete this comment?">
      <?= \App\Helpers\Csrf::field() ?>
      <input type="hidden" name="id" value="<?= e($comment->getId()) ?>">
      <button class="btn btn--small btn--danger" type="submit">Delete</button>
    </form>
  <?php endif ?>
</li>