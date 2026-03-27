<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$block_no = trim($_POST['block_no'] ?? '');
$lot_no = trim($_POST['lot_no'] ?? '');
$area_sq_m = trim($_POST['area_sq_m'] ?? '');
$status = trim($_POST['status'] ?? 'Available');
$buyer_name = trim($_POST['buyer_name'] ?? '');
$price = trim($_POST['price'] ?? '');
$points = trim($_POST['points'] ?? '');
$notes = trim($_POST['notes'] ?? '');

$allowedStatuses = ['Available', 'Reserved', 'Sold', 'Pending'];

header('Content-Type: application/json');

if ($id <= 0 || $block_no === '' || $lot_no === '' || $points === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Required fields are missing.'
    ]);
    exit;
}

if (!in_array($status, $allowedStatuses, true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid status.'
    ]);
    exit;
}

$area_sq_m = $area_sq_m === '' ? null : (float)$area_sq_m;
$price = $price === '' ? null : (float)$price;
$buyer_name = $buyer_name === '' ? null : $buyer_name;
$notes = $notes === '' ? null : $notes;

$stmt = $conn->prepare("
    UPDATE lots
    SET block_no = ?, lot_no = ?, area_sq_m = ?, status = ?, buyer_name = ?, price = ?, points = ?, notes = ?
    WHERE id = ?
");
$stmt->bind_param(
    "ssdssdssi",
    $block_no,
    $lot_no,
    $area_sq_m,
    $status,
    $buyer_name,
    $price,
    $points,
    $notes,
    $id
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Lot updated successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database update failed.'
    ]);
}
