<?php
session_start();
include 'db.php';

$total_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT name) as c FROM attendance"))['c'];
$present_today    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance WHERE DATE(date)=CURDATE() AND status='Present'"))['c'];
$total_grades     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM grades"))['c'];
$avg_marks        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT ROUND(AVG(marks/total_marks*100)) as a FROM grades"))['a'];
$recent           = mysqli_query($conn, "SELECT * FROM attendance ORDER BY date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>ERP Dashboard</title>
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
    <h1>Welcome to ERP Dashboard</h1>
    <p class="subtitle">Student Management System — CS-2024</p>

    <div class="cards">
        <div class="card">
            <div class="label">Total Students</div>
            <div class="value"><?= $total_students ?></div>
        </div>
        <div class="card">
            <div class="label">Present Today</div>
            <div class="value" style="color:#34d399"><?= $present_today ?></div>
        </div>
        <div class="card">
            <div class="label">Grade Entries</div>
            <div class="value" style="color:#fb923c"><?= $total_grades ?></div>
        </div>
        <div class="card">
            <div class="label">Avg Performance</div>
            <div class="value" style="color:#38bdf8"><?= $avg_marks ?>%</div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="tabs" style="margin-bottom:32px">
        <a href="mark_attendance.php" class="tab">✅ Mark Attendance</a>
        <a href="grades.php" class="tab">📊 Add Grades</a>
        <a href="schedules.php" class="tab">📅 View Schedule</a>
        <a href="admin.php" class="tab">⚙️ Admin Panel</a>
        <a href="admin.php?export_attendance=1" class="tab">⬇ Export Data</a>
    </div>

    <!-- Recent Attendance -->
    <h2 style="font-size:18px; margin-bottom:16px;">Recent Attendance</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Name</th><th>Status</th><th>Date & Time</th></tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td style="text-transform:capitalize; font-weight:600"><?= $row['name'] ?></td>
                    <td><span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                    <td><?= $row['date'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
```

Save **Ctrl+O → Enter → Ctrl+X**

---

Ab browser mein open kar:
```
http://localhost:8000/index.php
