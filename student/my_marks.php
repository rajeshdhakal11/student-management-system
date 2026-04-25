<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student'){
    header("Location: ../auth/login.php");
}

$user = $_SESSION['user'];

// Make sure subject marks columns exist for display.
$subjectColumns = ['user_id', 'marks_math', 'marks_english', 'marks_science'];
$schemaError = "";
foreach($subjectColumns as $column){
    $colCheck = $conn->query("SHOW COLUMNS FROM students LIKE '$column'");
    if($colCheck && $colCheck->num_rows === 0){
        $alterSql = $column === 'user_id'
            ? "ALTER TABLE students ADD COLUMN user_id INT DEFAULT NULL"
            : "ALTER TABLE students ADD COLUMN $column INT NULL";

        if(!$conn->query($alterSql)){
            $schemaError = "❌ Failed to prepare subject marks columns.";
            break;
        }
    }
}

$studentData = null;
if(empty($schemaError)){
    // Primary lookup by user_id for reliable account-to-student mapping.
    $stmtByUser = $conn->prepare("SELECT id, name, email, user_id, marks_math, marks_english, marks_science FROM students WHERE user_id = ? LIMIT 1");
    if($stmtByUser){
        $stmtByUser->bind_param("i", $user['id']);
        $stmtByUser->execute();
        $resultByUser = $stmtByUser->get_result();
        $studentData = $resultByUser ? $resultByUser->fetch_assoc() : null;
        $stmtByUser->close();
    }

    // Fallback by email for older records, then auto-link to current user_id.
    if(!$studentData){
        $stmtByEmail = $conn->prepare("SELECT id, name, email, user_id, marks_math, marks_english, marks_science FROM students WHERE email = ? LIMIT 1");
        if($stmtByEmail){
            $stmtByEmail->bind_param("s", $user['email']);
            $stmtByEmail->execute();
            $resultByEmail = $stmtByEmail->get_result();
            $studentData = $resultByEmail ? $resultByEmail->fetch_assoc() : null;
            $stmtByEmail->close();

            if($studentData && (empty($studentData['user_id']) || (int)$studentData['user_id'] !== (int)$user['id'])){
                $linkStmt = $conn->prepare("UPDATE students SET user_id = ? WHERE id = ?");
                if($linkStmt){
                    $linkStmt->bind_param("ii", $user['id'], $studentData['id']);
                    $linkStmt->execute();
                    $linkStmt->close();
                }
            }
        }
    }
}

function getGrade($marks){
    if($marks === null || $marks === '') return '-';
    $m = (int)$marks;
    if($m >= 90) return 'A+';
    if($m >= 80) return 'A';
    if($m >= 70) return 'B';
    if($m >= 60) return 'C';
    if($m >= 50) return 'D';
    return 'F';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Marks - Student</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>📊 My Marks</h1>
                <div>
                    <a href="dashboard.php" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Your Marks</h2>

            <?php if(!empty($schemaError)): ?>
                <div class="alert alert-error"><?php echo $schemaError; ?></div>
            <?php elseif(!$studentData): ?>
                <div class="alert alert-error">❌ Student record not found. Please ensure your student email matches the students list.</div>
            <?php else: ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Mathematics</td>
                        <td><?php echo $studentData['marks_math'] !== null ? (int)$studentData['marks_math'] : '-'; ?></td>
                        <td><?php echo getGrade($studentData['marks_math']); ?></td>
                    </tr>
                    <tr>
                        <td>English</td>
                        <td><?php echo $studentData['marks_english'] !== null ? (int)$studentData['marks_english'] : '-'; ?></td>
                        <td><?php echo getGrade($studentData['marks_english']); ?></td>
                    </tr>
                    <tr>
                        <td>Science</td>
                        <td><?php echo $studentData['marks_science'] !== null ? (int)$studentData['marks_science'] : '-'; ?></td>
                        <td><?php echo getGrade($studentData['marks_science']); ?></td>
                    </tr>
                </tbody>
            </table>
            <?php endif; ?>

            <div style="margin-top: 30px;">
                <a href="dashboard.php" class="btn">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
