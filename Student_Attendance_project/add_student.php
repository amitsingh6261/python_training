
<?php
session_start();

// Teacher login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

include 'db.php';

$message = "";
$messageType = "";

if (isset($_POST['submit'])) {

    $roll = trim($_POST['roll_no']);
    $name = trim($_POST['name']);
    $class = trim($_POST['class']);

    $username = $roll;
    $defaultPassword = password_hash("student123", PASSWORD_DEFAULT);

    try {

        $conn->begin_transaction();

        // Add student details
        $stmt = $conn->prepare(
            "INSERT INTO students (roll_no, name, class)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $roll, $name, $class);
        $stmt->execute();

        $student_id = $conn->insert_id;
        $stmt->close();

        // Create student login account
        $user = $conn->prepare(
            "INSERT INTO users (username, password, role, student_id)
             VALUES (?, ?, 'student', ?)"
        );

        $user->bind_param("ssi", $username, $defaultPassword, $student_id);
        $user->execute();
        $user->close();

        $conn->commit();

        $message = "Student and Login Account Created Successfully!";
        $messageType = "success";

    } catch (mysqli_sql_exception $e) {

        $conn->rollback();

        if ($e->getCode() == 1062) {
            $message = "Error: Roll Number or Username Already Exists!";
        } else {
            $message = "Error: " . $e->getMessage();
        }

        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Add Student Details</h1>

    <?php if ($message != "") { ?>
        <p class="<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" onsubmit="return validateStudentForm()">

        <input type="text" name="roll_no"
               placeholder="Enter Roll Number" required>

        <br><br>

        <input type="text" name="name"
               placeholder="Enter Student Name" required>

        <br><br>

        <input type="text" name="class"
               placeholder="Enter Class" required>

        <br><br>

        <button type="submit" name="submit">Add Student</button>

    </form>

    <br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</div>

<script src="script.js"></script>

</body>
</html>
