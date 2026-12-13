<?php
$pageTitle = 'About Us';
ob_start();
?>
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 fw-bold mb-3">About BookMyHotel</h1>
            <p class="lead text-muted">Your trusted partner for luxury hotel bookings across Asia and Europe.</p>
            <div class="divider mx-auto"></div>
        </div>
    </div>
    
    <!-- Mission & Vision -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="icon-box bg-primary bg-opacity-10 rounded-circle mb-3">
                        <i class="fas fa-bullseye text-primary fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Our Mission</h4>
                    <p class="text-muted">To provide travelers with the best hotel booking experience by offering competitive prices, a wide selection of accommodations, and exceptional customer service.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="icon-box bg-success bg-opacity-10 rounded-circle mb-3">
                        <i class="fas fa-eye text-success fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Our Vision</h4>
                    <p class="text-muted">To become the leading hotel booking platform that connects travelers with the perfect stay, every time, while making travel more accessible and enjoyable for everyone.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Why Choose Us -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Why Choose BookMyHotel</h2>
            <p class="text-muted">We make hotel booking simple, secure, and affordable</p>
        </div>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="text-center p-4">
                <div class="feature-icon bg-primary text-white mx-auto mb-3">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5 class="fw-bold">Secure Payment</h5>
                <p class="text-muted">Your transactions are 100% secure and encrypted.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-4">
                <div class="feature-icon bg-success text-white mx-auto mb-3">
                    <i class="fas fa-tag"></i>
                </div>
                <h5 class="fw-bold">Best Price Guarantee</h5>
                <p class="text-muted">We offer the best rates for luxury hotels.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-4">
                <div class="feature-icon bg-warning text-white mx-auto mb-3">
                    <i class="fas fa-clock"></i>
                </div>
                <h5 class="fw-bold">Instant Booking</h5>
                <p class="text-muted">Book and confirm your stay in seconds.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-4">
                <div class="feature-icon bg-info text-white mx-auto mb-3">
                    <i class="fas fa-headset"></i>
                </div>
                <h5 class="fw-bold">24/7 Support</h5>
                <p class="text-muted">Our team is here to help anytime.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-4">
                <div class="feature-icon bg-danger text-white mx-auto mb-3">
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="fw-bold">Verified Reviews</h5>
                <p class="text-muted">Read authentic reviews from verified guests.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-4">
                <div class="feature-icon bg-secondary text-white mx-auto mb-3">
                    <i class="fas fa-globe"></i>
                </div>
                <h5 class="fw-bold">Global Selection</h5>
                <p class="text-muted">Handpicked luxury hotels across Asia and Europe.</p>
            </div>
        </div>
    </div>
    
    <!-- Our Story -->
    <div class="row g-4 mb-5 align-items-center">
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&h=400&fit=crop" 
                 class="img-fluid rounded-4 shadow-sm" 
                 alt="Luxury hotel lobby"
                 style="width:100%; height:350px; object-fit:cover;"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="about-image-placeholder" style="display: none; min-height: 350px; background: linear-gradient(135deg, #1A3A5C, #2A5A8C); border-radius: 16px; align-items: center; justify-content: center; flex-direction: column; color: white;">
                <div class="about-image-content text-center p-4">
                    <i class="fas fa-hotel fa-5x mb-3" style="color: #C9A227;"></i>
                    <h3 class="text-white">BookMyHotel</h3>
                    <p class="text-white-50">Luxury Hotel Booking</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-3">Our Story</h2>
            <p>BookMyHotel was founded in 2026 with a simple mission: to make hotel booking easy, transparent, and affordable for travelers around the world.</p>
            <p>Starting with four luxury hotels in Asia and Europe, we've grown into a trusted platform connecting travelers with the best accommodations at the best prices.</p>
            <p>We believe that everyone deserves a perfect stay, whether you're traveling for business or pleasure.</p>
            <div class="row mt-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <span class="fw-bold text-primary fs-2 me-2">4+</span>
                        <span class="text-muted">Luxury Hotels</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <span class="fw-bold text-primary fs-2 me-2">12+</span>
                        <span class="text-muted">Countries</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Team -->
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Meet Our Team</h2>
            <p class="text-muted">Dedicated professionals committed to your travel experience</p>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-3 text-center">
            <div class="team-member">
                <div class="avatar-circle mx-auto mb-3">JD</div>
                <h6 class="fw-bold mb-0">John Doe</h6>
                <p class="text-muted small">CEO & Founder</p>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="team-member">
                <div class="avatar-circle mx-auto mb-3">AS</div>
                <h6 class="fw-bold mb-0">Alice Smith</h6>
                <p class="text-muted small">Head of Operations</p>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="team-member">
                <div class="avatar-circle mx-auto mb-3">MW</div>
                <h6 class="fw-bold mb-0">Michael Wong</h6>
                <p class="text-muted small">Head of Partnerships</p>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="team-member">
                <div class="avatar-circle mx-auto mb-3">KL</div>
                <h6 class="fw-bold mb-0">Katie Lee</h6>
                <p class="text-muted small">Customer Support</p>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/layouts/header.php';
echo $content;
require_once __DIR__ . '/layouts/footer.php';
?>