<?php
$pageTitle = 'Manage Rooms';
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
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_rooms" class="nav-link active">Rooms</a></li>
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
                <h2>Manage Rooms</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roomModal">Add Room</button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Hotel</th>
                            <th>Room Type</th>
                            <th>Capacity</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($rooms)): ?>
                            <tr><td colspan="7" class="text-center">No rooms found.</td></tr>
                        <?php else: ?>
                            <?php foreach($rooms as $room): ?>
                            <tr>
                                <td><?= $room['id'] ?></td>
                                <td><?= htmlspecialchars($room['hotel_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($room['room_type']) ?></td>
                                <td><?= $room['capacity'] ?></td>
                                <td>$<?= number_format($room['price_per_night'], 2) ?></td>
                                <td><span class="badge bg-<?= $room['status'] == 'available' ? 'success' : 'secondary' ?>"><?= $room['status'] ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="editRoom(<?= htmlspecialchars(json_encode($room)) ?>)">Edit</button>
                                    <a href="/BookMyHotel-PHP/index.php?page=admin_room_delete&id=<?= $room['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Room Modal -->
<div class="modal fade" id="roomModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="/BookMyHotel-PHP/index.php?page=admin_rooms">
                <div class="modal-header">
                    <h5 class="modal-title" id="roomModalTitle">Add Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="roomEditId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Hotel *</label>
                            <select name="hotel_id" id="roomHotel" class="form-control" required>
                                <option value="">Select Hotel</option>
                                <?php foreach($hotels as $hotel): ?>
                                    <option value="<?= $hotel['id'] ?>"><?= htmlspecialchars($hotel['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Room Type *</label>
                            <input type="text" name="room_type" id="roomType" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Capacity</label>
                            <input type="number" name="capacity" id="roomCapacity" class="form-control" value="2">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Price per Night *</label>
                            <input type="number" name="price_per_night" id="roomPrice" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Bed Count</label>
                            <input type="number" name="bed_count" id="roomBedCount" class="form-control" value="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Bed Type</label>
                            <input type="text" name="bed_type" id="roomBedType" class="form-control" placeholder="King, Queen, Twin">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Quantity</label>
                            <input type="number" name="quantity" id="roomQuantity" class="form-control" value="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Size (sq ft)</label>
                            <input type="text" name="size_sqft" id="roomSize" class="form-control" placeholder="350 sq ft">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" id="roomDescription" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Amenities (comma separated)</label>
                            <input type="text" name="amenities" id="roomAmenities" class="form-control" placeholder="WiFi, TV, AC">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" id="roomStatus" class="form-control">
                                <option value="available">Available</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="booked">Booked</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editRoom(room) {
    document.getElementById('roomModalTitle').textContent = 'Edit Room';
    document.getElementById('roomEditId').value = room.id;
    document.getElementById('roomHotel').value = room.hotel_id;
    document.getElementById('roomType').value = room.room_type;
    document.getElementById('roomCapacity').value = room.capacity;
    document.getElementById('roomPrice').value = room.price_per_night;
    document.getElementById('roomBedCount').value = room.bed_count;
    document.getElementById('roomBedType').value = room.bed_type || '';
    document.getElementById('roomQuantity').value = room.quantity;
    document.getElementById('roomSize').value = room.size_sqft || '';
    document.getElementById('roomDescription').value = room.description || '';
    document.getElementById('roomAmenities').value = room.amenities ? JSON.parse(room.amenities).join(', ') : '';
    document.getElementById('roomStatus').value = room.status || 'available';
    new bootstrap.Modal(document.getElementById('roomModal')).show();
}

document.getElementById('roomModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('roomModalTitle').textContent = 'Add Room';
    document.getElementById('roomEditId').value = '';
    document.getElementById('roomHotel').value = '';
    document.getElementById('roomType').value = '';
    document.getElementById('roomCapacity').value = '2';
    document.getElementById('roomPrice').value = '';
    document.getElementById('roomBedCount').value = '1';
    document.getElementById('roomBedType').value = '';
    document.getElementById('roomQuantity').value = '1';
    document.getElementById('roomSize').value = '';
    document.getElementById('roomDescription').value = '';
    document.getElementById('roomAmenities').value = '';
    document.getElementById('roomStatus').value = 'available';
});
</script>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>