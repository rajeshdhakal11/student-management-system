<?php
session_start();
include('../config/db.php');

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user;
        header("Location: ../admin/dashboard.php");
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Management System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h2>📚 Student Management</h2>
            <p style="text-align: center; color: #999; margin-bottom: 30px;">Login to your account</p>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" name="login" style="width: 100%; margin: 10px 0;">Login</button>
            </form>

            <p style="text-align: center; margin-top: 20px; color: #999;">
                Don't have an account? <a href="register.php" style="color: #667eea; text-decoration: none;">Register here</a>
            </p>

            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px; font-size: 12px; color: #666;">
                <strong>Test Credentials:</strong><br>
                Email: admin@gmail.com<br>
                Password: 123456<br><br>
                Or<br>
                Email: rajesh@test.com<br>
                Password: 123456
            </div>
        </div>
    </div>
</body>
</html>