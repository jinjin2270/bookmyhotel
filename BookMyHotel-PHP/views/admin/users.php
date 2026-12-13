<?php
$pageTitle = 'Manage Users';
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
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reviews" class="nav-link">Reviews</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_promotions" class="nav-link">Promotions</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_users" class="nav-link active">Users</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="nav-link">Messages</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=logout" class="nav-link text-danger">Logout</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Users</h2>
                <span class="badge bg-primary"><?= count($users) ?> Users</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($users)): ?>
                            <tr><td colspan="5" class="text-center">No users found.</td></tr>
                        <?php else: ?>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : 'secondary' ?>"><?= $user['role'] ?></span></td>
                                <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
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