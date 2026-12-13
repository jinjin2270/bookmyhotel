<?php
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Promotion.php';
require_once __DIR__ . '/../helpers/functions.php';

class HotelController {
    private $pdo;
    private $hotelModel;
    private $roomModel;
    private $reviewModel;
    private $promotionModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->hotelModel = new Hotel($pdo);
        $this->roomModel = new Room($pdo);
        $this->reviewModel = new Review($pdo);
        $this->promotionModel = new Promotion($pdo);
    }

    public function index() {
    // Build filters array from GET parameters
    $filters = [
        'city' => $_GET['city'] ?? '',
        'guests' => $_GET['guests'] ?? 1,
        'min_price' => $_GET['min_price'] ?? 0,
        'max_price' => $_GET['max_price'] ?? 0,
        'star_rating' => $_GET['star_rating'] ?? 0,
        'check_in' => $_GET['check_in'] ?? '',
        'check_out' => $_GET['check_out'] ?? '',
        'amenities' => $_GET['amenities'] ?? [],
        'has_promotion' => $_GET['has_promotion'] ?? '',
        'sort_by' => $_GET['sort_by'] ?? 'name',
        'sort_order' => $_GET['sort_order'] ?? 'asc'
    ];

    $hotels = $this->hotelModel->advancedSearch($filters);

    // Apply sorting
    $sortBy = $filters['sort_by'] ?? 'name';
    $sortOrder = $filters['sort_order'] ?? 'asc';
    
    
    foreach ($hotels as &$hotel) {
        $hotel['has_promotion'] = $this->hotelModel->hasActivePromotions($hotel['id']);
        $hotel['best_promotion'] = $this->hotelModel->getBestPromotionForCard($hotel['id']);
        $hotel['avg_rating'] = $this->hotelModel->getAverageRating($hotel['id']);
        
    
    }

    // Sort the results
    if (!empty($hotels)) {
        usort($hotels, function($a, $b) use ($sortBy, $sortOrder) {
            $result = 0;
            switch ($sortBy) {
                case 'price':
                    $priceA = $this->getCheapestRoomPrice($a['id']);
                    $priceB = $this->getCheapestRoomPrice($b['id']);
                    $result = $priceA <=> $priceB;
                    break;
                case 'rating':
                    $result = ($a['avg_rating'] ?? 0) <=> ($b['avg_rating'] ?? 0);
                    break;
                case 'name':
                default:
                    $result = strcasecmp($a['name'], $b['name']);
                    break;
            }
            return $sortOrder === 'desc' ? -$result : $result;
        });
    }

    $allAmenities = ['WiFi', 'Swimming Pool', 'Spa', 'Restaurant', 'Bar', 'Fitness Center', 'Pet Friendly', 'Airport Shuttle', 'Parking', 'Room Service'];

    require_once __DIR__ . '/../views/hotels/index.php';
}

/**
 * Get cheapest room price for a hotel
 */
private function getCheapestRoomPrice($hotelId) {
    $stmt = $this->pdo->prepare("
        SELECT MIN(price_per_night) as min_price 
        FROM rooms 
        WHERE hotel_id = ? AND status = 'available'
    ");
    $stmt->execute([$hotelId]);
    $result = $stmt->fetch();
    return $result['min_price'] ?? 999999;
}

    public function show($id) {
        $hotel = $this->hotelModel->find($id);
        if (!$hotel) {
            http_response_code(404);
            die('Hotel not found');
        }

        // Get guest count from URL (default 1)
        $guests = $_GET['guests'] ?? 1;
        
        // Get rooms filtered by capacity
        $rooms = $this->hotelModel->getRooms($id);
        
        // Filter rooms by capacity
        $filteredRooms = array_filter($rooms, function($room) use ($guests) {
            return $room['capacity'] >= $guests;
        });
        
        if (empty($filteredRooms)) {
            $filteredRooms = $rooms;
            $capacityWarning = true;
        } else {
            $capacityWarning = false;
        }

        $reviews = $this->hotelModel->getReviews($id);
        $averageRating = $this->hotelModel->getAverageRating($id);
        $promotions = $this->hotelModel->getPromotions($id);

        // Pass reviewModel to view for checking user reviews
        $reviewModel = $this->reviewModel;

        require_once __DIR__ . '/../views/hotels/show.php';
    }

    public function toggleWishlist() {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first']);
        return;
    }

    $hotelId = $_POST['hotel_id'] ?? 0;
    $userId = $_SESSION['user_id'];
    
    $wishlist = new Wishlist($this->pdo);
    
    if ($wishlist->isSaved($userId, $hotelId)) {
        $wishlist->remove($userId, $hotelId);
        echo json_encode(['success' => true, 'action' => 'removed']);
    } else {
        $wishlist->add($userId, $hotelId);
        echo json_encode(['success' => true, 'action' => 'added']);
    }
}

    public function checkAvailability() {
        $roomId = $_GET['room_id'] ?? 0;
        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';

        if (!$roomId || !$checkIn || !$checkOut) {
            echo json_encode(['available' => false]);
            return;
        }

        $available = $this->roomModel->isAvailable($roomId, $checkIn, $checkOut);
        echo json_encode(['available' => $available]);
    }
}
?>