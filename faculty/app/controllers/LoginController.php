<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\FacultyAccounts;
use App\Services\RateLimiter;
use App\Helper\Links;

class LoginController extends Controller
{
    public function index()
    {
        $this->render('/login');
    }

    public function login()
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);

        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';

        if ($username === '' || $password === '') {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Username and password are required.'
            ]);
            exit;
        }

        // Rate limiter
        $rate = new RateLimiter(5, 60);

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $key = "faculty-login:$username:$ip";

        if ($rate->tooManyAttempts($key)) {
            http_response_code(429);

            echo json_encode([
                'success' => false,
                'error_type' => 'rate_limit',
                'message' => 'Too many login attempts. Try again later.',
                'retry_after' => $rate->availableIn($key)
            ]);
            exit;
        }

        
        $account = FacultyAccounts::findByUsername($username);

        if (!$account) {
            $rate->hit($key);

            http_response_code(401);

            echo json_encode([
                'success' => false,
                'value' => $account,
                'message' => 'Invalid username or password.'
            ]);
            exit;
        }

        
        if ($account['account_status'] !== 'Active') {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Your instructor account is not active.'
            ]);
            exit;
        }

        // Check database account lock
        if (
            !empty($account['locked_until']) &&
            strtotime($account['locked_until']) > time()
        ) {
            http_response_code(423);

            echo json_encode([
                'success' => false,
                'error_type' => 'account_locked',
                'message' => 'Your account is temporarily locked. Please try again later.'
            ]);
            exit;
        }

        // Verify password
        if (!password_verify($password, $account['password'])) {

            FacultyAccounts::recordFailedAttempt(
                $account['account_id']
            );

            $rate->hit($key);

            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid username or password.'
            ]);
            exit;
        }

        // Successful login
        FacultyAccounts::resetFailedAttempts(
            $account['account_id']
        );

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Prevent session fixation
        session_regenerate_id(true);

        // Instructor session
        $_SESSION['faculty_account_id'] = $account['account_id'];
        $_SESSION['faculty_id'] = $account['faculty_id'];
        $_SESSION['faculty_username'] = $account['username'];
        $_SESSION['employee_id'] = $account['employee_id'];

        $_SESSION['first_time_login'] = (bool) $account['first_time_login'];

        $rate->clear($key);

        echo json_encode([
            'success' => true,
            'redirect' => Links::goTo(
                !empty($account['first_time_login'])
                    ? '/home'
                    : '/home'
            )
        ]);

        exit;
    }

     public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        session_destroy();

        Links::redirect('/login');
        exit;
    }



}
