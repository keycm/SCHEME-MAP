<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM lots WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$lot = $result->fetch_assoc();

if (!$lot) {
    echo "<p>Lot not found.</p>";
    exit;
}
?>

<div class="lot-detail-grid">
    <div class="detail-card">
        <label>Block No.</label>
        <div><?php echo htmlspecialchars($lot['block_no']); ?></div>
    </div>

    <div class="detail-card">
        <label>Lot No.</label>
        <div><?php echo htmlspecialchars($lot['lot_no']); ?></div>
    </div>

    <div class="detail-card">
        <label>Area</label>
        <div><?php echo htmlspecialchars($lot['area_sq_m']); ?> sq.m</div>
    </div>

    <div class="detail-card">
        <label>Status</label>
        <div>
            <span class="badge <?php echo strtolower($lot['status']); ?>">
                <?php echo htmlspecialchars($lot['status']); ?>
            </span>
        </div>
    </div>

    <div class="detail-card">
        <label>Buyer Name</label>
        <div><?php echo htmlspecialchars($lot['buyer_name'] ?: '-'); ?></div>
    </div>

    <div class="detail-card">
        <label>Price</label>
        <div><?php echo $lot['price'] ? number_format((float)$lot['price'], 2) : '-'; ?></div>
    </div>
</div>

<div class="edit-form-wrap">
    <h3>Update Lot</h3>
    <form id="lotForm" onsubmit="saveLot(event)">
        <input type="hidden" name="id" value="<?php echo (int)$lot['id']; ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Block No.</label>
                <input type="text" name="block_no" value="<?php echo htmlspecialchars($lot['block_no']); ?>" required>
            </div>

            <div class="form-group">
                <label>Lot No.</label>
                <input type="text" name="lot_no" value="<?php echo htmlspecialchars($lot['lot_no']); ?>" required>
            </div>

            <div class="form-group">
                <label>Area (sq.m)</label>
                <input type="number" step="0.01" name="area_sq_m" value="<?php echo htmlspecialchars($lot['area_sq_m']); ?>">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Available" <?php echo $lot['status'] === 'Available' ? 'selected' : ''; ?>>Available</option>
                    <option value="Reserved" <?php echo $lot['status'] === 'Reserved' ? 'selected' : ''; ?>>Reserved</option>
                    <option value="Sold" <?php echo $lot['status'] === 'Sold' ? 'selected' : ''; ?>>Sold</option>
                    <option value="Pending" <?php echo $lot['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                </select>
            </div>

            <div class="form-group">
                <label>Buyer Name</label>
                <input type="text" name="buyer_name" value="<?php echo htmlspecialchars($lot['buyer_name']); ?>">
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($lot['price']); ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Polygon Points</label>
            <textarea name="points" rows="3" required><?php echo htmlspecialchars($lot['points']); ?></textarea>
            <small>Format: x1,y1 x2,y2 x3,y3 x4,y4</small>
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="3"><?php echo htmlspecialchars($lot['notes']); ?></textarea>
        </div>

        <div class="actions">
            <button type="submit">Save Changes</button>
        </div>
    </form>

    <div id="saveResult"></div>
</div>
