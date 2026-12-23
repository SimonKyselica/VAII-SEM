<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User[] $users */
/** @var \Framework\Auth\AppUser $user */
?>

<header class="page-header">
  <div class="page-header__row">
    <div>
      <h1 class="page-header__title">Users</h1>
      <p class="page-header__lead">All accounts. Only the administrator can see this page.</p>
    </div>
  </div>
</header>

<div class="table-card">
  <table class="reports">
    <caption class="visually-hidden">User accounts</caption>
    <thead>
      <tr>
        <th scope="col">Username</th>
        <th scope="col">E-mail</th>
        <th scope="col">Role</th>
        <th scope="col">Registered</th>
        <th scope="col">Access</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $account) : ?>
        <?php $formId = 'user-' . $account->getId(); $isMe = $account->getId() === $user->getId() ?>
        <tr>
          <td><?= e($account->getUsername()) ?></td>
          <td><?= e($account->getEmail()) ?></td>
          <td>
            <?php if ($isMe) : ?>
              <?= e($account->getRoleLabel()) ?>
            <?php else : ?>
              <div class="select">
                <select name="role" form="<?= e($formId) ?>" aria-label="Role of <?= e($account->getUsername()) ?>">
                  <?php foreach (\App\Models\User::ROLES as $code => $label) : ?>
                    <option value="<?= e($code) ?>" <?= $account->getRole() === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            <?php endif ?>
          </td>
          <td><?= e(date('M j, Y', strtotime($account->getCreatedAt()))) ?></td>
                    <td>
            <?php if (!$isMe) : ?>
              <label>
                <input type="checkbox" name="blocked" value="1" form="<?= e($formId) ?>" <?= $account->isBlocked() ? 'checked' : '' ?>>
                Blocked
              </label>
            <?php endif ?>
          </td>
          <td>
            <?php if (!$isMe) : ?>
              <form id="<?= e($formId) ?>" method="post" action="<?= $link->url('admin.update') ?>">
                <?= \App\Helpers\Csrf::field() ?>
                <input type="hidden" name="id" value="<?= e($account->getId()) ?>">
                <button class="btn btn--small" type="submit">Save</button>
              </form>
            <?php endif ?>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>