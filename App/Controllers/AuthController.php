<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 * Login, sign-up and logout. All actions are public (authorize() from BaseController returns true).
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * ?c=auth only redirects to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * GET shows the sign-up form, POST creates the account and logs the new user in.
     */
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('report.index'));
        }

        // Not $user: that name is taken in views by the logged-in user (AppUser)
        $account = new User();
        $errors = [];

        if ($request->isPost()) {
            $account->setFromRequest($request); // only username and email (User::$fillable)
            $account->setUsername(trim((string)$account->getUsername()));
            $account->setEmail(trim((string)$account->getEmail()));
            $account->setRole((string)$request->post('role'));
            $password = (string)$request->post('password');

            $errors = $this->validateRegistration($account, $password, (string)$request->post('passwordAgain'));
            if (count($errors) === 0) {
                $account->setPassword($password); // only the hash goes to the database
                $account->setCreatedAt(date('Y-m-d H:i:s'));
                $account->save();

                $this->app->getAuthenticator()->login($account->getUsername(), $password);
                return $this->redirect($this->url('report.index'));
            }
        }

        return $this->html(['account' => $account, 'errors' => $errors]);
    }

    /**
     * GET shows the login form, POST tries to log in.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('report.index'));
        }

        $username = trim((string)$request->post('username'));
        $message = null;

        if ($request->isPost()) {
            if ($this->app->getAuthenticator()->login($username, (string)$request->post('password'))) {
                return $this->redirect($this->url('report.index'));
            }
            // The same message for a wrong name and a wrong password, so nobody can find out which names exist
            $message = 'Wrong username or password.';
        }

        return $this->html(['message' => $message, 'username' => $username]);
    }

    /**
     * Logs the user out. Only POST
     */
    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

        /**
     * @return string[] Error messages for the user, empty if everything is valid.
     */
    private function validateRegistration(User $account, string $password, string $passwordAgain): array
    {
        $errors = [];

        if (preg_match('/^[A-Za-z0-9._-]{3,50}$/', $account->getUsername()) !== 1) {
            $errors[] = 'Username must have 3–50 characters: letters without accents, digits, dot, dash or underscore.';
        } elseif (User::getCount('`username` = ?', [$account->getUsername()]) > 0) {
            $errors[] = 'This username is already taken.';
        }

        if (filter_var($account->getEmail(), FILTER_VALIDATE_EMAIL) === false || mb_strlen($account->getEmail()) > 255) {
            $errors[] = 'Enter a valid e-mail address.';
        } elseif (User::getCount('`email` = ?', [$account->getEmail()]) > 0) {
            $errors[] = 'An account with this e-mail already exists.';
        }

        // The role comes from the browser, so someone can send role=admin; only the offered roles are accepted
        if (!in_array($account->getRole(), User::SIGNUP_ROLES, true)) {
            $errors[] = 'Choose an account type.';
        }

        // bcrypt uses only the first 72 bytes of a password, so a longer one would be silently cut
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Password must have 8–72 characters.';
        } elseif ($password !== $passwordAgain) {
            $errors[] = 'The passwords do not match.';
        }

        return $errors;
    }
}