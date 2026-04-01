<?php
session_start();
include 'db.php';

$days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Schedule</title>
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
    <h1>Class Schedule</h1>
    <p class="subtitle">CS-2024 Weekly Timetable</p>

    <?php foreach($days as $day):
        $slots = mysqli_query($conn, "SELECT * FROM schedules WHERE day='$day' ORDER BY time_slot");
        $count = mysqli_num_rows($slots);
        if ($count == 0) continue;
    ?>
        <h3 style="color:#94a3b8; font-size:14px; text-transform:uppercase; letter-spacing:1px; margin: 28px 0 12px"><?= $day ?></h3>
        <div class="schedule-grid" style="margin-top:0">
        <?php while($slot = mysqli_fetch_assoc($slots)): ?>
            <div class="schedule-card">
                <span class="day-badge"><?= $slot['time_slot'] ?></span>
                <div class="subject"><?= $slot['subject'] ?></div>
                <div class="teacher">👨‍🏫 <?= $slot['teacher'] ?></div>
                <div class="time">📚 <?= $slot['class'] ?></div>
            </div>
        <?php endwhile; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>
