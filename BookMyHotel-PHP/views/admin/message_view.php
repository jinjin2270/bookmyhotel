<?php
$pageTitle = 'View Message';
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
                <h2>View Message</h2>
                <a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Messages
                </a>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Message from <?= htmlspecialchars($message['name']) ?></h5>
                        <span class="badge bg-<?= $message['status'] === 'unread' ? 'warning' : 'success' ?>">
                            <?= $message['status'] ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>From:</strong> <?= htmlspecialchars($message['name']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($message['email']) ?>"><?= htmlspecialchars($message['email']) ?></a>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Subject:</strong> <?= htmlspecialchars($message['subject'] ?? 'No subject') ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Received:</strong> <?= date('M d, Y H:i', strtotime($message['created_at'])) ?>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold">Message:</h6>
                        <div class="p-3 bg-light rounded">
                            <?= nl2br(htmlspecialchars($message['message'])) ?>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <?php if($message['status'] === 'unread'): ?>
                            <a href="/BookMyHotel-PHP/index.php?page=admin_message_read&id=<?= $message['id'] ?>" class="btn btn-primary">Mark as Read</a>
                        <?php endif; ?>
                        <a href="mailto:<?= htmlspecialchars($message['email']) ?>" class="btn btn-success">
                            <i class="fas fa-reply me-2"></i>Reply by Email
                        </a>
                        <a href="/BookMyHotel-PHP/index.php?page=admin_message_delete&id=<?= $message['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this message?')">Delete</a>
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