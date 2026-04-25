<?php
include('./config/db.php');

$conn->query("DROP TABLE IF EXISTS attendance");

$sql = "CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'leave') NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
if($conn->query($sql)){
    echo "Attendance table recreated with user_id!";
} else {
    echo "Error: " . $conn->error;
}
?>