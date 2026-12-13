<?php
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../helpers/functions.php';

class ReviewController {
    private $pdo;
    private $reviewModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->reviewModel = new Review($pdo);
    }

    public function store() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/BookMyHotel-PHP/index.php?page=home');
        }

        $userId = $_SESSION['user_id'];
        $hotelId = $_POST['hotel_id'] ?? 0;
        $rating = $_POST['rating'] ?? 5;
        $title = $_POST['title'] ?? '';
        $comment = $_POST['comment'] ?? '';

        // Validate
        if (empty($hotelId) || empty($comment)) {
            $_SESSION['error'] = 'Please fill in all required fields.';
            redirect('/BookMyHotel-PHP/index.php?page=hotel&id=' . $hotelId);
        }

        // Check if user has a confirmed booking at this hotel
        if (!$this->reviewModel->hasUserBooked($userId, $hotelId)) {
            $_SESSION['error'] = 'You can only review hotels you have booked.';
            redirect('/BookMyHotel-PHP/index.php?page=hotel&id=' . $hotelId);
        }

        // Check if user has already reviewed this hotel
        if ($this->reviewModel->hasUserReviewed($userId, $hotelId)) {
            $_SESSION['error'] = 'You have already reviewed this hotel.';
            redirect('/BookMyHotel-PHP/index.php?page=hotel&id=' . $hotelId);
        }

        // Create review (status = 'approved' immediately)
        if ($this->reviewModel->create($userId, $hotelId, $rating, $title, $comment)) {
            $_SESSION['success'] = 'Thank you for your review!';
        } else {
            $_SESSION['error'] = 'Failed to submit review. Please try again.';
        }

        redirect('/BookMyHotel-PHP/index.php?page=hotel&id=' . $hotelId);
    }
}
?>