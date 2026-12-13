<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../helpers/functions.php';

class CustomerController {
    private $pdo;
    private $userModel;
    private $reservationModel;
    private $reviewModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->reservationModel = new Reservation($pdo);
        $this->reviewModel = new Review($pdo);
    }

    public function dashboard() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $userId = $_SESSION['user_id'];
        $user = $this->userModel->find($userId);
        $reservations = $this->reservationModel->findByUser($userId);

        // Pass reviewModel to view
        $reviewModel = $this->reviewModel;

        require_once __DIR__ . '/../views/customer/dashboard.php';
    }



    public function profile() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $userId = $_SESSION['user_id'];
        $user = $this->userModel->find($userId);
        
        require_once __DIR__ . '/../views/customer/profile.php';
    }

    public function updateProfile() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/BookMyHotel-PHP/index.php?page=profile');
        }

        $userId = $_SESSION['user_id'];
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validate
        if (empty($name) || empty($email)) {
            $_SESSION['error'] = 'Name and email are required';
            redirect('/BookMyHotel-PHP/index.php?page=profile');
        }

        // Check if email already exists for another user
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = 'Email already in use by another account';
            redirect('/BookMyHotel-PHP/index.php?page=profile');
        }

        // Update profile
        if (!empty($password)) {
            // Update with new password
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $hashed, $userId]);
        } else {
            // Update without changing password
            $stmt = $this->pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $userId]);
        }

        // Update session name
        $_SESSION['user_name'] = $name;
        $_SESSION['success'] = 'Profile updated successfully!';
        redirect('/BookMyHotel-PHP/index.php?page=profile');
    }
}
?>