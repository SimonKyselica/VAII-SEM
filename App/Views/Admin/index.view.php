<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User[] $users */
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
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $account) : ?>
        <tr>
          <td><?= e($account->getUsername()) ?></td>
          <td><?= e($account->getEmail()) ?></td>
          <td><?= e($account->getRoleLabel()) ?></td>
          <td><?= e(date('M j, Y', strtotime($account->getCreatedAt()))) ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>