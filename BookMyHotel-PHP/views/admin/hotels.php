<?php
$pageTitle = 'Manage Hotels';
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
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_hotels" class="nav-link active">Hotels</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_rooms" class="nav-link">Rooms</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reservations" class="nav-link">Reservations</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_reviews" class="nav-link">Reviews</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_promotions" class="nav-link">Promotions</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_users" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="nav-link">Messages</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=logout" class="nav-link text-danger">Logout</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Hotels</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#hotelModal">Add Hotel</button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>City</th>
                            <th>Country</th>
                            <th>Stars</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($hotels as $hotel): ?>
                        <tr>
                            <td><?= $hotel['id'] ?></td>
                            <td>
                                <?php if(!empty($hotel['image'])): ?>
                                    <img src="/BookMyHotel-PHP/public/images/<?= $hotel['image'] ?>" alt="<?= htmlspecialchars($hotel['name']) ?>" style="width: 50px; height: 40px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <span class="text-muted">No image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($hotel['name']) ?></td>
                            <td><?= htmlspecialchars($hotel['city']) ?></td>
                            <td><?= htmlspecialchars($hotel['country']) ?></td>
                            <td><?= $hotel['star_rating'] ?>★</td>
                            <td><span class="badge bg-<?= $hotel['status'] == 'active' ? 'success' : 'secondary' ?>"><?= $hotel['status'] ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="editHotel(<?= htmlspecialchars(json_encode($hotel)) ?>)">Edit</button>
                                <a href="/BookMyHotel-PHP/index.php?page=admin_hotels&delete=<?= $hotel['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="hotelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Hotel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="editId">
                    <input type="hidden" name="remove_image" id="removeImage" value="0">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Name *</label>
                            <input type="text" name="name" id="hotelName" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Star Rating</label>
                            <select name="star_rating" id="hotelRating" class="form-control">
                                <option value="5">★★★★★</option>
                                <option value="4">★★★★</option>
                                <option value="3">★★★</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>City *</label>
                            <input type="text" name="city" id="hotelCity" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Country *</label>
                            <input type="text" name="country" id="hotelCountry" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Address</label>
                            <input type="text" name="address" id="hotelAddress" class="form-control">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" id="hotelDescription" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone_number" id="hotelPhone" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="hotelEmail" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Check-in Time</label>
                            <input type="text" name="check_in_time" id="hotelCheckIn" class="form-control" value="3:00 PM">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Check-out Time</label>
                            <input type="text" name="check_out_time" id="hotelCheckOut" class="form-control" value="12:00 PM">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Facilities (comma separated)</label>
                            <input type="text" name="facilities" id="hotelFacilities" class="form-control" placeholder="Free WiFi, Pool, Spa, Restaurant">
                        </div>
                        
                        <!-- IMAGE UPLOAD FIELD -->
                        <div class="col-12 mb-3">
                            <label>Hotel Image</label>
                            <input type="file" name="image" id="hotelImage" class="form-control" accept="image/*">
                            <small class="text-muted">Upload a hotel image (JPG, PNG, WEBP - Max 5MB)</small>
                        </div>
                        
                        <!-- Image Preview -->
                        <div class="col-12 mb-3" id="imagePreviewContainer" style="display: none;">
                            <label>Current Image</label>
                            <div>
                                <img id="imagePreview" src="" alt="Hotel Image" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid #ddd;">
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">Remove Image</button>
                            </div>
                        </div>
                        <!-- END IMAGE UPLOAD -->
                        
                        <div class="col-md-6 mb-3">
                            <label>Cancellation Policy</label>
                            <textarea name="cancellation_policy" id="hotelCancellation" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Refund Policy</label>
                            <textarea name="refund_policy" id="hotelRefund" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" id="hotelStatus" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Hotel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editHotel(hotel) {
    document.getElementById('modalTitle').textContent = 'Edit Hotel';
    document.getElementById('editId').value = hotel.id;
    document.getElementById('hotelName').value = hotel.name;
    document.getElementById('hotelRating').value = hotel.star_rating;
    document.getElementById('hotelCity').value = hotel.city;
    document.getElementById('hotelCountry').value = hotel.country;
    document.getElementById('hotelAddress').value = hotel.address || '';
    document.getElementById('hotelDescription').value = hotel.description || '';
    document.getElementById('hotelPhone').value = hotel.phone_number || '';
    document.getElementById('hotelEmail').value = hotel.email || '';
    document.getElementById('hotelCheckIn').value = hotel.check_in_time || '3:00 PM';
    document.getElementById('hotelCheckOut').value = hotel.check_out_time || '12:00 PM';
    document.getElementById('hotelFacilities').value = hotel.facilities ? JSON.parse(hotel.facilities).join(', ') : '';
    document.getElementById('hotelStatus').value = hotel.status || 'active';
    document.getElementById('hotelCancellation').value = hotel.cancellation_policy || '';
    document.getElementById('hotelRefund').value = hotel.refund_policy || '';
    document.getElementById('removeImage').value = '0';
    
    // Show image preview if image exists
    if (hotel.image) {
        document.getElementById('imagePreview').src = '/BookMyHotel-PHP/public/images/' + hotel.image;
        document.getElementById('imagePreviewContainer').style.display = 'block';
    } else {
        document.getElementById('imagePreviewContainer').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('hotelModal')).show();
}

function removeImage() {
    document.getElementById('imagePreviewContainer').style.display = 'none';
    document.getElementById('removeImage').value = '1';
    document.getElementById('hotelImage').value = '';
}

document.getElementById('hotelModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('modalTitle').textContent = 'Add Hotel';
    document.getElementById('editId').value = '';
    document.getElementById('hotelName').value = '';
    document.getElementById('hotelRating').value = '5';
    document.getElementById('hotelCity').value = '';
    document.getElementById('hotelCountry').value = '';
    document.getElementById('hotelAddress').value = '';
    document.getElementById('hotelDescription').value = '';
    document.getElementById('hotelPhone').value = '';
    document.getElementById('hotelEmail').value = '';
    document.getElementById('hotelCheckIn').value = '3:00 PM';
    document.getElementById('hotelCheckOut').value = '12:00 PM';
    document.getElementById('hotelFacilities').value = '';
    document.getElementById('hotelStatus').value = 'active';
    document.getElementById('hotelImage').value = '';
    document.getElementById('hotelCancellation').value = '';
    document.getElementById('hotelRefund').value = '';
    document.getElementById('removeImage').value = '0';
    document.getElementById('imagePreviewContainer').style.display = 'none';
});
</script>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>