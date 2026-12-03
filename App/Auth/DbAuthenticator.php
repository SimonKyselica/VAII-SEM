<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class DbAuthenticator
 * Logs users in with the accounts from the `users` table.
 *
 * Storing the identity in the session, logout() and getUser() are inherited from the framework's SessionAuthenticator;
 * this class only says how to check a username and a password.
 *
 * @package App\Auth
 */
class DbAuthenticator extends SessionAuthenticator
{
    /**
     * Returns the user if the username exists and the password matches its hash, otherwise null.
     */
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('`username` = ?', [$username], limit: 1)[0] ?? null;
        if ($user !== null && $user->verifyPassword($password)) {
            return $user;
        }
        return null;
    }

    /**
     * Logs the user in, then gives the session a new id.
     */
    public function login(string $username, string $password): bool
    {
        $loggedIn = parent::login($username, $password);
        if ($loggedIn) {
            // An id that someone knew before the login (e.g. planted in a link) becomes worthless: session fixation
            session_regenerate_id(true);
        }
        return $loggedIn;
    }
}
