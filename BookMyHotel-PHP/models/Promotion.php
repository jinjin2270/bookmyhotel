<?php
require_once __DIR__ . '/../config.example/database.php';

class Promotion {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("
            SELECT p.*, h.name as hotel_name 
            FROM promotions p 
            JOIN hotels h ON p.hotel_id = h.id 
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

     public function getActiveForHotel($hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM promotions 
            WHERE hotel_id = ? 
            AND status = 'active' 
            AND start_date <= CURDATE() 
            AND end_date >= CURDATE()
            ORDER BY discount_value DESC
        ");
        $stmt->execute([$hotelId]);
        return $stmt->fetchAll();
    }
    
    public function getBestActiveForHotel($hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM promotions 
            WHERE hotel_id = ? 
            AND status = 'active' 
            AND start_date <= CURDATE() 
            AND end_date >= CURDATE()
            ORDER BY 
                CASE 
                    WHEN discount_type = 'percentage' THEN discount_value 
                    ELSE discount_value * 100 / 1000 
                END DESC
            LIMIT 1
        ");
        $stmt->execute([$hotelId]);
        return $stmt->fetch();
    }

    public function getActive() {
        $stmt = $this->pdo->prepare("
            SELECT p.*, h.name as hotel_name 
            FROM promotions p 
            JOIN hotels h ON p.hotel_id = h.id 
            WHERE p.status = 'active' 
            AND p.start_date <= CURDATE() 
            AND p.end_date >= CURDATE()
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM promotions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO promotions (hotel_id, name, description, discount_type, discount_value, start_date, end_date, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['hotel_id'], $data['name'], $data['description'], 
            $data['discount_type'], $data['discount_value'], 
            $data['start_date'], $data['end_date'], $data['status']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE promotions SET hotel_id=?, name=?, description=?, discount_type=?, 
            discount_value=?, start_date=?, end_date=?, status=? 
            WHERE id=?
        ");
        return $stmt->execute([
            $data['hotel_id'], $data['name'], $data['description'], 
            $data['discount_type'], $data['discount_value'], 
            $data['start_date'], $data['end_date'], $data['status'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM promotions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>