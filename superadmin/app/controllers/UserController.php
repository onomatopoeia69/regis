<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Users;
use App\Models\Employee;
use App\Core\Session;

class UserController extends Controller
{
  

    private function flash(string $type, string $message): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    private function redirectUsers(): void
    {
        header('Location: ' . BASE_URL . '/users');
        exit;
    }

    public function index(): void
    {       
        $email = Session::get('email');
        $admin_name = Session::get('first_name'); 
        $parts = explode(" ", trim($admin_name));
        $firstName = $parts[0];
        $first_parts = substr($firstName, 0, 2);

         $user = Employee::find('1014'); 

        $this->render('users/index', [
            'users' => Users::getUsers(
                trim($_GET['search'] ?? ''),
                $_GET['status'] ?? '',
                (int)($_GET['role_id'] ?? 0)
            ),
            'user'=> $user,
            'name' => $admin_name,
            'first_two' => $first_parts,
            'email'=>$email,
            'roles' => Users::getRoles(),
            'stats' => Users::getStatistics()
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectUsers();
        }

        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'middle_name' => trim($_POST['middle_name'] ?? '') ?: null,
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'role_id' => (int)($_POST['role_id'] ?? 0),
            'status' => $_POST['status'] ?? 'active'
        ];

        $password = $_POST['password'] ?? '';

        $errors = $this->validateUser($data);

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($errors) {
            $this->flash('danger', implode(' ', $errors));
            $this->redirectUsers();
        }

        $data['password'] = password_hash($password, PASSWORD_DEFAULT);

        try {
            Users::createUser($data);

            $this->flash('success', 'User created successfully.');
        } catch (\PDOException $e) {
            $this->flash('danger', 'Unable to create user. Please check the submitted information.');
        }

        $this->redirectUsers();
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectUsers();
        }

        $existing = Users::getUser($id);

        if (!$existing) {
            $this->flash('danger', 'User account not found.');
            $this->redirectUsers();
        }

        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'middle_name' => trim($_POST['middle_name'] ?? '') ?: null,
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'role_id' => (int)($_POST['role_id'] ?? 0),
            'status' => $_POST['status'] ?? ''
        ];

        $errors = $this->validateUser($data, $id);

        $password = $_POST['password'] ?? '';

        if ($password !== '' && strlen($password) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        }

        if ($errors) {
            $this->flash('danger', implode(' ', $errors));
            $this->redirectUsers();
        }

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        try {
            Users::updateUser($id, $data);

            $this->flash('success', 'User account updated successfully.');
        } catch (\PDOException $e) {
            $this->flash('danger', 'Unable to update user account.');
        }

        $this->redirectUsers();
    }

    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectUsers();
        }

        if (!Users::getUser($id)) {
            $this->flash('danger', 'User account not found.');
            $this->redirectUsers();
        }

        try {
            Users::deleteUser($id);
            $this->flash('success', 'User account deleted successfully.');
        } catch (\PDOException $e) {
            $this->flash('danger', 'Unable to delete this account. It may be referenced by other records.');
        }

        $this->redirectUsers();
    }

    private function validateUser(array $data, int $excludeId = 0): array
    {
        $errors = [];

        if ($data['first_name'] === '') {
            $errors[] = 'First name is required.';
        }

        if ($data['last_name'] === '') {
            $errors[] = 'Last name is required.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        } elseif (Users::emailExists($data['email'], $excludeId)) {
            $errors[] = 'Email address is already in use.';
        }

        if ($data['username'] === '') {
            $errors[] = 'Username is required.';
        } elseif (Users::usernameExists($data['username'], $excludeId)) {
            $errors[] = 'Username is already in use.';
        }

        if (!Users::roleExists($data['role_id'])) {
            $errors[] = 'Please select a valid role.';
        }

        if (!in_array($data['status'], ['active', 'inactive', 'suspended'], true)) {
            $errors[] = 'Invalid account status.';
        }

        return $errors;
    }
}