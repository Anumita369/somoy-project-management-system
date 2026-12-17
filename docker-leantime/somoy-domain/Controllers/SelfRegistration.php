<?php

namespace Leantime\Domain\Somoy\Controllers;

use Leantime\Core\Controller\Controller;
use Leantime\Core\Controller\Frontcontroller as FrontcontrollerCore;
use Leantime\Domain\Auth\Models\Roles;
use Leantime\Domain\Auth\Services\Auth as AuthService;
use Leantime\Domain\Users\Repositories\Users;
use Symfony\Component\HttpFoundation\Response;

class SelfRegistration extends Controller
{
    private Users $users;

    private AuthService $authService;

    public function init(
        Users $users,
        AuthService $authService
    ): void {
        $this->users = $users;
        $this->authService = $authService;
    }

    public function get(array $params): Response
    {
        return $this->render();
    }

    public function post(array $params): Response
    {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $firstName = trim((string) ($_POST['firstname'] ?? ''));
        $lastName = trim((string) ($_POST['lastname'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');

        $values = compact('email', 'firstName', 'lastName');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->render($values, 'Enter a valid email address.');
        }

        if ($firstName === '') {
            return $this->render($values, 'Enter your first name.');
        }

        if (strlen($password) < 8) {
            return $this->render($values, 'Password must be at least 8 characters.');
        }

        if ($password !== $confirmation) {
            return $this->render($values, 'The passwords do not match.');
        }

        if ($this->users->usernameExist($email)) {
            return $this->render($values, 'An account with this email already exists.');
        }

        $userId = $this->users->addUser([
            'firstname' => $firstName,
            'lastname' => $lastName,
            'user' => $email,
            'password' => $password,
            'role' => (string) Roles::getRoleKey(Roles::$editor),
            'clientId' => '',
            'status' => 'A',
            'source' => 'somoy-self-registration',
        ]);

        if ($userId === false || ! $this->authService->login($email, $password)) {
            return $this->render($values, 'The account could not be created. Please try again.');
        }

        return FrontcontrollerCore::redirect(BASE_URL.'/dashboard/home');
    }

    private function render(array $values = [], string $error = ''): Response
    {
        $this->tpl->assign('values', array_merge([
            'email' => '',
            'firstName' => '',
            'lastName' => '',
        ], $values));
        $this->tpl->assign('registrationError', $error);

        return $this->tpl->display('somoy.register', 'entry');
    }
}
