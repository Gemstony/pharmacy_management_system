<?php
include 'db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM medicines ORDER BY id DESC");
if ($result === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to fetch medicines.']);
    exit();
}
$medicines = [];

while ($row = $result->fetch_assoc()) {
    $medicines[] = $row;
}

echo json_encode(['success' => true, 'data' => $medicines]);
?>
