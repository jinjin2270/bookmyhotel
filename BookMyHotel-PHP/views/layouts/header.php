<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookMyHotel - <?= $pageTitle ?? 'Luxury Hotel Booking' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/BookMyHotel-PHP/public/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/BookMyHotel-PHP/index.php?page=home">
            <i class="fas fa-hotel me-2"></i>BookMyHotel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=hotels">Hotels</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=contact">Contact</a>
                </li>
            </ul>
            
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <!-- Admin Menu -->
                        <li class="nav-item">
                            <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=admin_dashboard">
                                <i class="fas fa-user-cog me-1"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Customer Menu -->
                        <li class="nav-item">
                            <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=dashboard">
                                <i class="fas fa-user me-1"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=logout">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/BookMyHotel-PHP/index.php?page=login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light px-3" href="/BookMyHotel-PHP/index.php?page=register">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if (isset($_SESSION['success'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<main>