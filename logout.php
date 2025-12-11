<?php
session_start();

require_once 'config/database.php';

try {
    if (isset($_SESSION['session_token'])) {
        $pdo = getDBConnection();
        // Deactivate session in database
        $stmt = $pdo->prepare("UPDATE user_sessions SET is_active = 0 WHERE session_token = ?");
        $stmt->execute([$_SESSION['session_token']]);

        // Log logout activity
        if (isset($_SESSION['admin_id'])) {
            logActivity($_SESSION['admin_id'], 'LOGOUT', "User logged out");
        }
    }
} catch(Exception $e) {
    error_log("Error during logout: " . $e->getMessage());
}

session_destroy();

// ✅ Add this line:
header('Content-Type: application/json');

echo json_encode(['success' => true]);
?>
