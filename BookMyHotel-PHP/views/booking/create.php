<?php
$pageTitle = 'Book Room';
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="text-center mb-4">Book Your Stay</h1>
            
            <!-- Room Details -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5><?= htmlspecialchars($hotel['name']) ?></h5>
                    <p><strong>Room:</strong> <?= htmlspecialchars($room['room_type']) ?></p>
                    <p><strong>Price:</strong> $<?= number_format($room['price_per_night'], 2) ?> / night</p>
                    
                    <?php if($nights > 0): ?>
                        <p><strong>Check-in:</strong> <?= date('M d, Y', strtotime($checkIn)) ?></p>
                        <p><strong>Check-out:</strong> <?= date('M d, Y', strtotime($checkOut)) ?></p>
                        <p><strong>Nights:</strong> <?= $nights ?></p>
                        <p><strong>Guests:</strong> <?= $guests ?></p>
                        
                        <?php if($promotion): ?>
                            <div class="alert alert-success mt-3">
                                <h5><i class="fas fa-tag"></i> Promotion Applied!</h5>
                                <p><strong><?= htmlspecialchars($promotion['name']) ?></strong></p>
                                <p>
                                    <?php if($promotion['discount_type'] == 'percentage'): ?>
                                        <?= $promotion['discount_value'] ?>% OFF
                                    <?php else: ?>
                                        $<?= number_format($promotion['discount_value'], 2) ?> OFF
                                    <?php endif; ?>
                                </p>
                                <hr>
                                <p class="mb-0">
                                    <span class="text-muted">Original: $<?= number_format($totalPrice, 2) ?></span>
                                    <span class="mx-2">→</span>
                                    <span class="text-danger"><s>$<?= number_format($totalPrice, 2) ?></s></span>
                                    <span class="mx-2">→</span>
                                    <span class="text-success fw-bold">$<?= number_format($finalPrice, 2) ?></span>
                                </p>
                            </div>
                        <?php endif; ?>
                        
                        <h4 class="text-primary mt-3">Total: $<?= number_format($finalPrice, 2) ?></h4>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            Please select check-in and check-out dates to see the total price.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Booking Form -->
            <form action="/BookMyHotel-PHP/index.php?page=booking_store" method="POST">
                <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                <input type="hidden" name="check_in" value="<?= htmlspecialchars($checkIn) ?>">
                <input type="hidden" name="check_out" value="<?= htmlspecialchars($checkOut) ?>">
                <input type="hidden" name="guests" value="<?= htmlspecialchars($guests) ?>">
                <input type="hidden" name="total_price" value="<?= $finalPrice ?>">
                <input type="hidden" name="promotion_id" value="<?= $promotion['id'] ?? '' ?>">
                
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Guest Details</h5>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Special Requests</label>
                            <textarea name="special_requests" class="form-control" rows="3" placeholder="Any special requests?"></textarea>
                        </div>
                        <div class="mb-3">
    <label class="form-label fw-bold">Select Payment Method</label>
    <div class="row g-3">
        <?php 
        $paymentMethods = $paymentMethods ?? [
            'credit_card' => ['name' => 'Credit / Debit Card', 'icon' => 'fa-credit-card', 'description' => 'Pay securely with your credit or debit card'],
            'paypal' => ['name' => 'PayPal', 'icon' => 'fa-paypal', 'description' => 'Pay with your PayPal account'],
            'bank_transfer' => ['name' => 'Bank Transfer', 'icon' => 'fa-university', 'description' => 'Direct bank transfer (processing may take 1-2 days)']
        ];
        ?>
        <?php foreach($paymentMethods as $key => $method): ?>
        <div class="col-md-4">
            <div class="payment-method-option <?= $key == 'credit_card' ? 'selected' : '' ?>" 
                 onclick="selectPayment('<?= $key ?>')">
                <input type="radio" name="payment_method" value="<?= $key ?>" 
                       id="payment_<?= $key ?>" 
                       <?= $key == 'credit_card' ? 'checked' : '' ?> 
                       class="d-none">
                <label for="payment_<?= $key ?>" class="d-block text-center p-3">
                    <i class="fas <?= $method['icon'] ?> fa-2x mb-2"></i>
                    <h6 class="mb-1"><?= $method['name'] ?></h6>
                    <small class="text-muted"><?= $method['description'] ?></small>
                </label>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

                        <!-- Cancellation Policy -->
<?php if(!empty($hotel['cancellation_policy']) || !empty($hotel['refund_policy'])): ?>
<div class="card shadow-sm mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Booking Policies</h5>
    </div>
    <div class="card-body">
        <?php if(!empty($hotel['cancellation_policy'])): ?>
            <p><strong>Cancellation Policy:</strong> <?= htmlspecialchars($hotel['cancellation_policy']) ?></p>
        <?php endif; ?>
        <?php if(!empty($hotel['refund_policy'])): ?>
            <p><strong>Refund Policy:</strong> <?= htmlspecialchars($hotel['refund_policy']) ?></p>
        <?php endif; ?>
        <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" id="termsCheck" required>
            <label class="form-check-label" for="termsCheck">
                I agree to the cancellation and refund policies.
            </label>
        </div>
    </div>
</div>
<?php endif; ?>

                        
                        <?php if($nights > 0 && $finalPrice > 0): ?>
                            <button type="submit" class="btn btn-success btn-lg w-100">Confirm Booking - $<?= number_format($finalPrice, 2) ?></button>
                        <?php else: ?>
                            <button type="button" class="btn btn-secondary btn-lg w-100" disabled>Please select dates first</button>
                        <?php endif; ?>
                        
                        <a href="/BookMyHotel-PHP/index.php?page=hotel&id=<?= $room['hotel_id'] ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>