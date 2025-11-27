<?php
include("db.php");
$data = json_decode(file_get_contents("php://input"), true);

$medicine_id = intval($data['medicine_id']);
$quantity = intval($data['quantity']);

if (!$medicine_id || !$quantity) {
    echo json_encode(["error" => "Missing data"]);
    exit;
}

// Fetch current quantity and price
$stmt = $conn->prepare("SELECT quantity, price FROM medicines WHERE id = ?");
$stmt->bind_param("i", $medicine_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(["error" => "Medicine not found"]);
    exit;
}
$row = $result->fetch_assoc();

$currentQty = intval($row['quantity']);
$price = floatval($row['price']);

if ($currentQty < $quantity) {
    echo json_encode(["error" => "Not enough stock"]);
    exit;
}

$newQty = $currentQty - $quantity;
$total = $price * $quantity;

// Update stock
$update = $conn->prepare("UPDATE medicines SET quantity = ? WHERE id = ?");
$update->bind_param("ii", $newQty, $medicine_id);
$update->execute();

// Record sale
$sale = $conn->prepare("INSERT INTO sales (medicine_id, quantity, total_amount) VALUES (?, ?, ?)");
$sale->bind_param("iid", $medicine_id, $quantity, $total);
$sale->execute();

echo json_encode(["success" => true, "message" => "Sale completed", "remaining" => $newQty]);
$conn->close();
?>
