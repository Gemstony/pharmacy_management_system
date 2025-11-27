<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id'] ?? 0);
$name = trim($data['name'] ?? '');
$batch = trim($data['batch'] ?? '');
$quantity = intval($data['quantity'] ?? 0);
$expiry = trim($data['expiry'] ?? '');
$price = floatval($data['price'] ?? 0);
$supplier = trim($data['supplier'] ?? '');

if ($id <= 0 || empty($name) || empty($batch) || $quantity <= 0 || empty($expiry) || $price <= 0 || empty($supplier)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

$stmt = $conn->prepare("UPDATE medicines SET name=?, batch=?, quantity=?, expiry=?, price=?, supplier=? WHERE id=?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare update.']);
    exit();
}
// name(s), batch(s), quantity(i), expiry(s), price(d), supplier(s), id(i)
if (!$stmt->bind_param("ssisdsi", $name, $batch, $quantity, $expiry, $price, $supplier, $id)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Medicine updated successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}
?>
