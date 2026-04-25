<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){
    header("Location: ../auth/login.php");
}

$success = "";
$error = "";

// Ensure subject-wise marks columns exist.
$subjectColumns = ['marks_math', 'marks_english', 'marks_science'];
foreach($subjectColumns as $column){
    $colCheck = $conn->query("SHOW COLUMNS FROM students LIKE '$column'");
    if($colCheck && $colCheck->num_rows === 0){
        if(!$conn->query("ALTER TABLE students ADD COLUMN $column INT NULL")){
            $error = "❌ Failed to prepare marks columns: " . $conn->error;
            break;
        }
    }
}

if(isset($_POST['save_marks']) && empty($error)){
    $mathMarks = $_POST['math'] ?? [];
    $englishMarks = $_POST['english'] ?? [];
    $scienceMarks = $_POST['science'] ?? [];
    $studentIds = array_unique(array_merge(array_keys($mathMarks), array_keys($englishMarks), array_keys($scienceMarks)));

    $stmt = $conn->prepare("UPDATE students SET marks_math = ?, marks_english = ?, marks_science = ? WHERE id = ?");

    if($stmt){
        $savedCount = 0;
        $failedCount = 0;

        foreach($studentIds as $student_id){
            if(!is_numeric($student_id)){
                continue;
            }

            $student_id = (int)$student_id;

            $mathRaw = trim((string)($mathMarks[$student_id] ?? ''));
            $englishRaw = trim((string)($englishMarks[$student_id] ?? ''));
            $scienceRaw = trim((string)($scienceMarks[$student_id] ?? ''));

            $validMath = ($mathRaw === '') || (is_numeric($mathRaw) && (int)$mathRaw >= 0 && (int)$mathRaw <= 100);
            $validEnglish = ($englishRaw === '') || (is_numeric($englishRaw) && (int)$englishRaw >= 0 && (int)$englishRaw <= 100);
            $validScience = ($scienceRaw === '') || (is_numeric($scienceRaw) && (int)$scienceRaw >= 0 && (int)$scienceRaw <= 100);

            if(!$validMath || !$validEnglish || !$validScience){
                $failedCount++;
                continue;
            }

            $mathValue = ($mathRaw === '') ? null : (int)$mathRaw;
            $englishValue = ($englishRaw === '') ? null : (int)$englishRaw;
            $scienceValue = ($scienceRaw === '') ? null : (int)$scienceRaw;

            $stmt->bind_param("iiii", $mathValue, $englishValue, $scienceValue, $student_id);
            if($stmt->execute()){
                $savedCount++;
            } else {
                $failedCount++;
            }
        }

        $stmt->close();

        if($savedCount > 0 && $failedCount === 0){
            $success = "✅ Subject marks saved successfully!";
        } elseif($savedCount > 0){
            $success = "✅ Marks partially saved. Some entries were invalid or failed.";
        } else {
            $error = "❌ No valid marks were saved. Enter values between 0 and 100 for each subject.";
        }
    } else {
        $error = "❌ Failed to prepare save query: " . $conn->error;
    }
}

$result = $conn->query("SELECT id, name, email, marks_math, marks_english, marks_science FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>📊 Student Marks</h1>
                <div>
                    <a href="dashboard.php" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Enter Marks</h2>
            <p style="color: #666; margin-bottom: 15px;">Enter marks for each subject (0 to 100).</p>

            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($result && $result->num_rows > 0): ?>
                <form method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mathematics</th>
                            <th>English</th>
                            <th>Science</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td>
                                <input
                                    type="number"
                                    min="0"
                                    max="100"
                                    name="math[<?php echo $row['id']; ?>]"
                                    value="<?php echo isset($row['marks_math']) ? htmlspecialchars((string)$row['marks_math']) : ''; ?>"
                                    style="width: 100px; padding: 8px;"
                                    placeholder="Math"
                                >
                            </td>
                            <td>
                                <input
                                    type="number"
                                    min="0"
                                    max="100"
                                    name="english[<?php echo $row['id']; ?>]"
                                    value="<?php echo isset($row['marks_english']) ? htmlspecialchars((string)$row['marks_english']) : ''; ?>"
                                    style="width: 100px; padding: 8px;"
                                    placeholder="English"
                                >
                            </td>
                            <td>
                                <input
                                    type="number"
                                    min="0"
                                    max="100"
                                    name="science[<?php echo $row['id']; ?>]"
                                    value="<?php echo isset($row['marks_science']) ? htmlspecialchars((string)$row['marks_science']) : ''; ?>"
                                    style="width: 100px; padding: 8px;"
                                    placeholder="Science"
                                >
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <button type="submit" name="save_marks" style="margin-top: 20px;">💾 Save Marks</button>
                </form>
            <?php else: ?>
                <div class="alert alert-error">No students found in the system or failed to load student data.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>


