<?php
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Promotion.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Contact.php';
require_once __DIR__ . '/../helpers/functions.php';

class AdminController {
    private $pdo;
    private $hotelModel;
    private $roomModel;
    private $reservationModel;
    private $reviewModel;
    private $promotionModel;
    private $userModel;
    private $contactModel;

    public function __construct($pdo) {
        // Check if user is logged in
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }
        
        // Check if user is admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin only.';
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }

        $this->pdo = $pdo;
        $this->hotelModel = new Hotel($pdo);
        $this->roomModel = new Room($pdo);
        $this->reservationModel = new Reservation($pdo);
        $this->reviewModel = new Review($pdo);
        $this->promotionModel = new Promotion($pdo);
        $this->userModel = new User($pdo);
        $this->contactModel = new Contact($pdo);
    }

    public function dashboard() {
        $totalHotels = count($this->hotelModel->getAll());
        $totalRooms = count($this->roomModel->getAll());
        $totalBookings = count($this->reservationModel->getAll());
        $totalRoomNights = $this->reservationModel->getTotalRoomNights();
        $totalRevenue = $this->reservationModel->getTotalRevenue();
        $adr = $this->reservationModel->getADR();
        $stats = $this->reservationModel->getStats();
        $totalReviews = count($this->reviewModel->getAll());
        $totalRevenue = $stats['total_revenue'] ?? 0;
        $totalUsers = count($this->userModel->getAllCustomers());
        $unreadMessages = count($this->contactModel->getUnread());
        $monthlyStats = $this->reservationModel->getMonthlyRevenue();
        $hotelAnalytics = $this->reservationModel->getAnalyticsByHotel();

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function hotels() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Handle image upload
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../public/images/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileInfo = pathinfo($_FILES['image']['name']);
            $extension = strtolower($fileInfo['extension']);
            
            // Allowed extensions
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($extension, $allowedExtensions)) {
                $_SESSION['error'] = 'Invalid image format. Allowed: JPG, PNG, WEBP, GIF';
                redirect('/BookMyHotel-PHP/index.php?page=admin_hotels');
            }
            
            // Generate unique filename
            $imageName = uniqid() . '.' . $extension;
            $uploadPath = $uploadDir . $imageName;
            
            // Move uploaded file
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $_SESSION['error'] = 'Failed to upload image';
                redirect('/BookMyHotel-PHP/index.php?page=admin_hotels');
            }
        }
        
        // If editing and no new image uploaded, keep existing image
        if (isset($_POST['edit_id']) && $_POST['edit_id'] && !$imageName) {
            $existingHotel = $this->hotelModel->find($_POST['edit_id']);
            $imageName = $existingHotel['image'] ?? null;
        }
        
        // If "remove_image" is set, remove the image
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
            $imageName = null;
        }
        
        $data = [
            'name' => $_POST['name'] ?? '',
            'description' => $_POST['description'] ?? '',
            'address' => $_POST['address'] ?? '',
            'city' => $_POST['city'] ?? '',
            'country' => $_POST['country'] ?? '',
            'star_rating' => $_POST['star_rating'] ?? 5,
            'facilities' => json_encode(array_filter(explode(',', $_POST['facilities'] ?? ''))),
            'check_in_time' => $_POST['check_in_time'] ?? '3:00 PM',
            'check_out_time' => $_POST['check_out_time'] ?? '12:00 PM',
            'phone_number' => $_POST['phone_number'] ?? '',
            'email' => $_POST['email'] ?? '',
            'website' => $_POST['website'] ?? '',
            'latitude' => $_POST['latitude'] ?? null,
            'longitude' => $_POST['longitude'] ?? null,
            'status' => $_POST['status'] ?? 'active',
            'image' => $imageName,
            'cancellation_policy' => $_POST['cancellation_policy'] ?? '',
            'refund_policy' => $_POST['refund_policy'] ?? '',
        ];

        if (isset($_POST['edit_id']) && $_POST['edit_id']) {
            // Delete old image if new image uploaded
            if ($imageName && $_POST['edit_id']) {
                $oldHotel = $this->hotelModel->find($_POST['edit_id']);
                if ($oldHotel && !empty($oldHotel['image'])) {
                    $oldImagePath = __DIR__ . '/../public/images/' . $oldHotel['image'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }
            
            $this->hotelModel->update($_POST['edit_id'], $data);
            $_SESSION['success'] = 'Hotel updated successfully.';
        } else {
            $this->hotelModel->create($data);
            $_SESSION['success'] = 'Hotel created successfully.';
        }
        redirect('/BookMyHotel-PHP/index.php?page=admin_hotels');
    }

    $hotels = $this->hotelModel->getAll();
    $stats = $this->reservationModel->getStats();
    $unreadMessages = count($this->contactModel->getUnread());
    $pendingBookings = $stats['pending'] ?? 0;
    require_once __DIR__ . '/../views/admin/hotels.php';
}


    public function rooms() {
        $stats = $this->reservationModel->getStats();
        $unreadMessages = count($this->contactModel->getUnread());

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'hotel_id' => $_POST['hotel_id'] ?? 0,
                'room_type' => $_POST['room_type'] ?? '',
                'description' => $_POST['description'] ?? '',
                'capacity' => $_POST['capacity'] ?? 2,
                'bed_count' => $_POST['bed_count'] ?? 1,
                'bed_type' => $_POST['bed_type'] ?? '',
                'price_per_night' => $_POST['price_per_night'] ?? 0,
                'quantity' => $_POST['quantity'] ?? 1,
                'size_sqft' => $_POST['size_sqft'] ?? '',
                'amenities' => json_encode(array_filter(explode(',', $_POST['amenities'] ?? ''))),
                'status' => $_POST['status'] ?? 'available'
            ];

            if (isset($_POST['edit_id']) && $_POST['edit_id']) {
                $this->roomModel->update($_POST['edit_id'], $data);
                $_SESSION['success'] = 'Room updated successfully.';
            } else {
                $this->roomModel->create($data);
                $_SESSION['success'] = 'Room created successfully.';
            }
            redirect('/BookMyHotel-PHP/index.php?page=admin_rooms');
        }

        $rooms = $this->roomModel->getAll();
        $hotels = $this->hotelModel->getAll();
        require_once __DIR__ . '/../views/admin/rooms.php';
    }

    public function reservations() {
        $stats = $this->reservationModel->getStats();
        $unreadMessages = count($this->contactModel->getUnread());

        $date = $_GET['date'] ?? date('Y-m-d');
        $reservations = $this->reservationModel->getByDate($date);
        require_once __DIR__ . '/../views/admin/reservations.php';
    }

    
    // ===== REVIEW MANAGEMENT =====
    public function reviews() {
    $stats = $this->reservationModel->getStats();
    $unreadMessages = count($this->contactModel->getUnread());
   

    $reviews = $this->reviewModel->getAll();
    require_once __DIR__ . '/../views/admin/reviews.php';
}


    public function reviewDelete() {
    $id = $_GET['id'] ?? 0;
    if ($id) {
        $this->reviewModel->delete($id);
        $_SESSION['success'] = 'Review deleted.';
    }
    redirect('/BookMyHotel-PHP/index.php?page=admin_reviews');
}

    public function messages() {
    $stats = $this->reservationModel->getStats();
    $unreadMessages = count($this->contactModel->getUnread());
    
    $messages = $this->contactModel->getAll();
    require_once __DIR__ . '/../views/admin/messages.php';
}

    public function messageRead() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $this->contactModel->markAsRead($id);
            $_SESSION['success'] = 'Message marked as read.';
        }
        redirect('/BookMyHotel-PHP/index.php?page=admin_messages');
    }

    public function messageView() {
    $id = $_GET['id'] ?? 0;
    if (!$id) {
        redirect('/BookMyHotel-PHP/index.php?page=admin_messages');
    }
    
    // Get the message
    $message = $this->contactModel->find($id);
    if (!$message) {
        $_SESSION['error'] = 'Message not found.';
        redirect('/BookMyHotel-PHP/index.php?page=admin_messages');
    }
    
    // Mark as read if unread
    if ($message['status'] === 'unread') {
        $this->contactModel->markAsRead($id);
        $message['status'] = 'read';
    }
    
    $unreadMessages = count($this->contactModel->getUnread());
    $stats = $this->reservationModel->getStats();
    
    
    require_once __DIR__ . '/../views/admin/message_view.php';
}

    public function messageDelete() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $this->contactModel->delete($id);
            $_SESSION['success'] = 'Message deleted.';
        }
        redirect('/BookMyHotel-PHP/index.php?page=admin_messages');
    }

    public function roomDelete() {
    $id = $_GET['id'] ?? 0;
    if ($id) {
        $this->roomModel->delete($id);
        $_SESSION['success'] = 'Room deleted successfully.';
    }
    redirect('/BookMyHotel-PHP/index.php?page=admin_rooms');
}

