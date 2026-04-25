<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
}

$studentColumns = [
    'gender' => 'VARCHAR(20) NULL',
    'dob' => 'DATE NULL',
    'address' => 'TEXT NULL',
    'country' => 'VARCHAR(100) NULL'
];
foreach($studentColumns as $column => $definition){
    $check = $conn->query("SHOW COLUMNS FROM students LIKE '$column'");
    if($check && $check->num_rows === 0){
        $conn->query("ALTER TABLE students ADD COLUMN $column $definition");
    }
}

$success = "";
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $country = $_POST['country'];

    if(!empty($name) && !empty($email) && !empty($phone) && !empty($gender) && !empty($dob) && !empty($address) && !empty($country)){
        $conn->query("INSERT INTO students (name,email,phone,gender,dob,address,country) VALUES ('$name','$email','$phone','$gender','$dob','$address','$country')");
        $success = "✅ Student added successfully!";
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
    <title>Add Student - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>➕ Add Student</h1>
                <div>
                    <a href="view_students.php" class="btn">← View Students</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Add New Student</h2>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <script>setTimeout(() => window.location.href='view_students.php', 1500);</script>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Student Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter phone number" required>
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
                    <textarea id="address" name="address" placeholder="Enter address" required></textarea>
                </div>

                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" placeholder="Enter country" required>
                </div>

                <div>
                    <button type="submit" name="add">➕ Add Student</button>
                    <a href="view_students.php" class="btn" style="background: #999;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>