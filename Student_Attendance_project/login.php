
<?php
session_start();
include 'db.php';

$error = "";

// Select login type from URL
$selectedRole = $_GET['role'] ?? 'admin';

if (!in_array($selectedRole, ['admin', 'student'])) {
    $selectedRole = 'admin';
}

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare(
        "SELECT id, username, password, role, student_id
         FROM users
         WHERE username = ? AND role = ?
         LIMIT 1"
    );

    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }

    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            if ($role == 'student' && empty($user['student_id'])) {
                $error = "Student account is not linked to a student record.";
            } else {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['student_id'] = $user['student_id'];

                if ($user['role'] == "admin") {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: student_dashboard.php");
                }
                exit;
            }

        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = "Invalid Username or Role!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance System - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">

    <h1>Student Attendance System</h1>
    <p>Welcome Back</p>

    <p>Login to your account</p>

    <?php if ($error != "") { ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Login Type</label>

        <select name="role" required>
            <option value="admin"
                <?php echo $selectedRole == 'admin' ? 'selected' : ''; ?>>
                Teacher
            </option>

            <option value="student"
                <?php echo $selectedRole == 'student' ? 'selected' : ''; ?>>
                Student
            </option>
        </select>

        <label>Username</label>
        <input type="text" name="username" placeholder="Enter Username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <br>
    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
