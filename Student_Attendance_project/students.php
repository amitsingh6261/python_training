
<?php
session_start();

// Teacher login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

include 'db.php';

$sql = "SELECT
        s.id,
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
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Details and Attendance</h1>

    <br>

    <input type="text" id="search"
           placeholder="Search Student"
           onkeyup="searchStudent()">

    <br><br>

    <table border="1" width="100%" id="studentTable">

        <tr>
            <th>ID</th>
            <th>Roll No</th>
            <th>Name</th>
            <th>Class</th>
            <th>Present</th>
            <th>Total Classes</th>
            <th>Total Absent</th>
            <th>Attendance %</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) {

            $total = $row['total'];
            $present = $row['present'];
            $absent = $row['absent'];

            $percentage = $total > 0
                ? ($present / $total) * 100
                : 0;
        ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['roll_no']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['class']) ?></td>
            <td><?= $present ?></td>
            <td><?= $total ?></td>
            <td><?= $absent ?></td>
            <td><?= number_format($percentage, 2) ?>%</td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="admin_dashboard.php">Back to Teacher Dashboard</a>

</div>

<script src="script.js"></script>

</body>
</html>
