<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    exit(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    
    // Total appointments
    $total = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    
    // Pending appointments
    $pending = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
    
    // Today approved
    $today_approved = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'approved' AND DATE(updated_at) = CURDATE()")->fetchColumn();
    
    // This week's appointments
    $this_week = $pdo->query("SELECT COUNT(*) FROM appointments WHERE WEEK(created_at) = WEEK(NOW()) AND YEAR(created_at) = YEAR(NOW())")->fetchColumn();
    
    echo json_encode([
        'total' => $total,
        'pending' => $pending,
        'today_approved' => $today_approved,
        'this_week' => $this_week
    ]);
    
} catch(PDOException $e) {
    error_log("Database error in get_stats.php: " . $e->getMessage());
    echo json_encode(['error' => 'Database error']);
}
?>




