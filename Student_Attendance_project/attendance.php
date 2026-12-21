
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

include 'db.php';

$message = "";
$type = "";

$selectedSubject = $_POST['subject_id'] ?? $_GET['subject_id'] ?? '';
$selectedDate = $_POST['attendance_date'] ?? $_GET['attendance_date'] ?? date('Y-m-d');

// Get subjects and students
$subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name");
$studentList = $conn->query("SELECT id, roll_no, name FROM students ORDER BY roll_no")
                     ->fetch_all(MYSQLI_ASSOC);

$validStudents = array_fill_keys(array_map('intval', array_column($studentList, 'id')), true);

// Save attendance
if (isset($_POST['submit'])) {
    $subject_id = (int)$selectedSubject;
    $date = $selectedDate;
    $statuses = $_POST['status'] ?? [];

    $checkSubject = $conn->prepare("SELECT id FROM subjects WHERE id = ?");
    $checkSubject->bind_param("i", $subject_id);
    $checkSubject->execute();
    $validSubject = $checkSubject->get_result()->num_rows > 0;
    $checkSubject->close();

    if (!$validSubject || !$date || !$statuses) {
        $message = "Please select subject, date and attendance!";
        $type = "error";
    } else {
        try {
            $conn->begin_transaction();

            $find = $conn->prepare(
                "SELECT id FROM attendance
                 WHERE student_id=? AND subject_id=? AND attendance_date=?"
            );

            $update = $conn->prepare("UPDATE attendance SET status=? WHERE id=?");

            $insert = $conn->prepare(
                "INSERT INTO attendance (student_id, subject_id, attendance_date, status)
                 VALUES (?, ?, ?, ?)"
            );

            $success = 0;

            foreach ($statuses as $studentId => $status) {
                $studentId = (int)$studentId;

                if (!isset($validStudents[$studentId]) ||
                    !in_array($status, ['Present', 'Absent'], true)) {
                    continue;
                }

                $find->bind_param("iis", $studentId, $subject_id, $date);
                $find->execute();
                $row = $find->get_result()->fetch_assoc();

                if ($row) {
                    $update->bind_param("si", $status, $row['id']);
                    $update->execute();
                } else {
                    $insert->bind_param("iiss", $studentId, $subject_id, $date, $status);
                    $insert->execute();
                }

                $success++;
            }

            $conn->commit();

            $message = "$success students attendance saved successfully!";
            $type = "success";

            $find->close();
            $update->close();
            $insert->close();

        } catch (Throwable $e) {
            $conn->rollback();
            $message = "Attendance could not be saved!";
            $type = "error";
        }
    }
}

// Load saved attendance
$savedAttendance = [];

if ($selectedSubject && $selectedDate) {
    $stmt = $conn->prepare(
        "SELECT student_id, status FROM attendance
         WHERE subject_id=? AND attendance_date=?"
    );

    $stmt->bind_param("is", $selectedSubject, $selectedDate);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $savedAttendance[$row['student_id']] = $row['status'];
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Wise Attendance</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .attendance-table th {
            background: #123d70;
            color: white;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .form-section label {
            font-weight: bold;
        }

        .form-section select,
        .form-section input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .status-options {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .status-options input {
            appearance: none;
            width: 21px;
            height: 21px;
            border: 2px solid #999;
            border-radius: 5px;
            cursor: pointer;
            position: relative;
            margin: 0;
        }

        .present input:checked {
            background: #15803d;
            border-color: #15803d;
        }

        .absent input:checked {
            background: #dc2626;
            border-color: #dc2626;
        }

        .status-options input:checked::after {
            content: "";
            position: absolute;
            left: 6px;
            top: 2px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .save-btn, .show-btn {
            background: #123d70;
            color: white;
            padding: 12px 25px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 20px;
        }

        .save-btn:hover, .show-btn:hover {
            background: #071a35;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            .attendance-table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Subject Wise Attendance</h1>

    <?php if ($message): ?>
        <p class="<?= $type ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="GET">
        <div class="form-section">
            <label>Select Subject</label>
            <select name="subject_id" required>
                <option value="">Select Subject</option>

                <?php while ($subject = $subjects->fetch_assoc()): ?>
                    <option value="<?= $subject['id'] ?>"
                        <?= $selectedSubject == $subject['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($subject['subject_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-section">
            <label>Attendance Date</label>
            <input type="date" name="attendance_date"
                   value="<?= htmlspecialchars($selectedDate) ?>" required>
        </div>

        <button class="show-btn">Show Students</button>
    </form>

    <?php if ($selectedSubject): ?>

        <h2>Student Attendance</h2>

        <form method="POST">
            <input type="hidden" name="subject_id"
                   value="<?= htmlspecialchars($selectedSubject) ?>">

            <input type="hidden" name="attendance_date"
                   value="<?= htmlspecialchars($selectedDate) ?>">

            <div class="table-wrapper">
                <table class="attendance-table">
                    <tr>
                        <th>S.No.</th>
                        <th>Roll Number</th>
                        <th>Student Name</th>
                        <th>Present</th>
                        <th>Absent</th>
                    </tr>

                    <?php foreach ($studentList as $i => $student):
                        $id = $student['id'];
                        $status = $savedAttendance[$id] ?? '';
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($student['roll_no']) ?></td>
                        <td><?= htmlspecialchars($student['name']) ?></td>

                        <td>
                            <label class="status-options present">
                                <input type="radio" name="status[<?= $id ?>]"
                                       value="Present"
                                       <?= $status == 'Present' ? 'checked' : '' ?>
                                       required>
                                Present
                            </label>
                        </td>

                        <td>
                            <label class="status-options absent">
                                <input type="radio" name="status[<?= $id ?>]"
                                       value="Absent"
                                       <?= $status == 'Absent' ? 'checked' : '' ?>
                                       required>
                                Absent
                            </label>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <button type="submit" name="submit" class="save-btn">
                Save Attendance
            </button>
        </form>

    <?php endif; ?>

    <br><br>
    <a href="admin_dashboard.php">Back to Teacher Dashboard</a>

</div>
</body>
</html>
