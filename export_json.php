<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    exit("Unauthorized");
}

include "config.php";

$sql = "SELECT id, name, email, department, category, message, rating, created_at FROM feedback ORDER BY created_at DESC";
$result = $conn->query($sql);

$feedbacks = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $feedbacks[] = $row;
    }
}

header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="feedback_export_' . date('Y-m-d') . '.json"');

echo json_encode($feedbacks, JSON_PRETTY_PRINT);
?>
