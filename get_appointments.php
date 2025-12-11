<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    exit(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    
    $sql = "SELECT * FROM appointments WHERE 1=1";
    $params = [];
    
    if (!empty($_GET['status'])) {
        $sql .= " AND status = ?";
        $params[] = $_GET['status'];
    }
    
    if (!empty($_GET['leader'])) {
        $sql .= " AND leader_name = ?";
        $params[] = $_GET['leader'];
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['appointments' => $appointments]);
    
} catch(PDOException $e) {
    error_log("Database error in get_appointments.php: " . $e->getMessage());
    echo json_encode(['error' => 'Database error']);
}
?>





