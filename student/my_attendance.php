<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student'){
    header("Location: ../auth/login.php");
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - Student</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>📋 My Attendance</h1>
                <div>
                    <a href="dashboard.php" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Your Attendance Record</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2026-04-12</td>
                        <td><span style="background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px;">Present</span></td>
                    </tr>
                    <tr>
                        <td>2026-04-11</td>
                        <td><span style="background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px;">Present</span></td>
                    </tr>
                    <tr>
                        <td>2026-04-10</td>
                        <td><span style="background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px;">Present</span></td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 30px;">
                <a href="dashboard.php" class="btn">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
