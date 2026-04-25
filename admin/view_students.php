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

$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - Student Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>👥 View Students</h1>
                <div>
                    <a href="dashboard.php" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Student List</h2>
            <a href="add_student.php" class="btn">➕ Add New Student</a>
            
            <?php if($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Address</th>
                            <th>Country</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo isset($row['gender']) && $row['gender'] !== '' ? $row['gender'] : '-'; ?></td>
                            <td><?php echo isset($row['dob']) && $row['dob'] !== '' ? $row['dob'] : '-'; ?></td>
                            <td><?php echo isset($row['address']) && $row['address'] !== '' ? $row['address'] : '-'; ?></td>
                            <td><?php echo isset($row['country']) && $row['country'] !== '' ? $row['country'] : '-'; ?></td>
                            <td>
                                <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                                <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">🗑️ Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-error">No students found. <a href="add_student.php">Add one now</a></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>