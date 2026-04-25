<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
}

$user = $_SESSION['user'];
$role = $user['role'];
$system_location = 'Rockdale, 507/3 Keats Avenue';
$system_location_map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($system_location);

// Redirect based on role
if($role === 'teacher'){
    header("Location: ../teacher/dashboard.php");
    exit;
} elseif($role === 'student'){
    header("Location: ../student/dashboard.php");
    exit;
}

// Get statistics
$students_count = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>📚 Admin Dashboard</h1>
                <div>
                    <span style="color: #667eea; margin-right: 20px;">👤 <?php echo $_SESSION['user']['name']; ?> (<?php echo $_SESSION['user']['role']; ?>)</span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="margin: 0;">Logout</a>
                </div>
            </div>
        </header>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3><?php echo $students_count; ?></h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $users_count; ?></h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="card">
            <h2>📋 Menu</h2>
            <div class="action-buttons">
                <a href="add_student.php" class="btn">➕ Add Student</a>
                <a href="view_students.php" class="btn">👥 View Students</a>
                <a href="../student/profile.php" class="btn">📄 My Profile</a>
            </div>
        </div>

        <div class="card">
            <h2>Welcome!</h2>
            <p style="font-size: 16px; color: #666; line-height: 1.6;">
                Welcome to <strong>Student Management System</strong>. You are logged in as <strong><?php echo $_SESSION['user']['name']; ?></strong> with <strong><?php echo $_SESSION['user']['role']; ?></strong> role.
            </p>
            <p style="margin-top: 10px; color: #666;">
                <strong>System Location:</strong>
                <a href="<?php echo $system_location_map_url; ?>" target="_blank" rel="noopener noreferrer" style="color: #667eea; text-decoration: none; font-weight: 600;">
                    <?php echo htmlspecialchars($system_location); ?>
                </a>
            </p>
            <p style="margin-top: 15px; color: #999;">
                Use the menu above to navigate through the system and manage student records.
            </p>
        </div>
    </div>
</body>
</html>