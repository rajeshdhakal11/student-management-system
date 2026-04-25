<?php
include('../config/db.php');

$userColumns = [
    'gender' => 'VARCHAR(20) NULL',
    'dob' => 'DATE NULL',
    'address' => 'TEXT NULL',
    'country' => 'VARCHAR(100) NULL'
];
foreach($userColumns as $column => $definition){
    $check = $conn->query("SHOW COLUMNS FROM users LIKE '$column'");
    if($check && $check->num_rows === 0){
        $conn->query("ALTER TABLE users ADD COLUMN $column $definition");
    }
}

$success = "";
$error = "";
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $country = $_POST['country'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'] ?? "student";

    if(!empty($name) && !empty($email) && !empty($_POST['password']) && !empty($gender) && !empty($dob) && !empty($address) && !empty($country)){
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if($check->num_rows > 0){
            $error = "❌ Email already registered!";
        } else {
            $sql = "INSERT INTO users (name,email,password,role,gender,dob,address,country) VALUES ('$name','$email','$password','$role','$gender','$dob','$address','$country')";
            
            if($conn->query($sql)){
                $success = "✅ Registered successfully! Redirecting to login...";
            } else {
                $error = "❌ Registration failed!";
            }
        }
    } else {
        $error = "❌ All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Management System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h2>📚 Register</h2>
            <p style="text-align: center; color: #999; margin-bottom: 30px;">Create a new account</p>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <script>setTimeout(() => window.location.href='login.php', 2000);</script>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter a strong password" required>
                </div>

                <div class="form-group">
                    <label for="role">Select Role</label>
                    <select id="role" name="role" required>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Enter your address" required></textarea>
                </div>

                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" placeholder="Enter country" required>
                </div>

                <button type="submit" name="register" style="width: 100%; margin: 10px 0;">Register</button>
            </form>

            <p style="text-align: center; margin-top: 20px; color: #999;">
                Already have an account? <a href="login.php" style="color: #667eea; text-decoration: none;">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>