<?php
session_start();
include 'db.php';

$msg = "";

// Add student
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash("password", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$name','$email','$pass','student')");
    $msg = "Student added successfully!";
}

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='student'");
    header("Location: admin.php");
    exit();
}

// Export attendance CSV
if (isset($_GET['export_attendance'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_export.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Name', 'Status', 'Date']);
    $rows = mysqli_query($conn, "SELECT * FROM attendance ORDER BY date DESC");
    while ($row = mysqli_fetch_assoc($rows)) {
        fputcsv($out, [$row['name'], $row['status'], $row['date']]);
    }
    fclose($out);
    exit();
}

$students = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
$total_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users WHERE role='student'"))['c'];
$total_attendance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance"))['c'];
$total_grades     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM grades"))['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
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
    <h1>Admin Panel</h1>
    <p class="subtitle">Manage students, export data, view system stats</p>

    <?php if ($msg): ?>
        <div class="alert-success"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Stat Cards -->
    <div class="cards">
        <div class="card">
            <div class="label">Total Students</div>
            <div class="value"><?= $total_students ?></div>
        </div>
        <div class="card">
            <div class="label">Attendance Records</div>
            <div class="value" style="color:#34d399"><?= $total_attendance ?></div>
        </div>
        <div class="card">
            <div class="label">Grade Entries</div>
            <div class="value" style="color:#fb923c"><?= $total_grades ?></div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div style="display:flex; gap:12px; margin-bottom:32px;">
        <a href="admin.php?export_attendance=1" class="btn btn-success">⬇ Export Attendance CSV</a>
        <a href="grades.php?export=1" class="btn btn-primary">⬇ Export Grades CSV</a>
    </div>

    <div class="admin-grid">
        <!-- Add Student Form -->
        <div class="form-box">
            <h2 style="font-size:18px; margin-bottom:20px;">Add New Student</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="e.g. Rahul Kumar" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="rahul@school.com" required>
                </div>
                <p style="font-size:12px; color:#64748b; margin-bottom:16px">Default password: <strong>password</strong></p>
                <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
            </form>
        </div>

        <!-- Students List -->
        <div>
            <h2 style="font-size:18px; margin-bottom:20px;">Manage Students</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php while($s = mysqli_fetch_assoc($students)): ?>
                        <tr>
                            <td style="font-weight:600"><?= $s['name'] ?></td>
                            <td style="color:#64748b"><?= $s['email'] ?></td>
                            <td>
                                <a href="admin.php?delete=<?= $s['id'] ?>"
                                   class="btn btn-danger"
                                   style="padding:4px 12px; font-size:12px"
                                   onclick="return confirm('Delete this student?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
