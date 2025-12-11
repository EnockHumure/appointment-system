<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Validate and sanitize input
        $client_name = trim($_POST['client_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $leader = trim($_POST['leader']);
        $position = trim($_POST['position']);
        $date = $_POST['date'];
        $time = $_POST['time'];
        $purpose = trim($_POST['purpose']);
        
        // Basic validation
        if (empty($client_name) || empty($email) || empty($phone) || empty($leader) || empty($date) || empty($time) || empty($purpose)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }
        
        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }
        
        // Check if appointment slot is available
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE leader_name = ? AND appointment_date = ? AND appointment_time = ? AND status NOT IN ('cancelled', 'rejected')");
        $stmt->execute([$leader, $date, $time]);
        $existing = $stmt->fetchColumn();
        
        if ($existing > 0) {
            echo json_encode(['success' => false, 'message' => 'This time slot is already booked. Please choose another time.']);
            exit;
        }
        
        // Insert appointment
        $stmt = $pdo->prepare("INSERT INTO appointments (client_name, email, phone, leader_name, position, appointment_date, appointment_time, purpose, status, priority) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'medium')");
        $result = $stmt->execute([$client_name, $email, $phone, $leader, $position, $date, $time, $purpose]);
        
        if ($result) {
            $appointment_id = $pdo->lastInsertId();
            
            // Log activity
            logActivity(null, 'APPOINTMENT_CREATED', "New appointment created by $client_name for $leader on $date at $time");
            
            echo json_encode([
                'success' => true, 
                'message' => 'Appointment booked successfully! You will receive a confirmation email shortly.',
                'appointment_id' => $appointment_id
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to book appointment. Please try again.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    }
    
} catch(PDOException $e) {
    error_log("Database error in process_appointment.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred. Please try again later.']);
} catch(Exception $e) {
    error_log("General error in process_appointment.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
}
?>

