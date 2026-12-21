
<?php
session_start();

// Teacher login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

include 'db.php';

$sql = "SELECT
        s.roll_no,
        s.name,
        s.class,
        COUNT(a.id) AS total,
        COALESCE(SUM(a.status = 'Present'), 0) AS present,
        COALESCE(SUM(a.status = 'Absent'), 0) AS absent
        FROM students s
        LEFT JOIN attendance a ON s.id = a.student_id
        GROUP BY s.id, s.roll_no, s.name, s.class
        ORDER BY s.roll_no";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Attendance Report</h1>

    <br>

    <table border="1" cellpadding="10" width="100%">

        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Class</th>
            <th>Total Classes</th>
            <th>Present</th>
            <th>Absent</th>
            <th>Percentage</th>
        </tr>

        <?php
        $students = 0;
        $total = 0;
        $present = 0;
        $absent = 0;

        while ($row = $result->fetch_assoc()) {

            $students++;
            $total += $row['total'];
            $present += $row['present'];
            $absent += $row['absent'];

            $percentage = $row['total'] > 0
                ? ($row['present'] / $row['total']) * 100
                : 0;
        ?>

        <tr>
            <td><?= htmlspecialchars($row['roll_no']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['class']) ?></td>
            <td><?= $row['total'] ?></td>
            <td><?= $row['present'] ?></td>
            <td><?= $row['absent'] ?></td>
            <td><?= number_format($percentage, 2) ?>%</td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <h3>Total Students: <?= $students ?></h3>
    <h3>Total Classes: <?= $total ?></h3>
    <h3>Total Present: <?= $present ?></h3>
    <h3>Total Absent: <?= $absent ?></h3>

    <h3>Overall Attendance:
        <?= $total > 0
            ? number_format(($present / $total) * 100, 2)
            : 0 ?>%
    </h3>

    <br>

    <a href="admin_dashboard.php">Back to Teacher Dashboard</a>

</div>

</body>
</html>
