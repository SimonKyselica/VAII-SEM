<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 *
 * This controller manages admin-related actions within the application.It extends the base controller functionality
 * provided by BaseController.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Authorizes actions in this controller.
     *
     * This method checks if the user is logged in, allowing or denying access to specific actions based
     * on the authentication state.
     *
     * @param string $action The name of the action to authorize.
     * @return bool Returns true if the user is logged in; false otherwise.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

        /**
     * Changes the role of an account and blocks or unblocks it.
     */
    public function update(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $account = User::getOne((int)$request->post('id')) ?? throw new HttpException(404);
        // The admin cannot lock themselves out. This also means that at least one admin always stays.
        if ($account->getId() === $this->user->getId()) {
            throw new HttpException(409, 'You cannot change your own account.');
        }

        $role = (string)$request->post('role');
        if (!array_key_exists($role, User::ROLES)) {
            throw new HttpException(400, 'Unknown role.');
        }

        $account->setRole($role);
        $account->setBlocked($request->post('blocked') === '1');
        $account->save();

        return $this->redirect($this->url('admin.index'));
    }

    /**
     * Displays the index page of the admin panel.
     *
     * This action requires authorization. It returns an HTML response for the admin dashboard or main page.
     *
     * @return Response Returns a response object containing the rendered HTML.
     */
    public function index(Request $request): Response
    {
        return $this->html(['users' => User::getAll(orderBy: '`createdAt` desc')]);
    }
}
