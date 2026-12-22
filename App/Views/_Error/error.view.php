<?php

// AI: generated with Claude (Anthropic).

/** @var \Framework\Http\HttpException $exception */
/** @var bool $showDetail */
/** @var \Framework\Support\LinkGenerator $link */

// What the user can do about it. Other codes show only the message of the exception.
$hints = [
    403 => 'You do not have permission to do this.',
    404 => 'This page does not exist, or it has been deleted.',
    500 => 'Something went wrong on our side. Try it again later.',
];
$code = $exception->getCode();
?>

<section class="card auth-card">
  <p class="field__hint">Error <?= e($code) ?></p>
  <h1 class="auth-card__title"><?= e($exception->getMessage()) ?></h1>
  <?php if (isset($hints[$code])) : ?>
    <p><?= e($hints[$code]) ?></p>
  <?php endif ?>
  <a class="btn btn--primary" href="<?= $link->url('home.index') ?>">Back to the catalog</a>
</section>

<?php
// Only for development, see Configuration::SHOW_EXCEPTION_DETAILS
for ($detail = $showDetail ? $exception : null; $detail !== null; $detail = $detail->getPrevious()) : ?>
  <section class="section">
    <p><?= e(get_class($detail)) ?>: <strong><?= e($detail->getMessage()) ?></strong></p>
    <p>in file <strong><?= e($detail->getFile()) ?></strong> at line <strong><?= e($detail->getLine()) ?></strong></p>
    <pre><?= e($detail->getTraceAsString()) ?></pre>
  </section>
<?php endfor ?>
