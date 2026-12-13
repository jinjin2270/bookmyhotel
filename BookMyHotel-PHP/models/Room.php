<?php
require_once __DIR__ . '/../config.example/database.php';

class Room {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByHotel($hotelId) {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE hotel_id = ? AND status = 'available'");
        $stmt->execute([$hotelId]);
        return $stmt->fetchAll();
    }

    public function isAvailable($roomId, $checkIn, $checkOut) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count FROM reservations 
            WHERE room_id = ? 
            AND status IN ('pending', 'confirmed')
            AND check_in_date < ? 
            AND check_out_date > ?
        ");
        $stmt->execute([$roomId, $checkOut, $checkIn]);
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("
            SELECT r.*, h.name as hotel_name 
            FROM rooms r 
            JOIN hotels h ON r.hotel_id = h.id 
            ORDER BY h.name, r.room_type
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO rooms (hotel_id, room_type, description, capacity, bed_count, bed_type, 
            price_per_night, quantity, size_sqft, amenities, images, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['hotel_id'], $data['room_type'], $data['description'], 
            $data['capacity'], $data['bed_count'], $data['bed_type'], 
            $data['price_per_night'], $data['quantity'], $data['size_sqft'], 
            $data['amenities'], $data['images'] ?? null, $data['status']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE rooms SET hotel_id=?, room_type=?, description=?, capacity=?, 
            bed_count=?, bed_type=?, price_per_night=?, quantity=?, size_sqft=?, 
            amenities=?, images=?, status=? 
            WHERE id=?
        ");
        return $stmt->execute([
            $data['hotel_id'], $data['room_type'], $data['description'], 
            $data['capacity'], $data['bed_count'], $data['bed_type'], 
            $data['price_per_night'], $data['quantity'], $data['size_sqft'], 
            $data['amenities'], $data['images'] ?? null, $data['status'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM rooms WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>