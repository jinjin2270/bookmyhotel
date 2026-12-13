<?php
$pageTitle = 'Manage Reviews';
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
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reservations" class="nav-link">Reservations</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reviews" class="nav-link active">Reviews</a></li>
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
                <h2>Manage Reviews</h2>
                <span class="badge bg-primary"><?= count($reviews) ?> Total Reviews</span>
            </div>
            
            <?php if(empty($reviews)): ?>
                <div class="alert alert-info">No reviews found.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Hotel</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reviews as $review): ?>
                            <tr>
                                <td><?= $review['id'] ?></td>
                                <td><?= htmlspecialchars($review['user_name'] ?? 'Unknown') ?></td>
                                <td><?= htmlspecialchars($review['hotel_name'] ?? 'Unknown') ?></td>
                                <td>
                                    <?php for($i = 0; $i < $review['rating']; $i++): ?>
                                        <i class="fas fa-star text-warning"></i>
                                    <?php endfor; ?>
                                </td>
                                <td><?= htmlspecialchars(substr($review['comment'], 0, 50)) ?>...</td>
                                <td><span class="badge bg-success"><?= $review['status'] ?></span></td>
                                <td>
                                    <a href="/BookMyHotel-PHP/index.php?page=admin_review_delete&id=<?= $review['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Delete this review?')">Delete</a>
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