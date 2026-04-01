<?php
session_start();
include 'db.php';

$name = $_GET['name'];

// Get all records for this student
$records = mysqli_query($conn, "SELECT * FROM attendance WHERE name='$name' ORDER BY date DESC");

// Get stats
$stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total, SUM(status='Present') as present_count
    FROM attendance WHERE name='$name'
"));
$pct = $stats['total'] > 0 ? round(($stats['present_count'] / $stats['total']) * 100) : 0;
$color = $pct >= 75 ? '#34d399' : ($pct >= 50 ? '#fb923c' : '#f87171');
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= ucfirst($name) ?>'s Attendance</title>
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
    <a href="students.php" style="color:#64748b; font-size:14px; text-decoration:none">← Back to Students</a>

    <div style="display:flex; align-items:center; gap:20px; margin:24px 0">
        <div class="avatar" style="width:64px;height:64px;background:#0ea5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;color:white">
            <?= strtoupper($name[0]) ?>
        </div>
        <div>
            <h1 style="margin-bottom:4px"><?= ucfirst($name) ?></h1>
            <span style="color:<?= $color ?>; font-size:18px; font-weight:600"><?= $pct ?>% attendance</span>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="cards" style="max-width:500px">
        <div class="card">
            <div class="label">Total Classes</div>
            <div class="value"><?= $stats['total'] ?></div>
        </div>
        <div class="card">
            <div class="label">Present</div>
            <div class="value" style="color:#34d399"><?= $stats['present_count'] ?></div>
        </div>
        <div class="card">
            <div class="label">Absent</div>
            <div class="value" style="color:#f87171"><?= $stats['total'] - $stats['present_count'] ?></div>
        </div>
    </div>

    <!-- History Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Date & Time</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td><?= $row['date'] ?></td>
                    <td>
                        <span class="badge badge-<?= strtolower($row['status']) ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
