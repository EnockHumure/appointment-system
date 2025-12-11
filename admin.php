<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=appointmentpro_system", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.html');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
$admin_full_name = $_SESSION['admin_full_name'] ?? 'Admin User';
$admin_role = $_SESSION['admin_role'] ?? 'admin';

// Fetch dynamic stats
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$pendingAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
$todayApproved = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'approved' AND appointment_date = CURDATE()")->fetchColumn();

// Fetch leaders
$leaders = $pdo->query("SELECT DISTINCT name FROM leaders")->fetchAll(PDO::FETCH_COLUMN);

// Fetch appointments
$appointments = $pdo->query("SELECT * FROM appointments ORDER BY appointment_date DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch users
$users = $pdo->query("SELECT username, email, created_at FROM users")->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['appointment_id']]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle new admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'admin')");
    $stmt->execute([$username, $password, $email, $username]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; }
        .admin-nav { background: #343a40; color: white; padding: 1rem; display: flex; justify-content: space-between; }
        .dashboard-container { padding: 2rem; }
        .stats-grid, .table-container { display: flex; gap: 1rem; flex-wrap: wrap; }
        .stat-card { flex: 1; background: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center; }
        .appointments-section, .users-section { margin-top: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 10px; border: 1px solid #ddd; }
        .user-form input { margin: 0.3rem 0; display: block; width: 100%; padding: 0.5rem; }
        .logout-btn { background: red; color: white; border: none; padding: 0.5rem 1rem; cursor: pointer; }
        .btn { padding: 5px 10px; margin: 0 2px; border: none; cursor: pointer; border-radius: 4px; }
        .approve { background: #28a745; color: white; }
        .reject { background: #dc3545; color: white; }
        .pending { background: #ffc107; color: black; }
    </style>
</head>
<body>
    <nav class="admin-nav">
        <h2>Admin Dashboard</h2>
        <div>
            <span>Welcome, <?php echo htmlspecialchars($admin_full_name); ?></span>
            <button onclick="window.location.href='logout.php'" class="logout-btn">Logout</button>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="stats-section">
            <h2>Overview</h2>
            <div class="stats-grid">
                <div class="stat-card"><h3>Total</h3><p><?php echo $totalAppointments; ?></p></div>
                <div class="stat-card"><h3>Pending</h3><p><?php echo $pendingAppointments; ?></p></div>
                <div class="stat-card"><h3>Today</h3><p><?php echo $todayApproved; ?></p></div>
            </div>
        </div>

        <div class="appointments-section">
            <h2>Appointments</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Leader</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($appointments as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['client_name']); ?></td>
                            <td><?php echo htmlspecialchars($app['leader_name']); ?></td>
                            <td><?php echo $app['appointment_date'] . " " . $app['appointment_time']; ?></td>
                            <td><?php echo ucfirst($app['status']); ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="appointment_id" value="<?php echo $app['id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    <button name="status" value="approved" class="btn approve">Approve</button>
                                    <button name="status" value="rejected" class="btn reject">Reject</button>
                                    <button name="status" value="pending" class="btn pending">Pending</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="users-section">
            <h2>User Management</h2>
            <form method="POST" class="user-form">
                <input type="hidden" name="add_admin" value="1">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="email" name="email" placeholder="Email" required>
                <button type="submit">Add Admin</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>Username</th><th>Email</th><th>Created</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['username']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo $u['created_at']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
