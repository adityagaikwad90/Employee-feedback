<?php
session_start();
include "config.php";

// 🔒 Protect page
if (!isset($_SESSION['user'])) {
    echo "error";
    exit();
}

$employee_id = $_SESSION['user'];

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$department = $_POST['department'] ?? 'Other';
$category = $_POST['category'] ?? 'General';
$message = $_POST['message'] ?? '';
$rating = $_POST['rating'] ?? '';

// Validate
if (empty($name) || empty($message) || empty($rating)) {
    echo "error";
    exit();
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO feedback 
(employee_id, name, email, department, category, message, rating) 
VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssi",
    $employee_id,
    $name,
    $email,
    $department,
    $category,
    $message,
    $rating
);

if ($stmt->execute()) {
    echo "success"; // 🔥 AJAX response
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>