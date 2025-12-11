<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
    // Create single database
    $pdo = new PDO("mysql:host=$servername", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Creating database...<br>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS country");
    $pdo->exec("USE country");
    
    // Create single table for everything
    echo "Setting up province table...<br>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS province (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE,
        password VARCHAR(255),
        email VARCHAR(100),
        client_name VARCHAR(100),
        phone VARCHAR(20),
        leader_name VARCHAR(100),
        position VARCHAR(100),
        appointment_date DATE,
        appointment_time TIME,
        purpose TEXT,
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        type ENUM('admin', 'appointment') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Create admin user
    echo "Creating admin user...<br>";
    $hash = password_hash('enock@123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO province (username, password, email, type) 
               VALUES ('enock', '$hash', 'enock@example.com', 'admin')");
    
    echo "<br>✅ <strong>Setup complete!</strong><br><br>";
    echo "📊 <strong>Database Structure:</strong><br>";
    echo "• Database: <code>country</code><br>";
    echo "• Table: <code>province</code><br>";
    echo "• Admin records: type = 'admin'<br>";
    echo "• Appointment records: type = 'appointment'<br><br>";
    echo "🔑 <strong>Admin Login:</strong><br>";
    echo "• Username: <code>enock</code><br>";
    echo "• Password: <code>enock@123</code><br>";
    
} catch(PDOException $e) {
    echo "❌ <strong>Error:</strong> " . $e->getMessage();
}
?>



