<?php
$pageTitle = $hotel['name'] ?? 'Hotel Details';
ob_start();
?>
<div class="container py-5">
    <!-- Hotel Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><?= htmlspecialchars($hotel['name'] ?? '') ?></h1>
            <div class="stars mb-2">
                <?php for($i = 0; $i < ($hotel['star_rating'] ?? 0); $i++): ?>
                    <i class="fas fa-star text-warning"></i>
                <?php endfor; ?>
            </div>
            <p><i class="fas fa-map-marker-alt me-2"></i><?= htmlspecialchars($hotel['address'] ?? '') ?>, <?= htmlspecialchars($hotel['city'] ?? '') ?>, <?= htmlspecialchars($hotel['country'] ?? '') ?></p>
            <p><?= nl2br(htmlspecialchars($hotel['description'] ?? '')) ?></p>
            <p><strong>Check-in:</strong> <?= htmlspecialchars($hotel['check_in_time'] ?? '3:00 PM') ?> | <strong>Check-out:</strong> <?= htmlspecialchars($hotel['check_out_time'] ?? '12:00 PM') ?></p>
            <?php if(!empty($hotel['phone_number'])): ?>
                <p><i class="fas fa-phone me-2"></i><?= htmlspecialchars($hotel['phone_number']) ?></p>
            <?php endif; ?>
        </div>
        <div class="col-md-4 text-end">
            <div class="bg-light p-4 rounded">
                <h4 class="text-primary"><?= number_format($averageRating ?? 0, 1) ?> / 5</h4>
                <p class="text-muted"><?= count($reviews ?? []) ?> reviews</p>
            </div>
        </div>
    </div>
    
    <!-- Date Selection Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5>Select Your Dates & Guests</h5>
            <form method="GET" action="/BookMyHotel-PHP/index.php?page=hotel" id="dateForm">
                <input type="hidden" name="page" value="hotel">
                <input type="hidden" name="id" value="<?= $hotel['id'] ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Check-in</label>
                        <input type="date" name="check_in" class="form-control" 
                               value="<?= htmlspecialchars($_GET['check_in'] ?? '') ?>" 
                               min="<?= date('Y-m-d') ?>" 
                               id="checkIn"
                               onchange="updateCheckOutMin(); document.getElementById('dateForm').submit();">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check-out</label>
                        <input type="date" name="check_out" class="form-control" 
                               value="<?= htmlspecialchars($_GET['check_out'] ?? '') ?>" 
                               min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                               id="checkOut"
                               onchange="document.getElementById('dateForm').submit();">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Guests</label>
                        <input type="number" name="guests" class="form-control" 
                               value="<?= htmlspecialchars($_GET['guests'] ?? 1) ?>" 
                               min="1" max="10"
                               onchange="document.getElementById('dateForm').submit();">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Update</button>
                    </div>
                </div>
            </form>
            
            <?php 
            $hasDates = !empty($_GET['check_in']) && !empty($_GET['check_out']);
            if($hasDates): 
                $checkIn = new DateTime($_GET['check_in']);
                $checkOut = new DateTime($_GET['check_out']);
                $nights = $checkIn->diff($checkOut)->days;
            ?>
            <div class="alert alert-info mt-3">
                <strong><?= $nights ?></strong> night(s) | 
                <strong><?= htmlspecialchars($_GET['guests'] ?? 1) ?></strong> guest(s) |
                Check-in: <strong><?= date('M d, Y', strtotime($_GET['check_in'])) ?></strong> | 
                Check-out: <strong><?= date('M d, Y', strtotime($_GET['check_out'])) ?></strong>
            </div>
            <?php else: ?>
            <div class="alert alert-warning mt-3">
                <i class="fas fa-exclamation-triangle"></i> 
                Please select check-in and check-out dates to see available rooms and book.
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- ===== PROMOTIONS SECTION ===== -->
    <?php if(!empty($promotions)): ?>
    <div class="card bg-light mb-4">
        <div class="card-body">
            <h5><i class="fas fa-tag text-warning"></i> Special Offers</h5>
            <?php foreach($promotions as $promotion): ?>
                <div class="alert alert-success d-flex align-items-center gap-2">
                    <i class="fas fa-gift"></i>
                    <strong><?= htmlspecialchars($promotion['name']) ?></strong>
                    <?php if($promotion['discount_type'] == 'percentage'): ?>
                        <span class="badge bg-warning text-dark ms-2"><?= $promotion['discount_value'] ?>% OFF</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark ms-2">$<?= number_format($promotion['discount_value'], 2) ?> OFF</span>
                    <?php endif; ?>
                    <small class="text-muted ms-auto">Valid until: <?= date('M d, Y', strtotime($promotion['end_date'])) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- ===== ROOMS SECTION ===== -->
    <h2 class="mb-4">Available Rooms</h2>
    <?php if(empty($rooms)): ?>
        <div class="alert alert-warning">No rooms available at the moment.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($rooms as $room): 
                $guests = $_GET['guests'] ?? 1;
                $hasCapacity = $room['capacity'] >= $guests;
                $canBook = $hasDates && $hasCapacity;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm room-card">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($room['room_type'] ?? '') ?></h5>
                        <p class="card-text"><?= htmlspecialchars($room['description'] ?? '') ?></p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-users me-2"></i>Capacity: <strong><?= $room['capacity'] ?? 0 ?></strong> guests</li>
                            <li><i class="fas fa-bed me-2"></i><?= $room['bed_count'] ?? 0 ?> <?= htmlspecialchars($room['bed_type'] ?? '') ?> bed</li>
                            <li><i class="fas fa-ruler me-2"></i><?= htmlspecialchars($room['size_sqft'] ?? '') ?></li>
                            <?php if(!$hasCapacity): ?>
                                <li><span class="badge bg-warning text-dark">Not enough capacity for <?= $guests ?> guests</span></li>
                            <?php endif; ?>
                        </ul>
                        <div class="price-tag">
                            <h4 class="text-primary">$<?= number_format($room['price_per_night'] ?? 0, 2) ?> / night</h4>
                            
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <?php if($canBook): ?>
                                    <?php 
                                    $checkIn = $_GET['check_in'] ?? '';
                                    $checkOut = $_GET['check_out'] ?? '';
                                    $guests = $_GET['guests'] ?? 1;
                                    $nights = (strtotime($checkOut) - strtotime($checkIn)) / (60 * 60 * 24);
                                    $total = $room['price_per_night'] * $nights;
                                    
                                    // Check if there's a promotion to show on the button
                                    $hasPromo = !empty($promotions);
                                    if($hasPromo && isset($promotions[0])) {
                                        $promoText = ' ' . $promotions[0]['discount_value'] . '% OFF';
                                    } else {
                                        $promoText = '';
                                    }
                                    ?>
                                    <a href="/BookMyHotel-PHP/index.php?page=booking_create&room_id=<?= $room['id'] ?>&check_in=<?= $checkIn ?>&check_out=<?= $checkOut ?>&guests=<?= $guests ?>" 
                                       class="btn btn-success w-100">
                                       Book Now - $<?= number_format($total, 2) ?><?= $promoText ?>
                                    </a>
                                <?php elseif(!$hasDates): ?>
                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="fas fa-calendar-alt me-1"></i> Select Dates First
                                    </button>
                                <?php elseif(!$hasCapacity): ?>
                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="fas fa-users me-1"></i> Capacity Exceeded
                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="/BookMyHotel-PHP/index.php?page=login" class="btn btn-secondary w-100">Login to Book</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- REVIEW SUBMISSION FORM -->
    <?php if(isset($_SESSION['user_id'])): 
        $userId = $_SESSION['user_id'];
        $hasBooked = $reviewModel->hasUserBooked($userId, $hotel['id']);
        $hasReviewed = $reviewModel->hasUserReviewed($userId, $hotel['id']);
    ?>

    <?php if($hasBooked && !$hasReviewed): ?>
        <div id="review-section" class="card mt-5">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Write a Review</h5>
            </div>
            <div class="card-body">
                <p>Share your experience at <?= htmlspecialchars($hotel['name']) ?></p>
                <form action="/BookMyHotel-PHP/index.php?page=review_store" method="POST">
                    <input type="hidden" name="hotel_id" value="<?= $hotel['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Rating</label>
                        <div class="rating-stars">
                            <div class="btn-group" role="group">
                                <?php for($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" class="btn-check" name="rating" id="star<?= $i ?>" value="<?= $i ?>" <?= $i == 5 ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-warning" for="star<?= $i ?>">
                                        <?php for($j = 0; $j < $i; $j++): ?>
                                            <i class="fas fa-star"></i>
                                        <?php endfor; ?>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Review Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Summarize your experience">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Review</label>
                        <textarea name="comment" class="form-control" rows="4" placeholder="Tell us about your stay..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane me-2"></i>Submit Review
                    </button>
                </form>
            </div>
        </div>
    <?php elseif($hasReviewed): ?>
        <div class="alert alert-success mt-5">
            <i class="fas fa-check-circle me-2"></i>
            Thank you for your review!
        </div>
    <?php elseif(!$hasBooked): ?>
        <div class="alert alert-secondary mt-5">
            <i class="fas fa-info-circle me-2"></i>
            You can only review hotels you have booked. 
            <a href="/BookMyHotel-PHP/index.php?page=hotel&id=<?= $hotel['id'] ?>">Book a room</a> to leave a review.
        </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Cancellation & Refund Policy -->
    <?php if(!empty($hotel['cancellation_policy']) || !empty($hotel['refund_policy'])): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Cancellation & Refund Policy</h5>
        </div>
        <div class="card-body">
            <?php if(!empty($hotel['cancellation_policy'])): ?>
                <h6><i class="fas fa-calendar-times me-2 text-warning"></i>Cancellation Policy</h6>
                <p><?= nl2br(htmlspecialchars($hotel['cancellation_policy'])) ?></p>
            <?php endif; ?>
            
            <?php if(!empty($hotel['refund_policy'])): ?>
                <h6><i class="fas fa-undo-alt me-2 text-success"></i>Refund Policy</h6>
                <p><?= nl2br(htmlspecialchars($hotel['refund_policy'])) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Reviews -->
    <?php if(!empty($reviews)): ?>
    <h2 class="mt-5 mb-4">Guest Reviews</h2>
    <div class="row">
        <?php foreach($reviews as $review): ?>
        <div class="col-md-6 mb-3">
            <div class="review-card">
                <div class="d-flex align-items-center mb-2">
                    <div class="avatar me-3"><?= strtoupper(substr($review['user_name'] ?? 'U', 0, 1)) ?></div>
                    <div>
                        <h6 class="mb-0"><?= htmlspecialchars($review['user_name'] ?? '') ?></h6>
                        <small class="text-muted"><?= date('M d, Y', strtotime($review['created_at'] ?? 'now')) ?></small>
                    </div>
                </div>
                <div class="stars mb-2">
                    <?php for($i = 0; $i < ($review['rating'] ?? 0); $i++): ?>
                        <i class="fas fa-star text-warning"></i>
                    <?php endfor; ?>
                </div>
                <p class="mb-0"><?= htmlspecialchars($review['comment'] ?? '') ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
// Auto-submit form when date fields change
document.addEventListener('DOMContentLoaded', function() {
    const checkIn = document.getElementById('checkIn');
    const checkOut = document.getElementById('checkOut');
    
    if (checkIn) {
        checkIn.addEventListener('change', function() {
            document.getElementById('dateForm').submit();
        });
    }
    
    if (checkOut) {
        checkOut.addEventListener('change', function() {
            document.getElementById('dateForm').submit();
        });
    }
});
</script>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>