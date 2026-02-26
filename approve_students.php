<?php
session_start();
require_once __DIR__ . '/config/config.php';

if (empty($_SESSION['faculty_logged_in'])) {
    header("Location: faculty_login.php");
    exit;
}

$student_id = $_GET['student_id'] ?? null;

if ($student_id) {
    // Insert or update approval
    $stmt = $conn->prepare("
        INSERT INTO approvals (student_id, status, faculty_id, created_at) 
        VALUES (?, 'approved', 1, NOW())
        ON DUPLICATE KEY UPDATE status='approved'
    ");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to faculty dashboard
header("Location: faculty_dashboard.php");
exit;
