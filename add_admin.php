<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'super_admin') {
    exit(json_encode(['success' => false, 'message' => 'Unauthorized - Super Admin only']));
}

header('Content-Type: application/json');
require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $email = trim($_POST['email']);
        $full_name = trim($_POST['full_name']);
        $role = $_POST['role'];
        $phone = trim($_POST['phone']);
        
        // Validation
        if (empty($username) || empty($password) || empty($email) || empty($full_name)) {
            echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
            exit;
        }
        
        // Check if username or email exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $exists = $stmt->fetchColumn();
        
        if ($exists > 0) {
            echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
            exit;
        }
        
        // Hash password and insert
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role, phone, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
        $result = $stmt->execute([$username, $hashed_password, $email, $full_name, $role, $phone]);
        
        if ($result) {
            logActivity($_SESSION['admin_id'], 'ADMIN_CREATED', "New admin created: $username ($role)");
            echo json_encode(['success' => true, 'message' => 'Admin created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create admin']);
        }
    }
    
} catch(PDOException $e) {
    error_log("Database error in add_admin.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>

