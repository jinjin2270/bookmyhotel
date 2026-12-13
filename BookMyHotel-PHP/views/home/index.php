<?php
$pageTitle = 'Find Your Perfect Stay';
ob_start();
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container">
            <div class="row justify-content-center text-center text-white">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInUp">Find Your Perfect Stay</h1>
                    <p class="lead mb-5 animate__animated animate__fadeInUp animate__delay-1s">Luxury hotels across Asia & Europe</p>
                    
                    <!-- Search Form -->
<div class="search-form animate__animated animate__fadeInUp animate__delay-2s">
    <form action="/BookMyHotel-PHP/index.php?page=hotels" method="GET">
        <input type="hidden" name="page" value="hotels">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <input type="text" name="city" class="form-control form-control-lg" 
                       placeholder="📍 Destination (City or Country)"
                       value="<?= htmlspecialchars($_GET['city'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="date" name="check_in" class="form-control form-control-lg" 
                       value="<?= htmlspecialchars($_GET['check_in'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="date" name="check_out" class="form-control form-control-lg" 
                       value="<?= htmlspecialchars($_GET['check_out'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="number" name="guests" class="form-control form-control-lg" 
                       value="<?= htmlspecialchars($_GET['guests'] ?? 1) ?>" 
                       min="1" max="10" placeholder="Guests">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-lg w-100" 
                        style="display: flex; align-items: center; justify-content: center; height: 58px;">
                    <i class="fas fa-search" style="font-size: 1.3rem;"></i>
                </button>
            </div>
        </div>
    </form>
</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED HOTELS ===== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Luxury Collection</span>
            <h2 class="section-title">Featured Hotels</h2>
            <p class="text-muted">Handpicked luxury accommodations for your perfect stay</p>
        </div>
        
        <div class="row g-4">
            <?php foreach($hotels as $index => $hotel): 
                // Use image from database or fallback
                $imagePath = !empty($hotel['image']) ? $hotel['image'] : 'hotel-placeholder.jpg';
            ?>
<div class="col-md-3">
    <div class="hotel-card">
        <div class="position-relative">
            <img src="/BookMyHotel-PHP/public/images/<?= $imagePath ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($hotel['name']) ?>"
                 loading="lazy"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="card-img-placeholder" style="display: none; height: 220px; background: linear-gradient(135deg, #1A3A5C, #2A5A8C); align-items: center; justify-content: center; flex-direction: column; color: white;">
                <i class="fas fa-hotel fa-3x mb-2" style="opacity: 0.5;"></i>
                <span style="font-weight: 600; font-size: 1.1rem;"><?= htmlspecialchars($hotel['name']) ?></span>
            </div>

            <!-- Promotion Badge - MOVED TO TOP-RIGHT -->
            <?php if(!empty($hotel['has_promotion']) && !empty($hotel['best_promotion'])): ?>
                <div class="position-absolute top-0 end-0 m-2" style="z-index: 10;">
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="fas fa-tag me-1"></i>
                        <?php 
                        $promo = $hotel['best_promotion'];
                        if($promo['discount_type'] == 'percentage') {
                            echo $promo['discount_value'] . '% OFF';
                        } else {
                            echo '$' . number_format($promo['discount_value'], 0) . ' OFF';
                        }
                        ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="stars mb-2">
                <?php for($i = 0; $i < $hotel['star_rating']; $i++): ?>
                    <i class="fas fa-star"></i>
                <?php endfor; ?>
            </div>
            <h5 class="card-title"><?= htmlspecialchars($hotel['name']) ?></h5>
            <p class="card-text">
                <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                <?= htmlspecialchars($hotel['city']) ?>, <?= htmlspecialchars($hotel['country']) ?>
            </p>
            <a href="/BookMyHotel-PHP/index.php?page=hotel&id=<?= $hotel['id'] ?>" class="btn btn-primary w-100">View Details</a>
        </div>
    </div>
