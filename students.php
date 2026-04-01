<?php
session_start();
include 'db.php';

// Get each student with their attendance % 
$students = mysqli_query($conn, "
    SELECT 
        name,
        COUNT(*) as total,
        SUM(status='Present') as present_count
    FROM attendance 
    GROUP BY name
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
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
    <h1>Students</h1>
    <p class="subtitle">Click a student to view their attendance history</p>

    <div class="student-grid">
    <?php while($s = mysqli_fetch_assoc($students)):
        $pct = round(($s['present_count'] / $s['total']) * 100);
        $color = $pct >= 75 ? '#34d399' : ($pct >= 50 ? '#fb923c' : '#f87171');
        $initial = strtoupper($s['name'][0]);
    ?>
        <a href="student_detail.php?name=<?= urlencode($s['name']) ?>" style="text-decoration:none">
            <div class="student-card">
                <div class="avatar"><?= $initial ?></div>
                <div class="sname"><?= $s['name'] ?></div>
                <div class="spct" style="color:<?= $color ?>"><?= $pct ?>% attendance</div>
                <div style="margin-top:10px; background:#0f172a; border-radius:999px; height:6px; overflow:hidden">
                    <div style="width:<?= $pct ?>%; background:<?= $color ?>; height:100%; border-radius:999px"></div>
                </div>
            </div>
        </a>
    <?php endwhile; ?>
    </div>
</div>

</body>
</html>
