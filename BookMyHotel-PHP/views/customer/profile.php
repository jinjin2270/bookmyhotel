<?php
$pageTitle = 'My Profile';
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
                </div>
            </div>
            <div class="list-group">
                <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="/BookMyHotel-PHP/index.php?page=bookings" class="list-group-item list-group-item-action">My Bookings</a>
                <a href="/BookMyHotel-PHP/index.php?page=profile" class="list-group-item list-group-item-action active">Profile</a>
                <a href="/BookMyHotel-PHP/index.php?page=logout" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Edit Profile</h4>
                </div>
                <div class="card-body">
                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="/BookMyHotel-PHP/index.php?page=profile_update" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                            <small class="text-muted">Only fill this if you want to change your password</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                        <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="btn btn-secondary">Cancel</a>
                    </form>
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