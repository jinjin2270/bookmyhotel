<?php
$pageTitle = 'Admin Dashboard';
ob_start();
?>
<div class="container-fluid py-4">
    <div class="row">
        
        <!-- Sidebar -->
<div class="col-md-2">
    <div class="admin-sidebar p-3">
        <h5 class="text-white mb-3">Admin Panel</h5>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=admin_dashboard" class="nav-link active">Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=admin_hotels" class="nav-link">Hotels</a>
            </li>
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=admin_rooms" class="nav-link">Rooms</a>
            </li>
            <li class="nav-item position-relative">
                <a href="/BookMyHotel-PHP/index.php?page=admin_reservations" class="nav-link">
                    Reservations
                    <?php if(isset($pendingBookings) && $pendingBookings > 0): ?>
                        <span class="badge bg-warning rounded-pill ms-2"><?= $pendingBookings ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=admin_reviews" class="nav-link">Reviews</a>
            </li>
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=admin_promotions" class="nav-link">Promotions</a>
            </li>
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=admin_users" class="nav-link">Users</a>
            </li>
            <li class="nav-item position-relative">
                <a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="nav-link">
                    Messages
                    <?php if(isset($unreadMessages) && $unreadMessages > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-2"><?= $unreadMessages ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a href="/BookMyHotel-PHP/index.php?page=logout" class="nav-link text-danger">Logout</a>
            </li>
        </ul>
    </div>
</div>
        
        <!-- Content -->
        <div class="col-md-10">
            <h2>Dashboard</h2>
            <p class="text-muted">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>
            
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card bg-primary text-white p-3 rounded">
                        <h6>Total Hotels</h6>
                        <h3><?= $totalHotels ?? 0 ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card bg-success text-white p-3 rounded">
                        <h6>Total Rooms</h6>
                        <h3><?= $totalRooms ?? 0 ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card bg-warning text-white p-3 rounded">
                        <h6>Total Bookings</h6>
                        <h3><?= $totalBookings ?? 0 ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card bg-danger text-white p-3 rounded">
                        <h6>Revenue</h6>
                        <h3>$<?= number_format($totalRevenue ?? 0, 2) ?></h3>
                    </div>
                </div>
            </div>
            
            <!-- Analytics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card bg-info text-white p-3 rounded">
                        <h6><i class="fas fa-calendar-check me-2"></i>Room Nights</h6>
                        <h3><?= number_format($totalRoomNights ?? 0) ?></h3>
                        <small>Total room nights booked</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-secondary text-white p-3 rounded">
                        <h6><i class="fas fa-dollar-sign me-2"></i>Average Daily Rate (ADR)</h6>
                        <h3>$<?= number_format($adr ?? 0, 2) ?></h3>
                        <small>Revenue ÷ Room Nights</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-dark text-white p-3 rounded">
                        <h6><i class="fas fa-users me-2"></i>Total Users</h6>
                        <h3><?= $totalUsers ?? 0 ?></h3>
                        <small>Registered customers</small>
                    </div>
                </div>
            </div>
            
            <!-- Hotel Performance -->
            <?php if(!empty($hotelAnalytics)): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-hotel me-2"></i>Hotel Performance</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Hotel</th>
                                    <th>Bookings</th>
                                    <th>Room Nights</th>
                                    <th>Revenue</th>
                                    <th>ADR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($hotelAnalytics as $hotel): ?>
                                <tr>
                                    <td><?= htmlspecialchars($hotel['hotel_name']) ?></td>
                                    <td><?= $hotel['total_bookings'] ?? 0 ?></td>
                                    <td><?= number_format($hotel['room_nights'] ?? 0) ?></td>
                                    <td>$<?= number_format($hotel['revenue'] ?? 0, 2) ?></td>
                                    <td>$<?= number_format($hotel['adr'] ?? 0, 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Monthly Trends -->
            <?php if(!empty($monthlyStats)): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Monthly Trends</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Bookings</th>
                                    <th>Room Nights</th>
                                    <th>Revenue</th>
                                    <th>ADR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($monthlyStats as $stat): ?>
                                <tr>
                                    <td><?= date('M Y', strtotime($stat['month'] . '-01')) ?></td>
                                    <td><?= $stat['bookings'] ?></td>
                                    <td><?= number_format($stat['room_nights'] ?? 0) ?></td>
                                    <td>$<?= number_format($stat['revenue'] ?? 0, 2) ?></td>
                                    <td>$<?= number_format($stat['adr'] ?? 0, 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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