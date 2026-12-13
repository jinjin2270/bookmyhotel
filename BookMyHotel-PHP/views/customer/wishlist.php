<?php
$pageTitle = 'My Wishlist';
ob_start();
?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="/BookMyHotel-PHP/index.php?page=dashboard" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="/BookMyHotel-PHP/index.php?page=bookings" class="list-group-item list-group-item-action">My Bookings</a>
                <a href="/BookMyHotel-PHP/index.php?page=wishlist" class="list-group-item list-group-item-action active">Wishlist</a>
                <a href="/BookMyHotel-PHP/index.php?page=profile" class="list-group-item list-group-item-action">Profile</a>
                <a href="/BookMyHotel-PHP/index.php?page=logout" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>
        <div class="col-md-9">
            <h2>My Wishlist</h2>
            <p class="text-muted">Hotels you have saved for later</p>
            
            <?php if(empty($savedHotels)): ?>
                <div class="alert alert-info">
                    You don't have any saved hotels yet. 
                    <a href="/BookMyHotel-PHP/index.php?page=hotels">Browse Hotels</a>
                </div>
            <?php else: ?>
                <div class="row g-4" id="wishlistContainer">
                    <?php foreach($savedHotels as $hotel): ?>
                    <div class="col-md-4 wishlist-item">
                        <div class="hotel-card h-100">
                            <div class="position-relative">
                                <img src="/BookMyHotel-PHP/public/images/<?= $hotel['image'] ?? 'hotel-placeholder.jpg' ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($hotel['name']) ?>"
                                     loading="lazy"
                                     onerror="this.style.display='none';">
                                
                                <!-- SAVE (WISHLIST) BUTTON -->
                                <button class="btn btn-save position-absolute top-0 end-0 m-2 saved" 
                                        onclick="toggleWishlist(<?= $hotel['id'] ?>, this)">
                                    <i class="fas fa-heart" style="color: #dc3545;"></i>
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="stars mb-2">
                                    <?php for($i = 0; $i < $hotel['star_rating']; $i++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <h5 class="card-title"><?= htmlspecialchars($hotel['name']) ?></h5>
                                <p class="card-text">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <?= htmlspecialchars($hotel['city']) ?>, <?= htmlspecialchars($hotel['country']) ?>
                                </p>
                                <a href="/BookMyHotel-PHP/index.php?page=hotel&id=<?= $hotel['id'] ?>" 
                                   class="btn btn-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ===== ADD JAVASCRIPT FOR WISHLIST PAGE ===== -->
<script>
function toggleWishlist(hotelId, button) {
    console.log('Wishlist toggle called for hotel:', hotelId);
    
    fetch('/BookMyHotel-PHP/index.php?page=hotel_toggle_wishlist', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'hotel_id=' + hotelId
    })
    .then(response => response.json())
    .then(data => {
        console.log('Response:', data);
        if (data.success) {
            if (data.action === 'removed') {
                // Remove the card from the page
                var card = button.closest('.col-md-4');
                if (card) {
                    card.style.display = 'none';
                    // Check if there are no more hotels
                    setTimeout(function() {
                        var remaining = document.querySelectorAll('.col-md-4:not([style*="display: none"])');
                        if (remaining.length === 0) {
                            location.reload(); // Reload to show empty message
                        }
                    }, 500);
                }
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>