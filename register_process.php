<?php
session_start();
header('Content-Type: application/json');

// Include database configuration
require_once 'config/database.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Check if request is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and sanitize input data
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    $errors = [];

    // Validate full name
    if (empty($full_name)) {
        $errors[] = 'Full name is required';
    } elseif (strlen($full_name) < 2 || strlen($full_name) > 100) {
        $errors[] = 'Full name must be between 2 and 100 characters';
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $full_name)) {
        $errors[] = 'Full name can only contain letters and spaces';
    }

    // Validate username
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = 'Username must be between 3 and 50 characters';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username can only contain letters, numbers, and underscores';
    }

    // Validate email
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address';
    }

    // Validate phone (optional)
    if (!empty($phone) && !preg_match('/^[0-9+\-\s()]+$/', $phone)) {
        $errors[] = 'Please enter a valid phone number';
    }

    // Validate password
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    }

    // If there are validation errors, return them
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => implode('. ', $errors)
        ]);
        exit;
    }

    // Get database connection
    $pdo = getDBConnection();

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Username already exists. Please choose a different username.'
        ]);
        exit;
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Email address already registered. Please use a different email or login.'
        ]);
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user into database
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, email, full_name, phone, role, status, created_at) 
        VALUES (?, ?, ?, ?, ?, 'admin', 'active', NOW())
    ");
    
    $result = $stmt->execute([
        $username,
        $hashed_password,
        $email,
        $full_name,
        $phone
    ]);

    if ($result) {
        $user_id = $pdo->lastInsertId();
        
        // Log the registration activity
        try {
            logActivity($user_id, 'USER_REGISTERED', "New user registered: $username");
        } catch (Exception $e) {
            // Log activity failed, but don't fail the registration
            error_log("Failed to log registration activity: " . $e->getMessage());
        }

        // Send success response
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful! You can now login with your credentials.',
            'user_id' => $user_id
        ]);

        // Optional: Send welcome email (implement if needed)
        // sendWelcomeEmail($email, $full_name);

    } else {
        throw new Exception('Failed to create user account');
    }

} catch (PDOException $e) {
    error_log("Database error in registration: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred. Please try again later.'
    ]);
} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Optional function to send welcome email
 * Implement this if you want to send welcome emails to new users
 */
function sendWelcomeEmail($email, $full_name) {
    // Email configuration
    $to = $email;
    $subject = "Welcome to Leader Appointment System";
    $message = "
    <html>
    <head>
        <title>Welcome to Leader Appointment System</title>
    </head>
    <body>
        <h2>Welcome, $full_name!</h2>
        <p>Thank you for registering with our Leader Appointment System.</p>
        <p>You can now login and start booking appointments with our leaders.</p>
        <p>If you have any questions, please don't hesitate to contact us.</p>
        <br>
        <p>Best regards,<br>Leader Appointment System Team</p>
    </body>
    </html>
    ";

    // Headers for HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@appointmentpro.com" . "\r\n";

    // Send email (uncomment to enable)
    // mail($to, $subject, $message, $headers);
}
?>
