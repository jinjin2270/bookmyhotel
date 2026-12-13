<?php
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Review.php';


class HomeController {
    private $pdo;
    private $hotelModel;
    private $reviewModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->hotelModel = new Hotel($pdo);
        $this->reviewModel = new Review($pdo);
    }

    public function index() {
    $hotels = $this->hotelModel->getFeatured(4);
    
    // Get promotions for each hotel
    foreach ($hotels as &$hotel) {
        $hotel['has_promotion'] = $this->hotelModel->hasActivePromotions($hotel['id']);
        $hotel['best_promotion'] = $this->hotelModel->getBestPromotionForCard($hotel['id']);
        
    }
    
    $reviews = $this->reviewModel->getRecent(6);
    
    require_once __DIR__ . '/../views/home/index.php';
}

    public function about() {
    $pageTitle = 'About Us';
    require_once __DIR__ . '/../views/about.php';
}

public function contact() {
    $pageTitle = 'Contact Us';
    require_once __DIR__ . '/../views/contact.php';
}

public function sendContact() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/BookMyHotel-PHP/index.php?page=contact');
    }

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate
    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['error'] = 'Please fill in all required fields.';
        redirect('/BookMyHotel-PHP/index.php?page=contact');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address.';
        redirect('/BookMyHotel-PHP/index.php?page=contact');
    }

    // Get user_id if logged in
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    $contactModel = new Contact($this->pdo);
    $result = $contactModel->create([
        'user_id' => $userId, 
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message
    ]);

    if ($result) {
        $_SESSION['success'] = 'Your message has been sent. We will get back to you soon!';
    } else {
        $_SESSION['error'] = 'Failed to send message. Please try again.';
    }

    redirect('/BookMyHotel-PHP/index.php?page=contact');
}

}
?>