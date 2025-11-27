<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "pharmacy";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    // Always return JSON so frontend fetch().json() won't crash
    if (!headers_sent()) {
        header('Content-Type: application/json');
        http_response_code(500);
    }
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.'
    ]);
    exit();
}
?>
