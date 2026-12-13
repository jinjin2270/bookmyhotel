<?php
$pageTitle = 'Booking Confirmed';
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <i class="fas fa-check-circle text-success fa-5x mb-4"></i>
                    <h2 class="mb-3">Booking Confirmed!</h2>
                    <p class="lead">Your stay at <?= htmlspecialchars($reservation['hotel_name']) ?> has been confirmed.</p>
                    
                    <?php if(isset($_SESSION['applied_promotion'])): ?>
                        <div class="alert alert-success mt-3">
                            <h5><i class="fas fa-tag"></i> Promotion Applied!</h5>
                            <p><strong><?= $_SESSION['applied_promotion']['name'] ?></strong></p>
                            <p>
                                Original: $<?= number_format($_SESSION['applied_promotion']['original_price'], 2) ?>
                                → 
                                Discount: -$<?= number_format($_SESSION['applied_promotion']['discount_amount'], 2) ?>
                                → 
                                <strong>You Saved: $<?= number_format($_SESSION['applied_promotion']['discount_amount'], 2) ?></strong>
                            </p>
                        </div>
                        <?php unset($_SESSION['applied_promotion']); ?>
                    <?php endif; ?>
                    
                    <div class="text-start bg-light p-4 rounded mb-4">
    <h5>Booking Details</h5>
    <p><strong>Booking ID:</strong> #<?= $reservation['id'] ?></p>
    <p><strong>Hotel:</strong> <?= htmlspecialchars($reservation['hotel_name']) ?></p>
    <p><strong>Room:</strong> <?= htmlspecialchars($reservation['room_type']) ?></p>
    <p><strong>Check-in:</strong> <?= date('M d, Y', strtotime($reservation['check_in_date'])) ?></p>
    <p><strong>Check-out:</strong> <?= date('M d, Y', strtotime($reservation['check_out_date'])) ?></p>
    <p><strong>Guests:</strong> <?= $reservation['guest_count'] ?></p>
    <p><strong>Total:</strong> $<?= number_format($reservation['total_price'], 2) ?></p>
    <p><strong>Payment Method:</strong> 
        <?php 
        $paymentMethods = [
            'credit_card' => 'Credit / Debit Card',
            'paypal' => 'PayPal',
            'bank_transfer' => 'Bank Transfer'
        ];
        $method = $payment['payment_method'] ?? 'credit_card';
        echo $paymentMethods[$method] ?? $method;
        ?>
    </p>
    <p><strong>Status:</strong> <span class="badge bg-success"><?= $reservation['status'] ?></span></p>
</div>
                    
                    <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="btn btn-primary">View My Bookings</a>
                    <a href="/BookMyHotel-PHP/" class="btn btn-outline-secondary">Back to Home</a>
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