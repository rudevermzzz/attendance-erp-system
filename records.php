<?php
session_start();
include 'db.php';

// Get total counts for stat cards
$total     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT name) as c FROM attendance"))['c'];
$present   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance WHERE status='Present'"))['c'];
$absent    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance WHERE status='Absent'"))['c'];

// Get all records
$records = mysqli_query($conn, "SELECT * FROM attendance ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <span class="logo">🎓 AttendanceAI</span>
    <div>
        <a href="mark_attendance.php">Mark</a>
        <a href="records.php">Records</a>
        <a href="students.php">Students</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="page">
    <h1>Attendance Records</h1>
    <p class="subtitle">Overview of all student attendance</p>

    <!-- Stat Cards -->
    <div class="cards">
        <div class="card">
            <div class="label">Total Students</div>
            <div class="value"><?= $total ?></div>
        </div>
        <div class="card">
            <div class="label">Present</div>
            <div class="value" style="color:#34d399"><?= $present ?></div>
        </div>
        <div class="card">
            <div class="label">Absent</div>
            <div class="value" style="color:#f87171"><?= $absent ?></div>
        </div>
        <div class="card">
            <div class="label">Attendance Rate</div>
            <div class="value" style="color:#fb923c">
                <?= $total > 0 ? round(($present / ($present + $absent)) * 100) : 0 ?>%
            </div>
        </div>
    </div>

    <!-- Records Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td style="text-transform:capitalize; font-weight:600"><?= $row['name'] ?></td>
                    <td>
                        <span class="badge badge-<?= strtolower($row['status']) ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td><?= $row['date'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