public function promotionDelete() {
    $id = $_GET['id'] ?? 0;
    if ($id) {
        $this->promotionModel->delete($id);
        $_SESSION['success'] = 'Promotion deleted successfully.';
    }
    redirect('/BookMyHotel-PHP/index.php?page=admin_promotions');
}


    public function promotions() {
        $stats = $this->reservationModel->getStats();
        $unreadMessages = count($this->contactModel->getUnread());
       

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'hotel_id' => $_POST['hotel_id'] ?? 0,
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'discount_type' => $_POST['discount_type'] ?? 'percentage',
                'discount_value' => $_POST['discount_value'] ?? 0,
                'start_date' => $_POST['start_date'] ?? '',
                'end_date' => $_POST['end_date'] ?? '',
                'status' => $_POST['status'] ?? 'active'
            ];

            if (isset($_POST['edit_id']) && $_POST['edit_id']) {
                $this->promotionModel->update($_POST['edit_id'], $data);
                $_SESSION['success'] = 'Promotion updated successfully.';
            } else {
                $this->promotionModel->create($data);
                $_SESSION['success'] = 'Promotion created successfully.';
            }
            redirect('/BookMyHotel-PHP/index.php?page=admin_promotions');
        }

        $promotions = $this->promotionModel->getAll();
        $hotels = $this->hotelModel->getAll();
        require_once __DIR__ . '/../views/admin/promotions.php';
    }

    public function users() {
        $stats = $this->reservationModel->getStats();
        $unreadMessages = count($this->contactModel->getUnread());
        
        
        $users = $this->userModel->getAllCustomers();
        require_once __DIR__ . '/../views/admin/users.php';
    }
}
?>