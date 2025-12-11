<?php
session_start();
require_once 'config/database.php';
header('Content-Type: application/json');

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Verify session token in database
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_sessions WHERE user_id = ? AND session_token = ? AND expires_at > NOW() AND is_active = 1");
        $stmt->execute([$_SESSION['admin_id'], $_SESSION['session_token']]);
        $valid_session = $stmt->fetchColumn();
        
        if ($valid_session > 0) {
            echo json_encode([
                'authenticated' => true,
                'username' => $_SESSION['admin_username'],
                'role' => $_SESSION['admin_role'],
                'full_name' => $_SESSION['admin_full_name']
            ]);
        } else {
            // Invalid session, destroy it
            session_destroy();
            echo json_encode(['authenticated' => false]);
        }
    } catch(Exception $e) {
        echo json_encode(['authenticated' => false]);
    }
} else {
    echo json_encode(['authenticated' => false]);
}
?>