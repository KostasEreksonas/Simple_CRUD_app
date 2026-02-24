<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

use function get_pdo;
use function login_user;
use function logout_user;
use function is_logged_in;

class AuthController extends Controller {
    public function showLogin(): void {
        if (is_logged_in()) {
            $this->redirect('/');
        }
        $this->view('auth/login', ['errors' => []]);
    }

    public function login(): void {
        $pdo  = get_pdo();
        $userModel = new User($pdo);

        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors   = [];

        if ($login === '' || $password === '') {
            $errors[] = 'All fields are required.';
        } else {
            $user = $userModel->findByUsernameOrEmail($login);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Invalid credentials.';
            }
        }

        if ($errors) {
            $this->view('auth/login', ['errors' => $errors]);
            return;
        }

        login_user((int)$user['id'], $user['username']);
        $this->redirect('/');
    }

    public function showRegister(): void {
        if (is_logged_in()) {
            $this->redirect('/');
        }
        $this->view('auth/register', ['errors' => []]);
    }

    public function register(): void {
        $pdo  = get_pdo();
        $userModel = new User($pdo);

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $errors   = [];

        if ($username === '' || $email === '' || $password === '') {
            $errors[] = 'All fields are required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if (!$errors && $userModel->exists($username, $email)) {
            $errors[] = 'Username or email already taken.';
        }

        if ($errors) {
            $this->view('auth/register', ['errors' => $errors]);
            return;
        }

        $userModel->create($username, $email, $password);
        $this->redirect('/login');
    }

    public function logout(): void {
        logout_user();
        $this->redirect('/login');
    }
}
