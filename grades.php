<?php
session_start();
include 'db.php';

// Handle add grade form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_grade'])) {
    $name    = $_POST['student_name'];
    $subject = $_POST['subject'];
    $marks   = $_POST['marks'];
    $total   = $_POST['total_marks'];
    // Calculate grade automatically
    $pct = ($marks / $total) * 100;
    if ($pct >= 90)      $grade = 'A+';
    elseif ($pct >= 80)  $grade = 'A';
    elseif ($pct >= 70)  $grade = 'B+';
    elseif ($pct >= 60)  $grade = 'B';
    elseif ($pct >= 50)  $grade = 'C';
    else                 $grade = 'F';

    mysqli_query($conn, "INSERT INTO grades (student_name, subject, marks, total_marks, grade) VALUES ('$name','$subject','$marks','$total','$grade')");
    $success = "Grade added successfully!";
}

// Handle CSV export
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="grades_export.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Student', 'Subject', 'Marks', 'Total', 'Grade', 'Date']);
    $rows = mysqli_query($conn, "SELECT * FROM grades ORDER BY student_name");
    while ($row = mysqli_fetch_assoc($rows)) {
        fputcsv($out, [$row['student_name'], $row['subject'], $row['marks'], $row['total_marks'], $row['grade'], $row['created_at']]);
    }
    fclose($out);
    exit();
}

$grades = mysqli_query($conn, "SELECT * FROM grades ORDER BY student_name, subject");

// Per student summary
$summary = mysqli_query($conn, "SELECT student_name, ROUND(AVG(marks/total_marks*100)) as avg_pct FROM grades GROUP BY student_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Grades</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <span class="logo">🎓 ERP System</span>
    <div>
        <a href="index.php">Dashboard</a>
        <a href="grades.php">Grades</a>
        <a href="schedules.php">Schedule</a>
        <a href="students.php">Students</a>
        <a href="records.php">Attendance</a>
        <a href="admin.php">Admin</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="page">
    <h1>Grades Management</h1>
    <p class="subtitle">View, add and export student grades</p>

    <?php if (isset($success)): ?>
        <div class="alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="admin-grid">
        <!-- Add Grade Form -->
        <div class="form-box">
            <h2 style="font-size:18px; margin-bottom:20px;">Add Grade</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Student Name</label>
                    <input type="text" name="student_name" placeholder="e.g. rudra" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="e.g. Mathematics" required>
                </div>
                <div class="form-group">
                    <label>Marks Obtained</label>
                    <input type="number" name="marks" placeholder="e.g. 85" required>
                </div>
                <div class="form-group">
                    <label>Total Marks</label>
                    <input type="number" name="total_marks" value="100" required>
                </div>
                <button type="submit" name="add_grade" class="btn btn-primary">Add Grade</button>
            </form>
        </div>

        <!-- Student Summary -->
        <div>
            <h2 style="font-size:18px; margin-bottom:20px;">Student Averages</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Student</th><th>Average</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php while($s = mysqli_fetch_assoc($summary)):
                        $avg = $s['avg_pct'];
                        $color = $avg >= 75 ? '#34d399' : ($avg >= 50 ? '#fb923c' : '#f87171');
                        $status = $avg >= 75 ? 'Good' : ($avg >= 50 ? 'Average' : 'Poor');
                    ?>
                        <tr>
                            <td style="text-transform:capitalize; font-weight:600"><?= $s['student_name'] ?></td>
                            <td style="color:<?= $color ?>; font-weight:700"><?= $avg ?>%</td>
                            <td><span class="badge" style="background:<?= $color ?>22; color:<?= $color ?>"><?= $status ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Button -->
    <div style="margin: 24px 0 16px; display:flex; justify-content:space-between; align-items:center;">
        <h2 style="font-size:18px;">All Grades</h2>
        <a href="grades.php?export=1" class="btn btn-success">⬇ Export CSV</a>
    </div>

    <!-- Grades Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Student</th><th>Subject</th><th>Marks</th><th>Total</th><th>Grade</th></tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($grades)):
                $gc = 'grade-b';
                if (in_array($row['grade'], ['A+','A'])) $gc = 'grade-a';
                elseif ($row['grade'] == 'F') $gc = 'grade-f';
                elseif ($row['grade'] == 'C') $gc = 'grade-c';
            ?>
                <tr>
                    <td style="text-transform:capitalize; font-weight:600"><?= $row['student_name'] ?></td>
                    <td><?= $row['subject'] ?></td>
                    <td><?= $row['marks'] ?></td>
                    <td><?= $row['total_marks'] ?></td>
                    <td><span class="<?= $gc ?>"><?= $row['grade'] ?></span></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
