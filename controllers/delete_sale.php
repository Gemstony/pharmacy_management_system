<?php
include 'db.php';
header('Content-Type: application/json');

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid sale id.']);
    exit();
}

$stmt = $conn->prepare('DELETE FROM sales WHERE id = ?');
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Failed to prepare statement.']);
    exit();
}
$stmt->bind_param('i', $id);
$ok = $stmt->execute();

if (!$ok) {
    echo json_encode(['success' => false, 'message' => 'Failed to delete sale.']);
    exit();
}

echo json_encode(['success' => true]);
?>
