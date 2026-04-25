<?php
session_start();
include('../config/db.php');
include('../config/email_config.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/PHPMailer-master/src/Exception.php';
require '../vendor/PHPMailer-master/src/PHPMailer.php';
require '../vendor/PHPMailer-master/src/SMTP.php';

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

// Verify teacher role
if($_SESSION['user']['role'] !== 'teacher'){
    header("Location: ../admin/dashboard.php");
    exit;
}

// Initialize attendance_date variable
$attendance_date = date('Y-m-d');

// Handle attendance submission
if(isset($_POST['save_attendance'])){
    $attendance_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : date('Y-m-d');
    
    if(empty($attendance_date)){
        $attendance_date = date('Y-m-d');
    }
    
    $email_sent_success = [];
    $email_send_errors = [];
    $mailConfigured = is_mail_configured();
    $mailConfigWarningAdded = false;
    
    foreach($_POST['attendance'] as $student_id => $status){
        // Insert or update attendance
        $sql = "INSERT INTO attendance (student_id, date, status) VALUES ($student_id, '$attendance_date', '$status') 
                ON DUPLICATE KEY UPDATE status='$status'";
        $result = $conn->query($sql);
        if(!$result){
            $error = "❌ Failed to save attendance for student ID $student_id: " . $conn->error;
            break;
        }
        
        // Send email if absent
        if($status == 'absent'){
            $student = $conn->query("SELECT name, email, phone FROM students WHERE id=$student_id")->fetch_assoc();
            
            if($student && !empty($student['email']) && $mailConfigured){
                // Only send if email is properly configured
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = MAIL_HOST;
                    $mail->SMTPAuth   = true;
                    $mail->Username   = trim(MAIL_USERNAME);
                    $mail->Password   = trim(MAIL_PASSWORD);
                    $mail->SMTPSecure = get_mail_encryption() === 'ssl'
                        ? PHPMailer::ENCRYPTION_SMTPS
                        : PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = MAIL_PORT;
                    $mail->SMTPDebug  = 0;

                    $fromEmail = filter_var(MAIL_FROM_EMAIL, FILTER_VALIDATE_EMAIL) ? MAIL_FROM_EMAIL : MAIL_USERNAME;
                    $mail->setFrom($fromEmail, MAIL_FROM_NAME);
                    $mail->addAddress($student['email'], $student['name']);

                    $mail->isHTML(false);
                    $mail->Subject = 'Attendance Notification - Absent';
                    $mail->Body    = "Dear " . $student['name'] . ",\n\nYou have been marked as absent for " . date('F j, Y', strtotime($attendance_date)) . ".\n\nStudent Phone: " . $student['phone'] . "\n\nPlease contact your teacher if this is incorrect.\n\nRegards,\nStudent Management System";

                    if($mail->send()){
                        $email_sent_success[] = $student['email'];
                    }
                } catch (Exception $e) {
                    $email_send_errors[] = "Failed to send email to " . $student['email'] . ": " . $mail->ErrorInfo;
                    error_log("Mail error for student $student_id: " . $mail->ErrorInfo);
                }
            } elseif($student && !empty($student['email']) && !$mailConfigured && !$mailConfigWarningAdded){
                $email_send_errors[] = "Email not configured. Update config/email_config.php with valid SMTP credentials (username, password, host, port).";
                $mailConfigWarningAdded = true;
            }
        }
    }
    $success = "✅ Attendance saved successfully for " . $attendance_date . "!";
    
    // Add email sending status
    if(!empty($email_sent_success)){
        $success .= " 📧 Emails sent to " . count($email_sent_success) . " student(s).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>📋 Student Attendance</h1>
                <div>
                    <a href="dashboard.php" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Mark Attendance</h2>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(isset($email_send_errors) && !empty($email_send_errors)): ?>
                <div class="alert alert-error">
                    <strong>Email Sending Errors:</strong><br>
                    <?php foreach($email_send_errors as $err): ?>
                        - <?php echo $err; ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <input type="hidden" name="form_submitted" value="1">
                <div style="margin-bottom: 20px;">
                    <label for="attendance_date"><strong>Select Date:</strong></label>
                    <input type="date" id="attendance_date" name="attendance_date" value="<?php echo $attendance_date; ?>" required>
                </div>
                
                <?php
                // Use the attendance_date from the form if posted, otherwise use the default
                if(isset($_POST['attendance_date'])){
                    $attendance_date = $_POST['attendance_date'];
                }
                $result = $conn->query("SELECT * FROM students ORDER BY id");
                if($result->num_rows > 0):
                ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status (<?php echo $attendance_date; ?>)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): 
                                // Get today's attendance for this student
                                $att = $conn->query("SELECT status FROM attendance WHERE student_id={$row['id']} AND date='$attendance_date'")->fetch_assoc();
                                $current_status = $att ? $att['status'] : 'present';
                            ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td>
                                    <select name="attendance[<?php echo $row['id']; ?>]" style="padding: 8px;">
                                        <option value="present" <?php echo $current_status == 'present' ? 'selected' : ''; ?>>Present</option>
                                        <option value="absent" <?php echo $current_status == 'absent' ? 'selected' : ''; ?>>Absent</option>
                                        <option value="leave" <?php echo $current_status == 'leave' ? 'selected' : ''; ?>>Leave</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <button type="submit" name="save_attendance" style="margin-top: 20px;" class="btn">💾 Save Attendance</button>
                <?php else: ?>
                    <div class="alert alert-error">No students found in the system.</div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
