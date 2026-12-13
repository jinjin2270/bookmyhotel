<?php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Promotion.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../helpers/functions.php';

class BookingController {
    private $pdo;
    private $roomModel;
    private $reservationModel;
    private $paymentModel;
    private $hotelModel;
    private $promotionModel;
    private $reviewModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->roomModel = new Room($pdo);
        $this->reservationModel = new Reservation($pdo);
        $this->paymentModel = new Payment($pdo);
        $this->hotelModel = new Hotel($pdo);
        $this->promotionModel = new Promotion($pdo);
        $this->reviewModel = new Review($pdo);
    }

    public function create() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $roomId = $_GET['room_id'] ?? 0;
        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';
        $guests = $_GET['guests'] ?? 1;

        $room = $this->roomModel->find($roomId);
        if (!$room) {
            die('Room not found');
        }

        $hotel = $this->hotelModel->find($room['hotel_id']);

        // Calculate nights and total price
        $nights = 0;
        $totalPrice = 0;
        $discountAmount = 0;
        $finalPrice = 0;
        $promotion = null;
        
        if (!empty($checkIn) && !empty($checkOut)) {
            $checkInDate = new DateTime($checkIn);
            $checkOutDate = new DateTime($checkOut);
            $interval = $checkInDate->diff($checkOutDate);
            $nights = $interval->days;
            $totalPrice = $room['price_per_night'] * $nights;
            
            // Check for active promotions
            $promotion = $this->promotionModel->getBestActiveForHotel($room['hotel_id']);
            
            if ($promotion) {
                if ($promotion['discount_type'] == 'percentage') {
                    $discountAmount = $totalPrice * ($promotion['discount_value'] / 100);
                } else {
                    $discountAmount = $promotion['discount_value'];
                }
                if ($discountAmount > $totalPrice) {
                    $discountAmount = $totalPrice;
                }
                $finalPrice = $totalPrice - $discountAmount;
            } else {
                $finalPrice = $totalPrice;
            }
        }

        require_once __DIR__ . '/../views/booking/create.php';
    }

    public function store() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/BookMyHotel-PHP/index.php?page=home');
        }

        $roomId = $_POST['room_id'] ?? 0;
        $checkIn = $_POST['check_in'] ?? '';
        $checkOut = $_POST['check_out'] ?? '';
        $guests = $_POST['guests'] ?? 1;
        $totalPrice = $_POST['total_price'] ?? 0;
        $specialRequests = $_POST['special_requests'] ?? '';

        $room = $this->roomModel->find($roomId);
        if (!$room) {
            die('Room not found');
        }

        // Calculate original total
        $nights = (strtotime($checkOut) - strtotime($checkIn)) / (60 * 60 * 24);
        $originalTotal = $room['price_per_night'] * $nights;

        // Check for promotions and calculate final total
        $promotion = $this->promotionModel->getBestActiveForHotel($room['hotel_id']);
        $discountAmount = 0;
        
        if ($promotion) {
            if ($promotion['discount_type'] == 'percentage') {
                $discountAmount = $originalTotal * ($promotion['discount_value'] / 100);
            } else {
                $discountAmount = $promotion['discount_value'];
            }
            if ($discountAmount > $originalTotal) {
                $discountAmount = $originalTotal;
            }
            $finalTotal = $originalTotal - $discountAmount;
        } else {
            $finalTotal = $originalTotal;
        }

        $totalPrice = $finalTotal;

        // Check availability
        if (!$this->roomModel->isAvailable($roomId, $checkIn, $checkOut)) {
            $_SESSION['error'] = 'Room is no longer available.';
            redirect('/BookMyHotel-PHP/index.php?page=hotel&id=' . $room['hotel_id']);
        }

        
        $reservationId = $this->reservationModel->create([
            'user_id' => $_SESSION['user_id'],
            'room_id' => $roomId,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'guest_count' => $guests,
            'total_price' => $totalPrice,
            'special_requests' => $specialRequests
        ]);

        if (!$reservationId) {
            $_SESSION['error'] = 'Booking failed. Please try again.';
            redirect('/BookMyHotel-PHP/index.php?page=hotel&id=' . $room['hotel_id']);
        }

        // Create payment record with selected method
        $this->paymentModel->create([
            'reservation_id' => $reservationId,
            'amount' => $totalPrice,
            'payment_method' => $_POST['payment_method'] ?? 'credit_card',
            'transaction_id' => 'TXN' . time() . rand(1000, 9999)
        ]);

        // Store promotion info in session for confirmation page
        if ($promotion) {
            $_SESSION['applied_promotion'] = [
                'name' => $promotion['name'],
                'discount_amount' => $discountAmount,
                'original_price' => $originalTotal
            ];
        }

        $_SESSION['success'] = 'Booking confirmed! Total: $' . number_format($totalPrice, 2);
        redirect('/BookMyHotel-PHP/index.php?page=booking_confirmation&id=' . $reservationId);
    }

    public function confirmation() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $id = $_GET['id'] ?? 0;
        $reservation = $this->reservationModel->find($id);

        if (!$reservation || $reservation['user_id'] != $_SESSION['user_id']) {
            die('Reservation not found');
        }

        $payment = $this->paymentModel->findByReservation($id);

        require_once __DIR__ . '/../views/booking/confirmation.php';
    }

    public function cancel() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $id = $_GET['id'] ?? 0;
        $reservation = $this->reservationModel->find($id);

        if (!$reservation || $reservation['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Reservation not found';
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }

        $this->reservationModel->cancel($id);
        $_SESSION['success'] = 'Booking cancelled successfully.';
        redirect('/BookMyHotel-PHP/index.php?page=dashboard');
    }

    public function details() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $id = $_GET['id'] ?? 0;
        $booking = $this->reservationModel->find($id);

        if (!$booking) {
            $_SESSION['error'] = 'Booking not found';
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }

        if ($booking['user_id'] != $_SESSION['user_id'] && !isAdmin()) {
            $_SESSION['error'] = 'You do not have permission to view this booking';
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }

        $reviewModel = $this->reviewModel;

        require_once __DIR__ . '/../views/booking/details.php';
    }

    public function complete() {
        if (!isLoggedIn()) {
            redirect('/BookMyHotel-PHP/index.php?page=login');
        }

        $id = $_GET['id'] ?? 0;
        $reservation = $this->reservationModel->find($id);

        if (!$reservation || $reservation['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Booking not found';
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }

        if ($reservation['status'] != 'pending') {
            $_SESSION['error'] = 'This booking is already processed.';
            redirect('/BookMyHotel-PHP/index.php?page=dashboard');
        }

        // Update status to confirmed
        $this->reservationModel->updateStatus($id, 'confirmed');
        
        // Create payment record (simulated)
        $this->paymentModel->create([
            'reservation_id' => $id,
            'amount' => $reservation['total_price'],
            'payment_method' => 'credit_card',
            'transaction_id' => 'TXN' . time() . rand(1000, 9999)
        ]);

        $_SESSION['success'] = 'Payment completed! Your booking is confirmed.';
        redirect('/BookMyHotel-PHP/index.php?page=booking_confirmation&id=' . $id);
    }
}
?>