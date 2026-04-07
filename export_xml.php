<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    exit("Unauthorized");
}

include "config.php";

$sql = "SELECT id, name, email, department, category, message, rating, created_at FROM feedback ORDER BY created_at DESC";
$result = $conn->query($sql);

header('Content-Type: text/xml; charset=utf-8');
header('Content-Disposition: attachment; filename="feedback_export_' . date('Y-m-d') . '.xml"');

$xml = new SimpleXMLElement('<feedbacks/>');

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $feedback = $xml->addChild('feedback');
        $feedback->addChild('id', htmlspecialchars($row['id']));
        $feedback->addChild('name', htmlspecialchars($row['name']));
        $feedback->addChild('email', htmlspecialchars($row['email']));
        $feedback->addChild('department', htmlspecialchars($row['department'] ?? 'Other'));
        $feedback->addChild('category', htmlspecialchars($row['category'] ?? 'General'));
        $feedback->addChild('message', htmlspecialchars($row['message']));
        $feedback->addChild('rating', htmlspecialchars($row['rating']));
        $feedback->addChild('created_at', htmlspecialchars($row['created_at']));
    }
}

echo $xml->asXML();
?>
