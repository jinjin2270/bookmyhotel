<?php
$pageTitle = 'Booking Details';
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Booking Details</h1>
                <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Booking #<?= $booking['id'] ?></h5>
                </div>
                <div class="card-body">
                    <!-- Booking Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Hotel Information</h6>
                            <p><strong>Hotel:</strong> <?= htmlspecialchars($booking['hotel_name']) ?></p>
                            <p><strong>Room Type:</strong> <?= htmlspecialchars($booking['room_type']) ?></p>
                            <p><strong>Guest Count:</strong> <?= $booking['guest_count'] ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Stay Details</h6>
                            <p><strong>Check-in:</strong> <?= date('M d, Y', strtotime($booking['check_in_date'])) ?></p>
                            <p><strong>Check-out:</strong> <?= date('M d, Y', strtotime($booking['check_out_date'])) ?></p>
                            <?php 
                            $nights = (strtotime($booking['check_out_date']) - strtotime($booking['check_in_date'])) / (60 * 60 * 24);
                            ?>
                            <p><strong>Nights:</strong> <?= $nights ?></p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Payment Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Payment Information</h6>
                            <p><strong>Total Price:</strong> <span class="h4 text-primary">$<?= number_format($booking['total_price'], 2) ?></span></p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?= $booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                                    <?= strtoupper($booking['status']) ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Special Requests</h6>
                            <p><?= htmlspecialchars($booking['special_requests'] ?? 'None') ?></p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- ===== ACTIONS SECTION ===== -->
                    <div class="mt-3">
                        <h6 class="text-muted">Actions</h6>
                        <div class="d-flex gap-2 flex-wrap">
                            <!-- Cancel Button (only for confirmed bookings) -->
                            <?php if($booking['status'] == 'confirmed'): ?>
                                <a href="/BookMyHotel-PHP/index.php?page=booking_cancel&id=<?= $booking['id'] ?>" 
                                class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    <i class="fas fa-times me-2"></i>Cancel Booking
                                </a>
                            <?php endif; ?>
                            
                            <!-- Review Button -->
                            <?php 
                            $hasReviewed = $reviewModel->hasUserReviewed($_SESSION['user_id'], $booking['hotel_id'] ?? 0);
                            ?>
                            <?php if($booking['status'] == 'confirmed' && !$hasReviewed): ?>
                                <a href="/BookMyHotel-PHP/index.php?page=hotel&id=<?= $booking['hotel_id'] ?? 0 ?>#review-section" 
                                class="btn btn-success">
                                    <i class="fas fa-star me-2"></i>Write a Review
                                </a>
                            <?php elseif($hasReviewed): ?>
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-check me-2"></i>Already Reviewed
                                </button>
                            <?php endif; ?>
                            
                            <!-- View Hotel Button -->
                            <a href="/BookMyHotel-PHP/index.php?page=hotel&id=<?= $booking['hotel_id'] ?? 0 ?>" 
                            class="btn btn-outline-primary">
                                <i class="fas fa-hotel me-2"></i>View Hotel
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>