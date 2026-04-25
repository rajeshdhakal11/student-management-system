<?php
include('./config/db.php');

$sql = "ALTER TABLE students ADD COLUMN user_id INT DEFAULT NULL";
if($conn->query($sql)){
    echo "user_id column added to students table!";
} else {
    echo "Error: " . $conn->error;
}
?>