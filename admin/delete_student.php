<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
}

$id = $_GET['id'];
$conn->query("DELETE FROM students WHERE id=$id");

header("Location: view_students.php");
?>