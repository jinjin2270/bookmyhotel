<?php
require_once __DIR__ . '/../config.example/database.php';

class Hotel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE status = 'active' ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFeatured($limit = 4) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE status = 'active' ORDER BY id LIMIT " . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function search($city, $checkIn, $checkOut, $guests) {
        $sql = "SELECT DISTINCT h.* FROM hotels h 
                JOIN rooms r ON h.id = r.hotel_id 
                WHERE h.status = 'active' 
                AND r.status = 'available' 
                AND r.capacity >= ?";
        $params = [$guests];

        if (!empty($city)) {
            $sql .= " AND (h.city LIKE ? OR h.country LIKE ?)";
            $params[] = "%$city%";
            $params[] = "%$city%";
        }

        // Check availability
        if (!empty($checkIn) && !empty($checkOut)) {
            $sql .= " AND r.id NOT IN (
                SELECT room_id FROM reservations 
                WHERE status IN ('pending', 'confirmed')
                AND check_in_date < ? 
                AND check_out_date > ?
            )";
            $params[] = $checkOut;
            $params[] = $checkIn;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /* search with filters */
    public function advancedSearch($filters) {
    $sql = "SELECT DISTINCT h.* FROM hotels h 
            JOIN rooms r ON h.id = r.hotel_id 
            WHERE h.status = 'active' 
            AND r.status = 'available'";
    
    $params = [];
    $conditions = [];

    // City filter
    if (!empty($filters['city'])) {
        $conditions[] = "(h.city LIKE ? OR h.country LIKE ?)";
        $params[] = "%{$filters['city']}%";
        $params[] = "%{$filters['city']}%";
    }

    // Guests filter (capacity)
    if (!empty($filters['guests']) && $filters['guests'] > 0) {
        $conditions[] = "r.capacity >= ?";
        $params[] = $filters['guests'];
    }

    // Price range filter
    if (!empty($filters['min_price']) && $filters['min_price'] > 0) {
        $conditions[] = "r.price_per_night >= ?";
        $params[] = $filters['min_price'];
    }
    if (!empty($filters['max_price']) && $filters['max_price'] > 0) {
        $conditions[] = "r.price_per_night <= ?";
        $params[] = $filters['max_price'];
    }

    // Star rating filter
    if (!empty($filters['star_rating']) && $filters['star_rating'] > 0) {
        $conditions[] = "h.star_rating >= ?";
        $params[] = $filters['star_rating'];
    }

    // Amenities filter (facilities stored as JSON)
    if (!empty($filters['amenities'])) {
        foreach ($filters['amenities'] as $amenity) {
            $conditions[] = "h.facilities LIKE ?";
            $params[] = "%\"$amenity\"%";
        }
    }

    // PROMOTION FILTER
    if (!empty($filters['has_promotion']) && $filters['has_promotion'] == 'yes') {
        $conditions[] = "h.id IN (
            SELECT hotel_id FROM promotions 
            WHERE status = 'active' 
            AND start_date <= CURDATE() 
            AND end_date >= CURDATE()
        )";
    }

    // Date availability filter
    if (!empty($filters['check_in']) && !empty($filters['check_out'])) {
        $conditions[] = "r.id NOT IN (
            SELECT room_id FROM reservations 
            WHERE status IN ('pending', 'confirmed')
            AND check_in_date < ? 
            AND check_out_date > ?
        )";
        $params[] = $filters['check_out'];
        $params[] = $filters['check_in'];
    }

    // Apply all conditions
    if (!empty($conditions)) {
        $sql .= " AND " . implode(" AND ", $conditions);
    }

    $sql .= " GROUP BY h.id";

    $sql .= " ORDER BY h.name";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

    /* Check if hotel has any active promotions */
    public function hasActivePromotions($hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM promotions 
            WHERE hotel_id = ? 
            AND status = 'active' 
            AND start_date <= CURDATE() 
            AND end_date >= CURDATE()
        ");
        $stmt->execute([$hotelId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /* Get the best promotion for a hotel (for card display) */
    public function getBestPromotionForCard($hotelId) {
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

    public function getRooms($hotelId) {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE hotel_id = ? AND status = 'available'");
        $stmt->execute([$hotelId]);
        return $stmt->fetchAll();
    }

    public function getReviews($hotelId) {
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

    public function getAverageRating($hotelId) {
        $stmt = $this->pdo->prepare("SELECT AVG(rating) as avg FROM reviews WHERE hotel_id = ? AND status = 'approved'");
        $stmt->execute([$hotelId]);
        $result = $stmt->fetch();
        return round($result['avg'] ?? 0, 1);
    }

    public function getPromotions($hotelId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM promotions 
            WHERE hotel_id = ? 
            AND status = 'active' 
            AND start_date <= CURDATE() 
            AND end_date >= CURDATE()
        ");
        $stmt->execute([$hotelId]);
        return $stmt->fetchAll();
    }

    // ===== ADMIN METHODS =====

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO hotels (name, description, address, city, country, star_rating, facilities, 
            check_in_time, check_out_time, phone_number, email, website, latitude, longitude, 
            image, cancellation_policy, refund_policy) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['name'], 
            $data['description'], 
            $data['address'], 
            $data['city'],
            $data['country'], 
            $data['star_rating'], 
            $data['facilities'], 
            $data['check_in_time'],
            $data['check_out_time'], 
            $data['phone_number'], 
            $data['email'], 
            $data['website'],
            $data['latitude'], 
            $data['longitude'],
            $data['image'] ?? null,
            $data['cancellation_policy'] ?? null,
            $data['refund_policy'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE hotels SET name=?, description=?, address=?, city=?, country=?, 
            star_rating=?, facilities=?, check_in_time=?, check_out_time=?, 
            phone_number=?, email=?, website=?, latitude=?, longitude=?, status=?, 
            image=?, cancellation_policy=?, refund_policy=? 
            WHERE id=?
        ");
        return $stmt->execute([
            $data['name'], 
            $data['description'], 
            $data['address'], 
            $data['city'],
            $data['country'], 
            $data['star_rating'], 
            $data['facilities'], 
            $data['check_in_time'],
            $data['check_out_time'], 
            $data['phone_number'], 
            $data['email'], 
            $data['website'],
            $data['latitude'], 
            $data['longitude'], 
            $data['status'],
            $data['image'] ?? null,
            $data['cancellation_policy'] ?? null,
            $data['refund_policy'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM hotels WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>