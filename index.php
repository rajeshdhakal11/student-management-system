<?php
session_start();
if(isset($_SESSION['user'])){
    header("Location: admin/dashboard.php");
} else {
    header("Location: auth/login.php");
}
?>