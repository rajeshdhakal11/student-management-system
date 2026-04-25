<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
}

if($_SESSION['user']['role'] !== 'student'){
    header("Location: ../admin/dashboard.php");
}

$user = $_SESSION['user'];
$system_location = 'Rockdale, 507/3 Keats Avenue';
$system_location_map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($system_location);

$marksData = null;
// Ensure user_id column exists for stable student mapping.
$userIdColumn = $conn->query("SHOW COLUMNS FROM students LIKE 'user_id'");
if($userIdColumn && $userIdColumn->num_rows === 0){
    $conn->query("ALTER TABLE students ADD COLUMN user_id INT DEFAULT NULL");
}

$marksStmtByUser = $conn->prepare("SELECT id, user_id, marks_math, marks_english, marks_science FROM students WHERE user_id = ? LIMIT 1");
if($marksStmtByUser){
    $marksStmtByUser->bind_param("i", $user['id']);
    $marksStmtByUser->execute();
    $marksResultByUser = $marksStmtByUser->get_result();
    $marksData = $marksResultByUser ? $marksResultByUser->fetch_assoc() : null;
    $marksStmtByUser->close();
}

if(!$marksData){
    $marksStmtByEmail = $conn->prepare("SELECT id, user_id, marks_math, marks_english, marks_science FROM students WHERE email = ? LIMIT 1");
    if($marksStmtByEmail){
        $marksStmtByEmail->bind_param("s", $user['email']);
        $marksStmtByEmail->execute();
        $marksResultByEmail = $marksStmtByEmail->get_result();
        $marksData = $marksResultByEmail ? $marksResultByEmail->fetch_assoc() : null;
        $marksStmtByEmail->close();

        if($marksData && (empty($marksData['user_id']) || (int)$marksData['user_id'] !== (int)$user['id'])){
            $linkStmt = $conn->prepare("UPDATE students SET user_id = ? WHERE id = ?");
            if($linkStmt){
                $linkStmt->bind_param("ii", $user['id'], $marksData['id']);
                $linkStmt->execute();
                $linkStmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>👨‍🎓 Student Dashboard</h1>
                <div>
                    <span style="color: #667eea; margin-right: 20px;">👤 <?php echo $user['name']; ?> (STUDENT)</span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="margin: 0;">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>📋 Student Menu</h2>
            <div class="action-buttons">
                <a href="profile.php" class="btn">📄 My Profile</a>
                <a href="my_marks.php" class="btn">📊 My Marks</a>
                <a href="my_attendance.php" class="btn">📋 My Attendance</a>
            </div>
        </div>

        <div class="card">
            <h2>Welcome Student!</h2>
            <p style="font-size: 16px; color: #666; line-height: 1.6;">
                Welcome to <strong>Student Management System</strong>. You are logged in as <strong><?php echo $user['name']; ?></strong> with <strong>STUDENT</strong> role.
            </p>
            <p style="margin-top: 10px; color: #666;">
                <strong>System Location:</strong>
                <a href="<?php echo $system_location_map_url; ?>" target="_blank" rel="noopener noreferrer" style="color: #667eea; text-decoration: none; font-weight: 600;">
                    <?php echo htmlspecialchars($system_location); ?>
                </a>
            </p>
            <p style="margin-top: 15px; color: #999;">
                You can view your profile, marks, and attendance information.
            </p>

            <div style="margin-top: 20px;">
                <h3 style="color: #667eea; margin-bottom: 10px;">Latest Subject Marks</h3>
                <?php if($marksData): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Mathematics</th>
                                <th>English</th>
                                <th>Science</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo $marksData['marks_math'] !== null ? (int)$marksData['marks_math'] : '-'; ?></td>
                                <td><?php echo $marksData['marks_english'] !== null ? (int)$marksData['marks_english'] : '-'; ?></td>
                                <td><?php echo $marksData['marks_science'] !== null ? (int)$marksData['marks_science'] : '-'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #999; margin-top: 8px;">No marks found for your account yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
