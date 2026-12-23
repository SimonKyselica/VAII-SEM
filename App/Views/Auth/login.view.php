<?php

/** @var string|null $message */
/** @var string $username */
/** @var \Framework\Support\LinkGenerator $link */
?>

<form class="card auth-card" method="post" action="<?= $link->url('auth.login') ?>">
  <?= \App\Helpers\Csrf::field() ?>
  <h1 class="auth-card__title">Log in</h1>

  <?php if ($message !== null) : ?>
    <div class="form-errors" role="alert">
      <p class="form-errors__title"><?= e($message) ?></p>
    </div>
  <?php endif ?>

  <div class="field">
    <label class="field__label" for="username">Username</label>
    <input class="input" type="text" id="username" name="username" value="<?= e($username) ?>"
           required autofocus autocomplete="username">
  </div>

  <div class="field">
    <label class="field__label" for="password">Password</label>
    <input class="input" type="password" id="password" name="password" required autocomplete="current-password">
  </div>

  <button class="btn btn--primary" type="submit">Log in</button>

  <p class="auth-card__switch">No account yet? <a href="<?= $link->url('auth.register') ?>">Sign up</a></p>
</form>