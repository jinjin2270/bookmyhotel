<?php
$pageTitle = 'Messages';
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
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_users" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="nav-link active">Messages</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=logout" class="nav-link text-danger">Logout</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Contact Messages</h2>
                <span class="badge bg-danger"><?= count(array_filter($messages, function($m) { return $m['status'] === 'unread'; })) ?> unread</span>
            </div>
            
            <?php if(empty($messages)): ?>
                <div class="alert alert-info">No messages.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php foreach($messages as $message): ?>
                                <tr class="<?= $message['status'] === 'unread' ? 'table-warning' : '' ?>" style="cursor: pointer;" onclick="window.location='/BookMyHotel-PHP/index.php?page=admin_message_view&id=<?= $message['id'] ?>'">
                                    <td><?= $message['id'] ?></td>
                                    <td><?= htmlspecialchars($message['name']) ?></td>
                                    <td><?= htmlspecialchars($message['email']) ?></td>
                                    <td><?= htmlspecialchars($message['subject'] ?? 'No subject') ?></td>
                                    <td><?= htmlspecialchars(substr($message['message'], 0, 50)) ?>...</td>
                                    <td>
                                        <span class="badge bg-<?= $message['status'] === 'unread' ? 'warning' : ($message['status'] === 'read' ? 'info' : 'success') ?>">
                                            <?= $message['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="/BookMyHotel-PHP/index.php?page=admin_message_view&id=<?= $message['id'] ?>" class="btn btn-sm btn-primary">View</a>
                                        <a href="/BookMyHotel-PHP/index.php?page=admin_message_delete&id=<?= $message['id'] ?>" class="btn btn-sm btn-danger" onclick="event.stopPropagation(); return confirm('Delete this message?')">Delete</a>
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