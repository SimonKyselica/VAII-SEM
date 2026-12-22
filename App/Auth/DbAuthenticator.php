<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\AppUser;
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

    /** The logged-in user of this request, null until somebody asks for it */
    private ?AppUser $current = null;

    /**
     * The session remembers the account as it was at login. It is loaded again from the database in every request,
     * so a new role or a block works immediately.
     */
    public function getUser(): AppUser
    {
        if ($this->current === null) {
            // Guest first: if the database fails below, the error page asks again and must not fail too
            $this->current = new AppUser();
            $identity = parent::getUser()->getIdentity();

            $account = $identity instanceof User ? User::getOne($identity->getId()) : null;
            if ($account !== null && !$account->isBlocked()) {
                $this->current = new AppUser($account);
            }
        }
        return $this->current;
    }

    /**
     * Returns the user if the username exists and the password matches its hash, otherwise null.
     */
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('`username` = ?', [$username], limit: 1)[0] ?? null;
        if ($user !== null && $user->verifyPassword($password) && !$user->isBlocked()) {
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
        $this->current = null; // the next getUser() reads the new session
        if ($loggedIn) {
            // An id that someone knew before the login (e.g. planted in a link) becomes worthless: session fixation
            session_regenerate_id(true);
        }
        return $loggedIn;
    }
}
