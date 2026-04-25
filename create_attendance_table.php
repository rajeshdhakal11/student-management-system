<?php
include('./config/db.php');

$sql = "CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'leave') NOT NULL,
    UNIQUE KEY unique_attendance (student_id, date),
    FOREIGN KEY (student_id) REFERENCES students(id)
)";
if($conn->query($sql)){
    echo "Attendance table created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>