
<?php
include 'db.php';

$username = "admin";
$new_password = "admin123";
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Check whether admin exists
$check = $conn->prepare(
    "SELECT id FROM users WHERE username = ? AND role = 'admin'"
);

$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    die("ERROR: Admin user not found in student_attendance database.");
}

// Reset password
$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE username = ? AND role = 'admin'"
);

$stmt->bind_param("ss", $hashed_password, $username);

if (!$stmt->execute()) {
    die("SQL ERROR: " . $stmt->error);
}

// Verify new password
$verify = $conn->prepare(
    "SELECT password FROM users WHERE username = ? AND role = 'admin'"
);

$verify->bind_param("s", $username);
$verify->execute();
$data = $verify->get_result()->fetch_assoc();

if ($data && password_verify($new_password, $data['password'])) {
    echo "SUCCESS: Admin password reset successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123";
} else {
    echo "ERROR: Password verification failed.";
}

$check->close();
$stmt->close();
$verify->close();
$conn->close();
?>
