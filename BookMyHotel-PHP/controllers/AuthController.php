<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/functions.php';

class AuthController {
    private $pdo;
    private $userModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    public function showLogin() {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/BookMyHotel-PHP/index.php?page=login');
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = $this->userModel->findByEmail($email);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('/BookMyHotel-PHP/index.php?page=admin_dashboard');
        } else {
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }
    } else {
        $_SESSION['error'] = 'Invalid email or password';
        redirect('/BookMyHotel-PHP/index.php?page=login');
    }
}

    public function showRegister() {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/BookMyHotel-PHP/index.php?page=register');
        }

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'All fields are required';
            redirect('/BookMyHotel-PHP/index.php?page=register');
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Passwords do not match';
            redirect('/BookMyHotel-PHP/index.php?page=register');
        }

        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters';
            redirect('/BookMyHotel-PHP/index.php?page=register');
        }

        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Email already registered';
            redirect('/BookMyHotel-PHP/index.php?page=register');
        }

        if ($this->userModel->create($name, $email, $password)) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            redirect('/BookMyHotel-PHP/index.php?page=login');
        } else {
            $_SESSION['error'] = 'Registration failed. Please try again.';
            redirect('/BookMyHotel-PHP/index.php?page=register');
        }
    }

    public function logout() {
        session_destroy();
        redirect('/BookMyHotel-PHP/index.php?page=home');
    }
}
?>