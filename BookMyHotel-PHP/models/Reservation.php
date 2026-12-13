<?php
require_once __DIR__ . '/../config.example/database.php';

class Reservation {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO reservations (user_id, room_id, check_in_date, check_out_date, guest_count, total_price, special_requests, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')
        ");
    return $stmt->execute([
        $data['user_id'], 
        $data['room_id'], 
        $data['check_in_date'],
        $data['check_out_date'], 
        $data['guest_count'], 
        $data['total_price'],
        $data['special_requests'] ?? null,
        
    ]);
}

    public function find($id) {
    $stmt = $this->pdo->prepare("
        SELECT r.*, 
               rooms.room_type, 
               rooms.hotel_id,
               hotels.name as hotel_name, 
               hotels.city 
        FROM reservations r 
        JOIN rooms ON r.room_id = rooms.id 
        JOIN hotels ON rooms.hotel_id = hotels.id 
        WHERE r.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

    public function findByUser($userId) {
    $stmt = $this->pdo->prepare("
        SELECT r.*, 
               rooms.room_type, 
               rooms.hotel_id,
               hotels.name as hotel_name, 
               hotels.city 
        FROM reservations r 
        JOIN rooms ON r.room_id = rooms.id 
        JOIN hotels ON rooms.hotel_id = hotels.id 
        WHERE r.user_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

    public function getAll() {
    $stmt = $this->pdo->prepare("
        SELECT r.*, 
               u.name as customer_name, 
               rooms.room_type, 
               rooms.hotel_id,
               hotels.name as hotel_name 
        FROM reservations r 
        JOIN users u ON r.user_id = u.id 
        JOIN rooms ON r.room_id = rooms.id 
        JOIN hotels ON rooms.hotel_id = hotels.id 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function cancel($id) {
        $stmt = $this->pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getByDate($date) {
    $stmt = $this->pdo->prepare("
        SELECT r.*, 
               u.name as customer_name, 
               rooms.room_type, 
               rooms.hotel_id,
               hotels.name as hotel_name 
        FROM reservations r 
        JOIN users u ON r.user_id = u.id 
        JOIN rooms ON r.room_id = rooms.id 
        JOIN hotels ON rooms.hotel_id = hotels.id 
        WHERE DATE(r.check_in_date) = ? OR DATE(r.check_out_date) = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$date, $date]);
    return $stmt->fetchAll();
}

/**
 * Get total room nights booked
 */
public function getTotalRoomNights() {
    $stmt = $this->pdo->prepare("
        SELECT SUM(DATEDIFF(check_out_date, check_in_date)) as total 
        FROM reservations 
        WHERE status = 'confirmed'
    ");
    $stmt->execute();
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

/**
 * Get total room revenue
 */
public function getTotalRevenue() {
    $stmt = $this->pdo->prepare("
        SELECT SUM(total_price) as total 
        FROM reservations 
        WHERE status = 'confirmed'
    ");
    $stmt->execute();
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

/**
 * Get Average Daily Rate (ADR) = Revenue / Room Nights
 */
public function getADR() {
    $roomNights = $this->getTotalRoomNights();
    if ($roomNights == 0) {
        return 0;
    }
    $revenue = $this->getTotalRevenue();
    return $revenue / $roomNights;
}

/**
 * Get analytics by hotel
 */
public function getAnalyticsByHotel() {
    $stmt = $this->pdo->prepare("
        SELECT 
            h.id,
            h.name as hotel_name,
            COUNT(r.id) as total_bookings,
            SUM(DATEDIFF(r.check_out_date, r.check_in_date)) as room_nights,
            SUM(r.total_price) as revenue,
            CASE 
                WHEN SUM(DATEDIFF(r.check_out_date, r.check_in_date)) > 0 
                THEN SUM(r.total_price) / SUM(DATEDIFF(r.check_out_date, r.check_in_date))
                ELSE 0
            END as adr
        FROM hotels h
        LEFT JOIN rooms rm ON h.id = rm.hotel_id
        LEFT JOIN reservations r ON rm.id = r.room_id AND r.status = 'confirmed'
        GROUP BY h.id
        ORDER BY revenue DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Get monthly analytics
 */
public function getMonthlyAnalytics($limit = 6) {
    $stmt = $this->pdo->prepare("
        SELECT 
            DATE_FORMAT(check_in_date, '%Y-%m') as month,
            COUNT(*) as bookings,
            SUM(DATEDIFF(check_out_date, check_in_date)) as room_nights,
            SUM(total_price) as revenue,
            CASE 
                WHEN SUM(DATEDIFF(check_out_date, check_in_date)) > 0 
                THEN SUM(total_price) / SUM(DATEDIFF(check_out_date, check_in_date))
                ELSE 0
            END as adr
        FROM reservations 
        WHERE status = 'confirmed'
        GROUP BY DATE_FORMAT(check_in_date, '%Y-%m')
        ORDER BY month DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

    public function getStats() {
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) as total_bookings,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(total_price) as total_revenue
            FROM reservations
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getMonthlyRevenue() {
        $stmt = $this->pdo->prepare("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as bookings,
                SUM(total_price) as revenue
            FROM reservations 
            WHERE status = 'confirmed'
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month DESC
            LIMIT 6
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>