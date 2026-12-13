<?php
$pageTitle = 'Manage Promotions';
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
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_promotions" class="nav-link active">Promotions</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_users" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=admin_messages" class="nav-link">Messages</a></li>
                    <li class="nav-item"><a href="/BookMyHotel-PHP/index.php?page=logout" class="nav-link text-danger">Logout</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Promotions</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#promotionModal">Add Promotion</button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Hotel</th>
                            <th>Name</th>
                            <th>Discount</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($promotions)): ?>
                            <tr><td colspan="8" class="text-center">No promotions found.</td></tr>
                        <?php else: ?>
                            <?php foreach($promotions as $promotion): ?>
                            <tr>
                                <td><?= $promotion['id'] ?></td>
                                <td><?= htmlspecialchars($promotion['hotel_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($promotion['name']) ?></td>
                                <td><?= $promotion['discount_type'] == 'percentage' ? $promotion['discount_value'].'%' : '$'.$promotion['discount_value'] ?></td>
                                <td><?= date('M d, Y', strtotime($promotion['start_date'])) ?></td>
                                <td><?= date('M d, Y', strtotime($promotion['end_date'])) ?></td>
                                <td><span class="badge bg-<?= $promotion['status'] == 'active' ? 'success' : 'secondary' ?>"><?= $promotion['status'] ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="editPromotion(<?= htmlspecialchars(json_encode($promotion)) ?>)">Edit</button>
                                    <a href="/BookMyHotel-PHP/index.php?page=admin_promotion_delete&id=<?= $promotion['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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

<!-- Modal -->
<div class="modal fade" id="promotionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/BookMyHotel-PHP/index.php?page=admin_promotions">
                <div class="modal-header">
                    <h5 class="modal-title" id="promotionModalTitle">Add Promotion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="promotionEditId">
                    <div class="mb-3">
                        <label>Hotel *</label>
                        <select name="hotel_id" id="promotionHotel" class="form-control" required>
                            <option value="">Select Hotel</option>
                            <?php foreach($hotels as $hotel): ?>
                                <option value="<?= $hotel['id'] ?>"><?= htmlspecialchars($hotel['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Promotion Name *</label>
                        <input type="text" name="name" id="promotionName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" id="promotionDescription" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Discount Type</label>
                            <select name="discount_type" id="promotionDiscountType" class="form-control">
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Discount Value *</label>
                            <input type="number" name="discount_value" id="promotionDiscountValue" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Start Date *</label>
                            <input type="date" name="start_date" id="promotionStart" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>End Date *</label>
                            <input type="date" name="end_date" id="promotionEnd" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="promotionStatus" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Promotion</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editPromotion(promotion) {
    document.getElementById('promotionModalTitle').textContent = 'Edit Promotion';
    document.getElementById('promotionEditId').value = promotion.id;
    document.getElementById('promotionHotel').value = promotion.hotel_id;
    document.getElementById('promotionName').value = promotion.name;
    document.getElementById('promotionDescription').value = promotion.description || '';
    document.getElementById('promotionDiscountType').value = promotion.discount_type;
    document.getElementById('promotionDiscountValue').value = promotion.discount_value;
    document.getElementById('promotionStart').value = promotion.start_date;
    document.getElementById('promotionEnd').value = promotion.end_date;
    document.getElementById('promotionStatus').value = promotion.status || 'active';
    new bootstrap.Modal(document.getElementById('promotionModal')).show();
}

document.getElementById('promotionModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('promotionModalTitle').textContent = 'Add Promotion';
    document.getElementById('promotionEditId').value = '';
    document.getElementById('promotionHotel').value = '';
    document.getElementById('promotionName').value = '';
    document.getElementById('promotionDescription').value = '';
    document.getElementById('promotionDiscountType').value = 'percentage';
    document.getElementById('promotionDiscountValue').value = '';
    document.getElementById('promotionStart').value = '';
    document.getElementById('promotionEnd').value = '';
    document.getElementById('promotionStatus').value = 'active';
});
</script>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/header.php';
echo $content;
require_once __DIR__ . '/../layouts/footer.php';
?>