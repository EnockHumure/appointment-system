<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$servername", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>🚀 Complete AppointmentPro Database Setup</h1>";
    echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px;'>";
    
    // Drop and create database
    $pdo->exec("DROP DATABASE IF EXISTS appointmentpro_system");
    $pdo->exec("CREATE DATABASE appointmentpro_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE appointmentpro_system");
    echo "✅ Database 'appointmentpro_system' created successfully<br><br>";
    
    // 1. Users table for admin authentication
    $pdo->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'super_admin', 'moderator') DEFAULT 'admin',
        status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
        phone VARCHAR(20) NULL,
        profile_image VARCHAR(255) NULL,
        last_login TIMESTAMP NULL,
        login_attempts INT DEFAULT 0,
        locked_until TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✅ Users table created<br>";
    
    // 2. Appointments table for booking system
    $pdo->exec("CREATE TABLE appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        leader_name VARCHAR(50) NOT NULL,
        position VARCHAR(50) NOT NULL,
        appointment_date DATE NOT NULL,
        appointment_time TIME NOT NULL,
        purpose TEXT NOT NULL,
        status ENUM('pending', 'approved', 'rejected', 'cancelled', 'completed', 'rescheduled') DEFAULT 'pending',
        priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
        notes TEXT NULL,
        admin_notes TEXT NULL,
        approved_by INT NULL,
        approved_at TIMESTAMP NULL,
        rejection_reason TEXT NULL,
        meeting_link VARCHAR(255) NULL,
        reminder_sent BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_appointment_date (appointment_date),
        INDEX idx_status (status),
        INDEX idx_leader (leader_name)
    )");
    echo "✅ Appointments table created<br>";
    
    // 3. User sessions for secure login management
    $pdo->exec("CREATE TABLE user_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        session_token VARCHAR(255) UNIQUE NOT NULL,
        ip_address VARCHAR(45),
        user_agent TEXT,
        expires_at TIMESTAMP NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_token (session_token),
        INDEX idx_expires (expires_at)
    )");
    echo "✅ User sessions table created<br>";
    
    // 4. Activity logs for tracking actions
    $pdo->exec("CREATE TABLE activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        action VARCHAR(100) NOT NULL,
        description TEXT,
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_action (action),
        INDEX idx_created (created_at)
    )");
    echo "✅ Activity logs table created<br>";
    
    // 5. System settings table
    $pdo->exec("CREATE TABLE system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        description TEXT,
        updated_by INT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
    )");
    echo "✅ System settings table created<br>";
    
    // 6. Leaders table for dynamic leader management
    $pdo->exec("CREATE TABLE leaders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        position VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        phone VARCHAR(20),
        bio TEXT,
        profile_image VARCHAR(255),
        availability_hours VARCHAR(100),
        status ENUM('active', 'inactive', 'on_leave') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✅ Leaders table created<br>";
    
    // Insert default admin users with secure passwords
    $admin_password = password_hash('admin@2024', PASSWORD_DEFAULT);
    $super_admin_password = password_hash('superadmin@2024', PASSWORD_DEFAULT);
    $moderator_password = password_hash('moderator@2024', PASSWORD_DEFAULT);
    
    $pdo->exec("INSERT INTO users (username, password, email, full_name, role, phone) VALUES 
        ('enock', '$super_admin_password', 'humureenock@gmail.com', 'HUMURE ENOCK', 'super_admin', '+250788695675'),
        ('moderator', '$moderator_password', 'moderator@appointmentpro.com', 'System Moderator', 'moderator', '+250788123457')");
    echo "✅ Default admin users created<br>";
    
    // Insert leaders
    $pdo->exec("INSERT INTO leaders (name, position, email, phone, bio, availability_hours, status) VALUES 
            ('HUMURE ENOCK', 'Chief Executive Officer', 'humureenock@gmail.com', '+250788695675', 'Experienced CEO with 10+ years in business leadership', '9:00 AM - 5:00 PM', 'active'),
            ('MR GAVIN', 'Human Resources Manager', 'gavin@appointmentpro.com', '+250788123458', 'HR expert specializing in talent management and employee relations', '8:00 AM - 4:00 PM', 'active'),
            ('MRS GAJU', 'Operations Manager', 'gaju@appointmentpro.com', '+250788123459', 'Operations specialist focused on process optimization', '9:00 AM - 6:00 PM', 'active')");
    echo "✅ Leaders data inserted<br>";
    
    // Insert sample appointments
    $pdo->exec("INSERT INTO appointments (client_name, email, phone, leader_name, position, appointment_date, appointment_time, purpose, status, priority) VALUES 
            ('John Doe', 'john@example.com', '+250788123456', 'HUMURE ENOCK', 'CEO', CURDATE() + INTERVAL 1 DAY, '10:00:00', 'Business partnership discussion and strategic planning', 'approved', 'high'),
            ('Jane Smith', 'jane@example.com', '+250788123457', 'MR GAVIN', 'HR Manager', CURDATE() + INTERVAL 2 DAY, '14:30:00', 'HR consultation meeting for employee benefits', 'pending', 'medium'),
            ('Mike Johnson', 'mike@example.com', '+250788123458', 'MRS GAJU', 'Operations Manager', CURDATE() + INTERVAL 3 DAY, '09:00:00', 'Operations review and process improvement', 'pending', 'medium'),
            ('Sarah Wilson', 'sarah@example.com', '+250788123460', 'HUMURE ENOCK', 'CEO', CURDATE() + INTERVAL 4 DAY, '11:00:00', 'Investment opportunity presentation', 'approved', 'urgent'),
            ('David Brown', 'david@example.com', '+250788123461', 'MR GAVIN', 'HR Manager', CURDATE() + INTERVAL 5 DAY, '15:00:00', 'Team building consultation', 'rejected', 'low')");
    echo "✅ Sample appointments inserted<br>";
    
    // Insert system settings
    $pdo->exec("INSERT INTO system_settings (setting_key, setting_value, description) VALUES 
               ('site_name', 'AppointmentPro', 'Website name'),
               ('admin_email', 'admin@appointmentpro.com', 'Main admin email'),
               ('max_appointments_per_day', '10', 'Maximum appointments per day per leader'),
               ('appointment_duration', '60', 'Default appointment duration in minutes'),
               ('business_hours_start', '08:00', 'Business hours start time'),
               ('business_hours_end', '18:00', 'Business hours end time'),
               ('auto_approve', 'false', 'Auto approve appointments'),
             ('email_notifications', 'true', 'Send email notifications')");
    echo "✅ System settings configured<br>";
    
    echo "<br><div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h2>🎉 Database Setup Complete!</h2>";
    echo "<h3>🔐 Admin Credentials:</h3>";
    
    echo "<div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>🔹 Regular Admin:</strong><br>";
    echo "Username: <code style='background: #f8f9fa; padding: 3px 8px; border-radius: 3px; color: #e83e8c;'>admin</code><br>";
    echo "Password: <code style='background: #f8f9fa; padding: 3px 8px; border-radius: 3px; color: #e83e8c;'>admin@2024</code><br>";
    echo "</div>";
    
    echo "<div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>🔹 Super Admin:</strong><br>";
    echo "Username: <code style='background: #f8f9fa; padding: 3px 8px; border-radius: 3px; color: #e83e8c;'>enock</code><br>";
    echo "Password: <code style='background: #f8f9fa; padding: 3px 8px; border-radius: 3px; color: #e83e8c;'>superadmin@2024</code><br>";
    echo "</div>";
    
    echo "<div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>🔹 Moderator:</strong><br>";
    echo "Username: <code style='background: #f8f9fa; padding: 3px 8px; border-radius: 3px; color: #e83e8c;'>moderator</code><br>";
    echo "Password: <code style='background: #f8f9fa; padding: 3px 8px; border-radius: 3px; color: #e83e8c;'>moderator@2024</code><br>";
    echo "</div>";
    
    echo "<br><div style='text-align: center;'>";
    echo "<a href='login.html' style='background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 10px; display: inline-block;'>🔐 Go to Admin Login</a>";
    echo "<a href='index.html' style='background: #28a745; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 10px; display: inline-block;'>🏠 Go to Homepage</a>";
    echo "</div>";
    
    echo "</div>";
    echo "</div>";
    
} catch(PDOException $e) {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 20px; border-radius: 8px; color: #721c24;'>";
    echo "❌ <strong>Database Error:</strong> " . $e->getMessage();
    echo "</div>";
}
?>