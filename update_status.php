<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    exit(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

header('Content-Type: application/json');
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDBConnection();
        
        $id = $_POST['id'];
        $status = $_POST['status'];
        
        if (!in_array($status, ['approved', 'rejected', 'cancelled'])) {
            exit(json_encode(['success' => false, 'message' => 'Invalid status']));
        }
        
        $stmt = $pdo->prepare("UPDATE appointments SET status = ?, approved_by = ?, approved_at = NOW() WHERE id = ?");
        $result = $stmt->execute([$status, $_SESSION['admin_id'], $id]);
        
        if ($result) {
            // Log activity
            logActivity($_SESSION['admin_id'], 'APPOINTMENT_' . strtoupper($status), "Appointment ID $id was $status");
            
            echo json_encode(['success' => true, 'message' => "Appointment $status successfully"]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update appointment']);
        }
        
    } catch(PDOException $e) {
        error_log("Database error in update_status.php: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>