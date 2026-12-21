
<?php
session_start();

// Teacher login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

include 'db.php';

$message = "";

if (isset($_POST['import'])) {

    if (
        isset($_FILES['xml_file']) &&
        $_FILES['xml_file']['error'] === UPLOAD_ERR_OK
    ) {

        $file = $_FILES['xml_file']['tmp_name'];

        libxml_use_internal_errors(true);
        $xml = simplexml_load_file($file);

        if ($xml === false) {

            $message = "Invalid XML file!";

        } else {

            try {

                $conn->begin_transaction();

                $imported = 0;

                foreach ($xml->Student as $student) {

                    $roll_no = trim((string)$student->RollNo);
                    $date = trim((string)$student->Date);
                    $status = trim((string)$student->Status);

                    if (
                        $roll_no === '' ||
                        !DateTime::createFromFormat('!Y-m-d', $date) ||
                        !in_array($status, ['Present', 'Absent'], true)
                    ) {
                        continue;
                    }

                    $check = $conn->prepare(
                        "SELECT id FROM students WHERE roll_no = ?"
                    );

                    $check->bind_param("s", $roll_no);
                    $check->execute();

                    $result = $check->get_result();

                    if ($row = $result->fetch_assoc()) {

                        $student_id = $row['id'];

                        $insert = $conn->prepare(
                            "INSERT INTO attendance
                            (student_id, attendance_date, status)
                            VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE status = VALUES(status)"
                        );

                        $insert->bind_param(
                            "iss",
                            $student_id,
                            $date,
                            $status
                        );

                        $insert->execute();
                        $insert->close();

                        $imported++;
                    }

                    $check->close();
                }

                $conn->commit();

                $message = "XML Attendance Imported Successfully! Records processed: " . $imported;

            } catch (Exception $e) {

                $conn->rollback();
                $message = "Import Error: " . $e->getMessage();
            }
        }

    } else {

        $message = "Please select a valid XML file!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import XML</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Import Attendance XML</h2>

    <br>

    <form method="POST" enctype="multipart/form-data">

        <input type="file" name="xml_file"
               accept=".xml" required>

        <br><br>

        <button type="submit" name="import">
            Import XML
        </button>

    </form>

    <br>

    <p><?php echo htmlspecialchars($message); ?></p>

    <br>

    <a href="admin_dashboard.php">Back to Teacher Dashboard</a>

</div>

</body>
</html>
