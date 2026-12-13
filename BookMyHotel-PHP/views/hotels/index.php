<?php
$pageTitle = 'Search Hotels';
ob_start();

?>
<div class="container py-5">
    <h1 class="text-center mb-4">Search Hotels</h1>
    
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-sliders-h me-2"></i>Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="/BookMyHotel-PHP/index.php?page=hotels" id="filterForm">
                        <input type="hidden" name="page" value="hotels">
                        
                        <!-- City -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Destination</label>
                            <input type="text" name="city" class="form-control" 
                                   placeholder="City or Country" 
                                   value="<?= htmlspecialchars($_GET['city'] ?? '') ?>">
                        </div>
                        
                        <!-- Guests -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Guests</label>
                            <input type="number" name="guests" class="form-control" 
                                   value="<?= htmlspecialchars($_GET['guests'] ?? 1) ?>" 
                                   min="1" max="10">
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Price Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control" 
                                           placeholder="Min" 
                                           value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"
                                           min="0">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control" 
                                           placeholder="Max" 
                                           value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"
                                           min="0">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Promotions Filter -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Special Offers</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="has_promotion" value="yes"
                                       id="has_promotion"
                                       <?= isset($_GET['has_promotion']) && $_GET['has_promotion'] == 'yes' ? 'checked' : '' ?>
                                       onchange="document.getElementById('filterForm').submit();">
                                <label class="form-check-label" for="has_promotion">
                                    <i class="fas fa-tag text-success me-1"></i> Show only hotels with promotions
                                </label>
                            </div>
                        </div>
                        
                        <!-- Star Rating -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Star Rating</label>
                            <select name="star_rating" class="form-control">
                                <option value="0">Any</option>
                                <option value="5" <?= ($_GET['star_rating'] ?? 0) == 5 ? 'selected' : '' ?>>★★★★★</option>
                                <option value="4" <?= ($_GET['star_rating'] ?? 0) == 4 ? 'selected' : '' ?>>★★★★+</option>
                                <option value="3" <?= ($_GET['star_rating'] ?? 0) == 3 ? 'selected' : '' ?>>★★★+</option>
                                <option value="2" <?= ($_GET['star_rating'] ?? 0) == 2 ? 'selected' : '' ?>>★★+</option>
                            </select>
                        </div>
                        
                        <!-- Amenities -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Amenities</label>
                            <?php 
                            $selectedAmenities = $_GET['amenities'] ?? [];
                            $amenitiesList = ['WiFi', 'Swimming Pool', 'Spa', 'Restaurant', 'Bar', 'Fitness Center', 'Pet Friendly', 'Parking'];
                            foreach($amenitiesList as $amenity): 
                            ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="amenities[]" value="<?= $amenity ?>"
                                       id="amenity_<?= str_replace(' ', '_', $amenity) ?>"
                                       <?= in_array($amenity, $selectedAmenities) ? 'checked' : '' ?>
                                       onchange="document.getElementById('filterForm').submit();">
                                <label class="form-check-label" for="amenity_<?= str_replace(' ', '_', $amenity) ?>">
                                    <?= $amenity ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Date Range -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dates</label>
                            <input type="date" name="check_in" class="form-control mb-2" 
                                   value="<?= htmlspecialchars($_GET['check_in'] ?? '') ?>"
                                   placeholder="Check-in">
                            <input type="date" name="check_out" class="form-control" 
                                   value="<?= htmlspecialchars($_GET['check_out'] ?? '') ?>"
                                   placeholder="Check-out">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Apply Filters
                        </button>
                        
                        <a href="/BookMyHotel-PHP/index.php?page=hotels" class="btn btn-secondary w-100 mt-2">
                            <i class="fas fa-undo me-2"></i>Reset
                        </a>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Results -->
        <div class="col-md-9">
            <!-- Sorting Options -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <span class="text-muted"><i class="fas fa-hotel me-1"></i> <?= count($hotels) ?> hotels found</span>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <label class="text-muted mb-0 small">Sort by:</label>
                    <form method="GET" action="/BookMyHotel-PHP/index.php?page=hotels" id="sortForm" class="d-flex gap-2">
                        <input type="hidden" name="page" value="hotels">
                        <?php 
                        // Preserve all existing filters
                        $params = $_GET;
                        unset($params['sort_by']);
                        unset($params['sort_order']);
                        foreach($params as $key => $value) {
                            if (is_array($value)) {
                                foreach($value as $v) {
                                    echo '<input type="hidden" name="' . $key . '[]" value="' . htmlspecialchars($v) . '">';
                                }
                            } else {
                                echo '<input type="hidden" name="' . $key . '" value="' . htmlspecialchars($value) . '">';
                            }
                        }
                        ?>
                        <select name="sort_by" class="form-select form-select-sm" onchange="this.form.submit();" style="width: auto;">
                            <option value="name" <?= ($_GET['sort_by'] ?? 'name') == 'name' ? 'selected' : '' ?>>Name</option>
                            <option value="price" <?= ($_GET['sort_by'] ?? '') == 'price' ? 'selected' : '' ?>>Price</option>
                            <option value="rating" <?= ($_GET['sort_by'] ?? '') == 'rating' ? 'selected' : '' ?>>Rating</option>
                        </select>
                        <select name="sort_order" class="form-select form-select-sm" onchange="this.form.submit();" style="width: auto;">
                            <option value="asc" <?= ($_GET['sort_order'] ?? 'asc') == 'asc' ? 'selected' : '' ?>>↑ Ascending</option>
                            <option value="desc" <?= ($_GET['sort_order'] ?? '') == 'desc' ? 'selected' : '' ?>>↓ Descending</option>
                        </select>
                    </form>
                </div>
            </div>
            
            <?php if(empty($hotels)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>No hotels found</h4>
                    <p class="text-muted">Try adjusting your search criteria</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach($hotels as $hotel): 
                        // Use image from database, fallback to placeholder
                        $imagePath = !empty($hotel['image']) ? $hotel['image'] : 'hotel-placeholder.jpg';
                        
                        // Check if image file actually exists
                        $imageFullPath = $_SERVER['DOCUMENT_ROOT'] . '/BookMyHotel-PHP/public/images/' . $imagePath;
                        if (!file_exists($imageFullPath)) {
                            $imagePath = 'hotel-placeholder.jpg';
                        }
                    ?>
                    <div class="col-md-6 col-lg-4">
    <div class="hotel-card h-100">
        <div class="position-relative">
            <img src="/BookMyHotel-PHP/public/images/<?= $imagePath ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($hotel['name']) ?>"
                 loading="lazy"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="card-img-placeholder" style="display: none; height: 200px; background: linear-gradient(135deg, #1A3A5C, #2A5A8C); align-items: center; justify-content: center; flex-direction: column; color: white;">
                <i class="fas fa-hotel fa-3x mb-2" style="opacity: 0.5;"></i>
                <span style="font-weight: 600;"><?= htmlspecialchars($hotel['name']) ?></span>
            </div>

            <!-- Rating Badge - TOP LEFT -->
            <?php if(!empty($hotel['avg_rating']) && $hotel['avg_rating'] > 0): ?>
            <div class="position-absolute top-0 start-0 m-2" style="z-index: 5;">
                <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                    <i class="fas fa-star me-1"></i> <?= number_format($hotel['avg_rating'], 1) ?>
                </span>
            </div>
            <?php endif; ?>
            
            <!-- Promotion Badge - TOP RIGHT (moved down slightly) -->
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
                <i class="fas fa-map-marker-alt me-1"></i>
                <?= htmlspecialchars($hotel['city']) ?>, <?= htmlspecialchars($hotel['country']) ?>
            </p>
            <p class="card-text small text-muted">
                <?= htmlspecialchars(substr($hotel['description'] ?? '', 0, 80)) ?>...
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

<script>
// Auto-submit form when checkboxes change
document.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});
</script>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>