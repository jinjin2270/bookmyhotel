<?php
require_once __DIR__ . '/../config.example/database.php';

class Payment {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO payments (reservation_id, amount, payment_method, transaction_id, status) 
            VALUES (?, ?, ?, ?, 'completed')
        ");
        return $stmt->execute([
            $data['reservation_id'], $data['amount'], 
            $data['payment_method'], $data['transaction_id'] ?? null
        ]);
    }

    public function findByReservation($reservationId) {
        $stmt = $this->pdo->prepare("SELECT * FROM payments WHERE reservation_id = ?");
        $stmt->execute([$reservationId]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.name as customer_name, hotels.name as hotel_name 
            FROM payments p 
            JOIN reservations r ON p.reservation_id = r.id 
            JOIN users u ON r.user_id = u.id 
            JOIN rooms ON r.room_id = rooms.id 
            JOIN hotels ON rooms.hotel_id = hotels.id 
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalRevenue() {
        $stmt = $this->pdo->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'completed'");
        $stmt->execute();
        return $stmt->fetch()['total'] ?? 0;
    }

    public function getPaymentMethods() {
        return [
            'credit_card' => [
                'name' => 'Credit / Debit Card',
                'icon' => 'fa-credit-card',
                'description' => 'Pay securely with your credit or debit card'
            ],
            'paypal' => [
                'name' => 'PayPal',
                'icon' => 'fa-paypal',
                'description' => 'Pay with your PayPal account'
            ],
            'bank_transfer' => [
                'name' => 'Bank Transfer',
                'icon' => 'fa-university',
                'description' => 'Direct bank transfer (processing may take 1-2 days)'
            ]
        ];
    }
}
?>