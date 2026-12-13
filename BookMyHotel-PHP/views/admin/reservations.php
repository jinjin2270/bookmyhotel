<?php
$pageTitle = 'Manage Reservations';
ob_start();
?>
<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2">
            <div class="admin-sidebar p-3">
                <h5 class="text-white mb-3">Admin Panel</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_dashboard" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_hotels" class="nav-link">Hotels</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_rooms" class="nav-link">Rooms</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reservations" class="nav-link active">Reservations</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reviews" class="nav-link">Reviews</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_promotions" class="nav-link">Promotions</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_users" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="nav-link">Messages</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=logout" class="nav-link text-danger">Logout</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Reservations</h2>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="page" value="admin_reservations">
                    <input type="date" name="date" class="form-control" value="<?= $date ?>">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Hotel</th>
        <th>Room</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Status</th>
    </tr>
</thead>
<tbody>
    <?php foreach($reservations as $reservation): ?>
    <tr>
        <td><?= $reservation['id'] ?></td>
        <td><?= htmlspecialchars($reservation['customer_name'] ?? 'N/A') ?></td>
        <td><?= htmlspecialchars($reservation['hotel_name'] ?? 'N/A') ?></td>
        <td><?= htmlspecialchars($reservation['room_type'] ?? 'N/A') ?></td>
        <td><?= date('M d, Y', strtotime($reservation['check_in_date'])) ?></td>
        <td><?= date('M d, Y', strtotime($reservation['check_out_date'])) ?></td>
        <td>$<?= number_format($reservation['total_price'], 2) ?></td>
        <td>
            <?php 
            $paymentMethods = [
                'credit_card' => '💳 Card',
                'paypal' => '💰 PayPal',
                'bank_transfer' => '🏦 Transfer'
            ];
            $method = $reservation['payment_method'] ?? 'credit_card';
            echo $paymentMethods[$method] ?? $method;
            ?>
        </td>
        <td>
            <span class="badge bg-<?= $reservation['status'] == 'confirmed' ? 'success' : ($reservation['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                <?= $reservation['status'] ?>
            </span>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>
                </table>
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