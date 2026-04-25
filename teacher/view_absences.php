<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){
    header("Location: ../auth/login.php");
}

$filter_date = isset($_POST['filter_date']) ? $_POST['filter_date'] : date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Absences - Teacher</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="navbar">
                <h1>📋 Absences Report</h1>
                <div>
                    <a href="dashboard.php" class="btn">← Dashboard</a>
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>View Student Absences</h2>
            
            <form method="post" style="margin-bottom: 20px;">
                <label for="filter_date"><strong>Filter by Date:</strong></label>
                <input type="date" id="filter_date" name="filter_date" value="<?php echo $filter_date; ?>" required>
                <button type="submit" class="btn" style="margin-left: 10px;">🔍 Filter</button>
            </form>

            <?php
            $query = "SELECT a.date, a.status, s.id, s.name, s.email, s.phone 
                      FROM attendance a 
                      JOIN students s ON a.student_id = s.id 
                      WHERE a.date = '$filter_date' 
                      ORDER BY a.status DESC, s.name ASC";
            
            $result = $conn->query($query);
            
            if($result->num_rows > 0):
                // Separate by status
                $absences = [];
                $leaves = [];
                $present = [];
                
                while($row = $result->fetch_assoc()){
                    if($row['status'] == 'absent'){
                        $absences[] = $row;
                    } elseif($row['status'] == 'leave'){
                        $leaves[] = $row;
                    } else {
                        $present[] = $row;
                    }
                }
            ?>
                
                <?php if(count($absences) > 0): ?>
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #d32f2f;">🔴 Absent (<?php echo count($absences); ?>)</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($absences as $row): ?>
                            <tr style="background-color: #ffebee;">
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <?php if(count($leaves) > 0): ?>
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #f57c00;">🟠 Leave (<?php echo count($leaves); ?>)</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($leaves as $row): ?>
                            <tr style="background-color: #fff3e0;">
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <?php if(count($present) > 0): ?>
                <div>
                    <h3 style="color: #388e3c;">🟢 Present (<?php echo count($present); ?>)</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($present as $row): ?>
                            <tr style="background-color: #f1f8e9;">
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="alert alert-error">No attendance records found for <?php echo $filter_date; ?>.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>