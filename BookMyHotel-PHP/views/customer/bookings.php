<?php
$pageTitle = 'My Bookings';
ob_start();
?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="/BookMyHotel-PHP/index.php?page=bookings" class="list-group-item list-group-item-action active">My Bookings</a>
                <a href="/BookMyHotel-PHP/index.php?page=profile" class="list-group-item list-group-item-action">Profile</a>
                <a href="/BookMyHotel-PHP/index.php?page=logout" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>
        <div class="col-md-9">
            <h2>My Bookings</h2>
            
            <?php if(empty($reservations)): ?>
                <div class="alert alert-info">You don't have any bookings yet.</div>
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reservations as $booking): ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['hotel_name']) ?></td>
                                <td><?= htmlspecialchars($booking['room_type']) ?></td>
                                <td><?= date('M d, Y', strtotime($booking['check_in_date'])) ?></td>
                                <td><?= date('M d, Y', strtotime($booking['check_out_date'])) ?></td>
                                <td>$<?= number_format($booking['total_price'], 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                                        <?= $booking['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($booking['status'] == 'confirmed'): ?>
                                        <a href="/BookMyHotel-PHP/index.php?page=booking_cancel&id=<?= $booking['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                                    <?php endif; ?>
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