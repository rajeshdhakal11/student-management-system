<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
}

$user = $_SESSION['user'];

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

if(isset($_POST['update_profile'])){
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $country = $_POST['country'];

    $sql = "UPDATE users SET gender='$gender', dob='$dob', address='$address', country='$country' WHERE id=" . (int)$user['id'];
    if($conn->query($sql)){
        $success = "✅ Profile details updated successfully!";
    } else {
        $error = "❌ Failed to update profile details.";
    }
}

$userResult = $conn->query("SELECT * FROM users WHERE id=" . (int)$user['id']);
if($userResult && $userResult->num_rows > 0){
    $user = $userResult->fetch_assoc();
    $_SESSION['user'] = $user;
}

$dashboardPath = '../admin/dashboard.php';
if($user['role'] === 'teacher'){
    $dashboardPath = '../teacher/dashboard.php';
} elseif($user['role'] === 'student'){
    $dashboardPath = '../student/dashboard.php';
}

// Handle image upload
if(isset($_POST['upload_image'])){
    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if($check !== false) {
        // Check file size (5MB max)
        if ($_FILES["profile_image"]["size"] > 5000000) {
            $error = "❌ Sorry, your file is too large.";
        } else {
            // Allow certain file formats
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                $error = "❌ Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            } else {
                // Generate unique filename
                $new_filename = uniqid() . "." . $imageFileType;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
                    // Update database
                    $sql = "UPDATE users SET image='$new_filename' WHERE id=" . $user['id'];
                    if($conn->query($sql)){
                        $success = "✅ Profile image updated successfully!";
                        // Update session
                        $_SESSION['user']['image'] = $new_filename;
                        $user['image'] = $new_filename;
                    } else {
                        $error = "❌ Failed to update database.";
                    }
                } else {
                    $error = "❌ Sorry, there was an error uploading your file.";
                }
            }
        }
    } else {
        $error = "❌ File is not an image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>👤 My Profile</h1>
                <div>
                    <a href="<?php echo $dashboardPath; ?>" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Profile Information</h2>
            
            <!-- Profile Image Section -->
            <div style="text-align: center; margin-bottom: 30px;">
                <h3>Profile Picture</h3>
                <?php if(isset($user['image']) && !empty($user['image'])): ?>
                    <img src="../uploads/<?php echo $user['image']; ?>" alt="Profile Image" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #667eea;">
                <?php else: ?>
                    <div style="width: 150px; height: 150px; border-radius: 50%; background: #f0f0f0; display: inline-flex; align-items: center; justify-content: center; border: 3px solid #667eea;">
                        <span style="font-size: 48px; color: #999;">👤</span>
                    </div>
                <?php endif; ?>
                
                <form action="" method="post" enctype="multipart/form-data" style="margin-top: 20px;">
                    <input type="file" name="profile_image" accept="image/*" required style="margin-bottom: 10px;">
                    <br>
                    <button type="submit" name="upload_image" class="btn">Upload Image</button>
                </form>
                
                <?php if(isset($success)): ?>
                    <p style="color: green; margin-top: 10px;"><?php echo $success; ?></p>
                <?php endif; ?>
                <?php if(isset($error)): ?>
                    <p style="color: red; margin-top: 10px;"><?php echo $error; ?></p>
                <?php endif; ?>
            </div>
            
            <table style="margin-top: 20px;">
                <tr>
                    <td style="font-weight: 600; width: 200px;">Name:</td>
                    <td><?php echo $user['name']; ?></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Email:</td>
                    <td><?php echo $user['email']; ?></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Role:</td>
                    <td><span style="background: #667eea; color: white; padding: 5px 10px; border-radius: 3px;"><?php echo strtoupper($user['role']); ?></span></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Gender:</td>
                    <td><?php echo !empty($user['gender']) ? $user['gender'] : '-'; ?></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Date of Birth:</td>
                    <td><?php echo !empty($user['dob']) ? $user['dob'] : '-'; ?></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Address:</td>
                    <td><?php echo !empty($user['address']) ? $user['address'] : '-'; ?></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Country:</td>
                    <td><?php echo !empty($user['country']) ? $user['country'] : '-'; ?></td>
                </tr>
            </table>

            <h3 style="margin-top: 30px;">Update Personal Details</h3>
            <form method="post" style="margin-top: 15px;">
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="Male" <?php echo isset($user['gender']) && $user['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo isset($user['gender']) && $user['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo isset($user['gender']) && $user['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" value="<?php echo isset($user['dob']) ? $user['dob'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" required><?php echo isset($user['address']) ? $user['address'] : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" value="<?php echo isset($user['country']) ? $user['country'] : ''; ?>" required>
                </div>

                <button type="submit" name="update_profile" class="btn">Update Details</button>
            </form>

            <div style="margin-top: 30px;">
                <a href="<?php echo $dashboardPath; ?>" class="btn">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
