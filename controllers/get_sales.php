<?php
include 'db.php';
//header('Content-Type: application/json');

$result = $conn->query("
SELECT 
    s.id,
    s.medicine_id,
    s.quantity,
    s.total_amount,
    s.time_sold,
    m.name,
    m.batch,
    m.expiry,
    m.price
FROM sales s
LEFT JOIN medicines m ON s.medicine_id = m.id
ORDER BY id DESC");
if ($result === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to fetch sales.']);
    exit();
}
$sales = [];

while ($row = $result->fetch_assoc()) {
    $sales[] = $row;
}

echo json_encode(['success' => true, 'data' => $sales]);
?>
