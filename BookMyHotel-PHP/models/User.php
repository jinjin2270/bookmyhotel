<?php
require_once __DIR__ . '/../config.example/database.php';

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $email, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
        return $stmt->execute([$name, $email, $hashed]);
    }

    public function getAllCustomers() {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE role = 'customer' ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getReservations($userId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, rooms.room_type, hotels.name as hotel_name 
            FROM reservations r 
            JOIN rooms ON r.room_id = rooms.id 
            JOIN hotels ON rooms.hotel_id = hotels.id 
            WHERE r.user_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
?>