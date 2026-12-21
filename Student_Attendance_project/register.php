
<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $roll_no = trim($_POST['roll_no']);
    $name = trim($_POST['name']);
    $class = trim($_POST['class']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {

        // Check duplicate roll number
        $check = $conn->prepare(
            "SELECT id FROM students WHERE roll_no = ?"
        );
        $check->bind_param("s", $roll_no);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $message = "Roll number already registered!";
        } else {

            $conn->begin_transaction();

            try {
                // Insert student details
                $stmt = $conn->prepare(
                    "INSERT INTO students (roll_no, name, class)
                     VALUES (?, ?, ?)"
                );
                $stmt->bind_param("sss", $roll_no, $name, $class);
                $stmt->execute();

                $student_id = $conn->insert_id;

                // Create student login account
                $username = $roll_no;
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $user = $conn->prepare(
                    "INSERT INTO users
                    (username, password, role, student_id)
                    VALUES (?, ?, 'student', ?)"
                );

                $user->bind_param(
                    "ssi",
                    $username,
                    $hashed_password,
                    $student_id
                );

                $user->execute();

                $conn->commit();

                $message = "Registration successful! You can now login.";

            } catch (Exception $e) {
                $conn->rollback();
                $message = "Registration failed. Please try again.";
            }
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Student Registration</h1>
    <p>Create your student account</p>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Roll Number</label>
        <input type="text" name="roll_no" required>

        <label>Student Name</label>
        <input type="text" name="name" required>

        <label>Class</label>
        <input type="text" name="class" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <p>Already registered? <a href="login.php?role=student">Login</a></p>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
