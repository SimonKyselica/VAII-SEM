<?php

// AI: partly generated with Claude (Anthropic): browser validation of the username.

/** @var \App\Models\User $account */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>

<form class="card auth-card" method="post" action="<?= $link->url('auth.register') ?>">
  <?= \App\Helpers\Csrf::field() ?>
  <h1 class="auth-card__title">Sign up</h1>

  <?php if (count($errors) > 0) : ?>
    <div class="form-errors" role="alert">
      <p class="form-errors__title">The account could not be created:</p>
      <ul class="form-errors__list">
        <?php foreach ($errors as $error) : ?>
          <li><?= e($error) ?></li>
        <?php endforeach ?>
      </ul>
    </div>
  <?php endif ?>

  <div class="field">
    <label class="field__label" for="username">Username</label>
    <input class="input" type="text" id="username" name="username" value="<?= e($account->getUsername()) ?>"
           required minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" autocomplete="username"
           title="Letters without accents, digits, dot, dash or underscore" aria-describedby="username-hint">
    <p class="field__hint" id="username-hint">3–50 characters: letters without accents, digits, . _ -</p>
  </div>

  <div class="field">
    <label class="field__label" for="email">E-mail</label>
    <input class="input" type="email" id="email" name="email" value="<?= e($account->getEmail()) ?>"
           required maxlength="255" autocomplete="email">
  </div>

  <fieldset class="field role-choice">
    <legend class="field__label">Account type</legend>
    <label class="role-choice__option">
      <input type="radio" name="role" value="tester" required <?= $account->getRole() === 'tester' ? 'checked' : '' ?>>
      <span><b>Tester</b> – I want to play games before release and report bugs.</span>
    </label>
    <label class="role-choice__option">
      <input type="radio" name="role" value="developer" <?= $account->getRole() === 'developer' ? 'checked' : '' ?>>
      <span><b>Developer</b> – I want to publish builds of my game and collect feedback.</span>
    </label>
  </fieldset>

  <div class="field">
    <label class="field__label" for="password">Password</label>
    <input class="input" type="password" id="password" name="password" required minlength="8" maxlength="72"
           autocomplete="new-password" aria-describedby="password-hint">
    <p class="field__hint" id="password-hint">At least 8 characters.</p>
  </div>

  <div class="field">
    <label class="field__label" for="passwordAgain">Password again</label>
    <input class="input" type="password" id="passwordAgain" name="passwordAgain" required minlength="8" maxlength="72"
           autocomplete="new-password">
  </div>

  <button class="btn btn--primary" type="submit">Create account</button>

  <p class="auth-card__switch">Already have an account? <a href="<?= $link->url('auth.login') ?>">Log in</a></p>
</form>