</div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== WHY CHOOSE US ===== -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Why Book With Us</span>
            <h2 class="section-title">Why Choose BookMyHotel</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">Your transactions are safe and encrypted</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h5>Best Price</h5>
                    <p class="text-muted">We guarantee the best rates</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5>Instant Confirmation</h5>
                    <p class="text-muted">Book and confirm in seconds</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">We're here to help anytime</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== AMENITIES / SERVICES ===== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">World-Class Amenities</span>
            <h2 class="section-title">Our Services</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="amenity-card">
                    <div class="amenity-image" style="background-image: url('/BookMyHotel-PHP/public/images/spa.jpg'); background-size: cover; background-position: center; height: 200px; border-radius: 16px; position: relative;">
                        <div class="amenity-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 1.5rem; background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: white; border-radius: 0 0 16px 16px; display: flex; align-items: center; gap: 0.75rem; font-weight: 600; font-size: 1.1rem;">
                            <i class="fas fa-spa" style="color: #C9A227;"></i>
                            <span>Luxury Spa</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="amenity-card">
                    <div class="amenity-image" style="background-image: url('/BookMyHotel-PHP/public/images/restaurant.jpg'); background-size: cover; background-position: center; height: 200px; border-radius: 16px; position: relative;">
                        <div class="amenity-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 1.5rem; background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: white; border-radius: 0 0 16px 16px; display: flex; align-items: center; gap: 0.75rem; font-weight: 600; font-size: 1.1rem;">
                            <i class="fas fa-utensils" style="color: #C9A227;"></i>
                            <span>Fine Dining</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="amenity-card">
                    <div class="amenity-image" style="background-image: url('/BookMyHotel-PHP/public/images/pool.jpg'); background-size: cover; background-position: center; height: 200px; border-radius: 16px; position: relative;">
                        <div class="amenity-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 1.5rem; background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: white; border-radius: 0 0 16px 16px; display: flex; align-items: center; gap: 0.75rem; font-weight: 600; font-size: 1.1rem;">
                            <i class="fas fa-swimmer" style="color: #C9A227;"></i>
                            <span>Swimming Pool</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="amenity-card">
                    <div class="amenity-image" style="background-image: url('/BookMyHotel-PHP/public/images/gym.jpg'); background-size: cover; background-position: center; height: 200px; border-radius: 16px; position: relative;">
                        <div class="amenity-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 1.5rem; background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: white; border-radius: 0 0 16px 16px; display: flex; align-items: center; gap: 0.75rem; font-weight: 600; font-size: 1.1rem;">
                            <i class="fas fa-dumbbell" style="color: #C9A227;"></i>
                            <span>Fitness Center</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== GUEST REVIEWS ===== -->
<?php if(!empty($reviews)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Testimonials</span>
            <h2 class="section-title">What Our Guests Say</h2>
        </div>
        
        <div class="row g-4">
            <?php foreach($reviews as $review): ?>
            <div class="col-md-4">
                <div class="review-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar me-3">
                            <?= strtoupper(substr($review['user_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($review['user_name']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($review['hotel_name']) ?></small>
                        </div>
                    </div>
                    <div class="stars mb-2">
                        <?php for($i = 0; $i < $review['rating']; $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="mb-0">"<?= htmlspecialchars(substr($review['comment'], 0, 120)) ?>..."</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== NEWSLETTER ===== -->
<section class="newsletter-section">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Stay Updated</h3>
                <p class="mb-4">Subscribe to receive exclusive offers and updates</p>
                <form action="/BookMyHotel-PHP/index.php?page=home" method="POST">
                    <div class="d-flex gap-2">
                        <input type="email" name="newsletter_email" class="form-control form-control-lg" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-gold btn-lg">Subscribe</button>
                    </div>
                </form>
                <?php if(isset($_SESSION['newsletter_success'])): ?>
                    <div class="alert alert-success mt-3">
                        <?= $_SESSION['newsletter_success']; unset($_SESSION['newsletter_success']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>