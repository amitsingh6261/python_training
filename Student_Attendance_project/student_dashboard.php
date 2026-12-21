
<?php
session_start();
include 'db.php';

// Student login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php?role=student");
    exit;
}

$student_id = $_SESSION['student_id'];

// Student details
$stmt = $conn->prepare("SELECT name, roll_no FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student details not found.");
}

// Subject-wise attendance summary
$stmt = $conn->prepare("
    SELECT
        sub.id,
        sub.subject_name,
        COUNT(a.id) AS total,
        COALESCE(SUM(a.status = 'Present'), 0) AS present,
        COALESCE(SUM(a.status = 'Absent'), 0) AS absent
    FROM subjects sub
    LEFT JOIN attendance a
        ON a.subject_id = sub.id
        AND a.student_id = ?
    GROUP BY sub.id, sub.subject_name
    ORDER BY sub.subject_name
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$subjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Date-wise attendance
$stmt = $conn->prepare("
    SELECT
        sub.id AS subject_id,
        a.attendance_date,
        a.status
    FROM attendance a
    JOIN subjects sub ON sub.id = a.subject_id
    WHERE a.student_id = ?
    ORDER BY a.attendance_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Group records by subject
$attendance = [];

foreach ($records as $record) {
    $attendance[$record['subject_id']][] = $record;
}

// Overall totals
$totalClasses = 0;
$totalPresent = 0;
$totalAbsent = 0;

foreach ($subjects as $subject) {
    $totalClasses += $subject['total'];
    $totalPresent += $subject['present'];
    $totalAbsent += $subject['absent'];
}

$percentage = $totalClasses > 0
    ? round(($totalPresent / $totalClasses) * 100, 2)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

header {
    background: #071a35;
    color: white;
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header a {
    background: #dc2626;
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 5px;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
}

.welcome {
    margin-bottom: 30px;
}

.welcome h1 {
    margin-bottom: 10px;
}

.details, .attendance-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.details {
    line-height: 2;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.card {
    background: white;
    padding: 25px 20px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.card h3 {
    color: #64748b;
    margin-bottom: 15px;
}

.card h1 {
    color: #123d70;
    font-size: 32px;
}

.attendance-section h2 {
    margin-bottom: 20px;
}

.attendance-section h3 {
    margin: 20px 0 12px;
    color: #123d70;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #123d70;
    color: white;
}

.present {
    color: #15803d;
    font-weight: bold;
}

.absent {
    color: #dc2626;
    font-weight: bold;
}

.empty {
    color: #64748b;
    padding: 15px;
}

footer {
    background: #071a35;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 50px;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
        gap: 15px;
    }

    .attendance-section {
        overflow-x: auto;
    }

    table {
        min-width: 400px;
    }
}
</style>
</head>

<body>

<header>
    <h2>Student Dashboard</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?= htmlspecialchars($student['name']) ?>!</h1>
        <p>Check your subject-wise attendance details here.</p>
    </div>

    <div class="details">
        <h2>Student Details</h2>
        <p><b>Name:</b> <?= htmlspecialchars($student['name']) ?></p>
        <p><b>Roll Number:</b> <?= htmlspecialchars($student['roll_no']) ?></p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Classes</h3>
            <h1><?= $totalClasses ?></h1>
        </div>

        <div class="card">
            <h3>Present</h3>
            <h1><?= $totalPresent ?></h1>
        </div>

        <div class="card">
            <h3>Absent</h3>
            <h1><?= $totalAbsent ?></h1>
        </div>

        <div class="card">
            <h3>Attendance</h3>
            <h1><?= $percentage ?>%</h1>
        </div>

    </div>

    <?php foreach ($subjects as $subject): ?>

        <div class="attendance-section">

            <h2>
                <?= htmlspecialchars($subject['subject_name']) ?>
                Attendance
            </h2>

            <p><b>Total Classes:</b> <?= $subject['total'] ?></p>
            <p><b>Present:</b> <?= $subject['present'] ?></p>
            <p><b>Absent:</b> <?= $subject['absent'] ?></p>

            <?php
            $subjectPercentage = $subject['total'] > 0
                ? round(($subject['present'] / $subject['total']) * 100, 2)
                : 0;
            ?>

            <p><b>Attendance:</b> <?= $subjectPercentage ?>%</p>

            <h3>Date-wise Attendance</h3>

            <table>
                <tr>
                    <th>S.No.</th>
                    <th>Attendance Date</th>
                    <th>Status</th>
                </tr>

                <?php if (!empty($attendance[$subject['id']])): ?>

                    <?php foreach ($attendance[$subject['id']] as $index => $record): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?= date("d-m-Y", strtotime($record['attendance_date'])) ?>
                            </td>
                            <td class="<?= strtolower($record['status']) ?>">
                                <?= htmlspecialchars($record['status']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="empty">
                            No attendance records available.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

    <?php endforeach; ?>

</div>

<footer>
    Student Attendance System
</footer>

</body>
</html>
