<?php
require_once 'db.php';

$sql = "SELECT * FROM lots ORDER BY CAST(block_no AS UNSIGNED), CAST(lot_no AS UNSIGNED)";
$result = $conn->query($sql);

$lots = [];
$statusCounts = [
    'Available' => 0,
    'Sold' => 0,
    'Reserved' => 0,
    'Pending' => 0
];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lots[] = $row;
        if (isset($statusCounts[$row['status']])) {
            $statusCounts[$row['status']]++;
        }
    }
}

$totalLots = count($lots);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clickable Scheme Map</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <div class="topbar">
        <div>
            <h1>Scheme Map Monitoring</h1>
            <p class="subtitle">Clickable subdivision lots with PHP + MySQL + SVG overlay</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <span>Total Lots</span>
                <strong><?php echo $totalLots; ?></strong>
            </div>
            <div class="stat-card available">
                <span>Available</span>
                <strong><?php echo $statusCounts['Available']; ?></strong>
            </div>
            <div class="stat-card reserved">
                <span>Reserved</span>
                <strong><?php echo $statusCounts['Reserved']; ?></strong>
            </div>
            <div class="stat-card sold">
                <span>Sold</span>
                <strong><?php echo $statusCounts['Sold']; ?></strong>
            </div>
            <div class="stat-card pending">
                <span>Pending</span>
                <strong><?php echo $statusCounts['Pending']; ?></strong>
            </div>
        </div>
    </div>

    <div class="legend">
        <span><i class="legend-box lg-available"></i> Available</span>
        <span><i class="legend-box lg-reserved"></i> Reserved</span>
        <span><i class="legend-box lg-sold"></i> Sold</span>
        <span><i class="legend-box lg-pending"></i> Pending</span>
    </div>

    <div class="map-panel">
        <div class="map-toolbar">
            <input type="text" id="searchLot" placeholder="Search Block or Lot...">
            <select id="filterStatus">
                <option value="">All Status</option>
                <option value="Available">Available</option>
                <option value="Reserved">Reserved</option>
                <option value="Sold">Sold</option>
                <option value="Pending">Pending</option>
            </select>
            <button type="button" onclick="resetFilters()">Reset</button>
        </div>

        <div class="map-wrapper">
            <svg id="schemeMap" viewBox="0 0 1464 1052" preserveAspectRatio="xMidYMid meet">
                <image href="map.png" x="0" y="0" width="1464" height="1052"></image>

                <?php foreach ($lots as $lot): ?>
                    <?php
                        $statusClass = strtolower($lot['status']);
                        $dataBlock = htmlspecialchars($lot['block_no']);
                        $dataLot = htmlspecialchars($lot['lot_no']);
                        $dataStatus = htmlspecialchars($lot['status']);
                        $dataId = (int)$lot['id'];
                        $points = htmlspecialchars($lot['points']);
                    ?>
                    <polygon
                        class="lot <?php echo $statusClass; ?>"
                        points="<?php echo $points; ?>"
                        data-id="<?php echo $dataId; ?>"
                        data-block="<?php echo $dataBlock; ?>"
                        data-lot="<?php echo $dataLot; ?>"
                        data-status="<?php echo $dataStatus; ?>"
                        onclick="openLotDetails(<?php echo $dataId; ?>)"
                    >
                        <title>Block <?php echo $dataBlock; ?> - Lot <?php echo $dataLot; ?> (<?php echo $dataStatus; ?>)</title>
                    </polygon>
                <?php endforeach; ?>
            </svg>
        </div>
    </div>

    <div class="table-panel">
        <h2>Lot List</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Block</th>
                        <th>Lot</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Buyer</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lots)): ?>
                        <?php foreach ($lots as $lot): ?>
                            <tr>
                                <td><?php echo (int)$lot['id']; ?></td>
                                <td><?php echo htmlspecialchars($lot['block_no']); ?></td>
                                <td><?php echo htmlspecialchars($lot['lot_no']); ?></td>
                                <td><?php echo htmlspecialchars($lot['area_sq_m']); ?> sq.m</td>
                                <td>
                                    <span class="badge <?php echo strtolower($lot['status']); ?>">
                                        <?php echo htmlspecialchars($lot['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($lot['buyer_name'] ?: '-'); ?></td>
                                <td><?php echo $lot['price'] ? number_format((float)$lot['price'], 2) : '-'; ?></td>
                                <td>
                                    <button type="button" class="btn-small" onclick="openLotDetails(<?php echo (int)$lot['id']; ?>)">View</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">No lots found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="lotModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Lot Details</h2>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>

        <div id="modalBody">
            <p>Loading...</p>
        </div>
    </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>
