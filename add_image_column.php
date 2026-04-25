<?php
include('./config/db.php');

$sql = "ALTER TABLE users ADD COLUMN image VARCHAR(255) DEFAULT NULL";
if($conn->query($sql)){
    echo "Image column added successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>