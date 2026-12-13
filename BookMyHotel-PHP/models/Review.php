<?php
require_once __DIR__ . '/../config.example/database.php';

class Review {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getRecent($limit = 6) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.name as user_name, h.name as hotel_name 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            JOIN hotels h ON r.hotel_id = h.id 
            WHERE r.status = 'approved' 
            ORDER BY r.created_at DESC 
            LIMIT " . (int)$limit
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function hasUserBooked($userId, $hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reservations r 
            JOIN rooms ON r.room_id = rooms.id 
            WHERE r.user_id = ? 
            AND rooms.hotel_id = ? 
            AND r.status = 'confirmed'
        ");
        $stmt->execute([$userId, $hotelId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function hasUserReviewed($userId, $hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reviews 
            WHERE user_id = ? AND hotel_id = ?
        ");
        $stmt->execute([$userId, $hotelId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    // Reviews are approved immediately (no pending)
    public function create($userId, $hotelId, $rating, $title, $comment) {
        $stmt = $this->pdo->prepare("
            INSERT INTO reviews (user_id, hotel_id, rating, title, comment, status) 
            VALUES (?, ?, ?, ?, ?, 'approved')
        ");
        return $stmt->execute([$userId, $hotelId, $rating, $title, $comment]);
    }

    public function getByHotel($hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.name as user_name 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.hotel_id = ? AND r.status = 'approved' 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$hotelId]);
        return $stmt->fetchAll();
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.name as user_name, h.name as hotel_name 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            JOIN hotels h ON r.hotel_id = h.id 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM reviews WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>