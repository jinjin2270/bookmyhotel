<?php
$pageTitle = 'Dashboard';
ob_start();
?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="avatar-lg mb-3"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                    <h5><?= htmlspecialchars($user['name']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                    <a href="/BookMyHotel-PHP/index.php?page=profile" class="btn btn-outline-primary btn-sm">Edit Profile</a>
                </div>
            </div>
            <div class="list-group">
                <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="list-group-item list-group-item-action active">Dashboard</a>
                <a href="/BookMyHotel-PHP/index.php?page=profile" class="list-group-item list-group-item-action">Profile</a>
                <a href="/BookMyHotel-PHP/index.php?page=logout" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>
        <div class="col-md-9">
            <h2>Welcome, <?= htmlspecialchars($user['name']) ?>!</h2>
            <p class="text-muted">Here's an overview of your bookings.</p>
            
            <?php if(empty($reservations)): ?>
                <div class="alert alert-info">You don't have any bookings yet. <a href="/BookMyHotel-PHP/index.php?page=hotels">Browse Hotels</a></div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Hotel</th>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reservations as $booking): ?>
                            <tr onclick="window.location='/BookMyHotel-PHP/index.php?page=booking_details&id=<?= $booking['id'] ?>'" style="cursor: pointer;">
                                <td><?= htmlspecialchars($booking['hotel_name']) ?></td>
                                <td><?= htmlspecialchars($booking['room_type']) ?></td>
                                <td><?= date('M d', strtotime($booking['check_in_date'])) ?></td>
                                <td><?= date('M d', strtotime($booking['check_out_date'])) ?></td>
                                <td>$<?= number_format($booking['total_price'], 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                                        <?= $booking['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/BookMyHotel-PHP/index.php?page=booking_details&id=<?= $booking['id'] ?>" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>