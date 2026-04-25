<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){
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

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

$success = "";
if(isset($_POST['update'])){
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $country = $_POST['country'];

    $conn->query("UPDATE students SET 
        email='$email',
        phone='$phone',
        gender='$gender',
        dob='$dob',
        address='$address',
        country='$country'
        WHERE id=$id");

    $success = "✅ Student updated successfully!";
    // Refresh data
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $row = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Teacher</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>✏️ Edit Student</h1>
                <div>
                    <a href="view_students.php" class="btn">← Back</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Edit Student #<?php echo $id; ?> - <?php echo $row['name']; ?></h2>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" value="<?php echo $row['name']; ?>" disabled>
                    <small style="color: #999;">Name cannot be changed by teachers</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $row['phone']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender:</label>
                    <select id="gender" name="gender" required>
                        <option value="Male" <?php echo isset($row['gender']) && $row['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo isset($row['gender']) && $row['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo isset($row['gender']) && $row['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth:</label>
                    <input type="date" id="dob" name="dob" value="<?php echo isset($row['dob']) ? $row['dob'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required><?php echo isset($row['address']) ? $row['address'] : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="country">Country:</label>
                    <input type="text" id="country" name="country" value="<?php echo isset($row['country']) ? $row['country'] : ''; ?>" required>
                </div>
                
                <button type="submit" name="update" class="btn">Update Student</button>
            </form>
        </div>
    </div>
</body>
</html>