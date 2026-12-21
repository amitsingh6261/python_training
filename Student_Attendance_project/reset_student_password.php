
<?php
include 'db.php';

// Set new password for all students
$password = password_hash("student123", PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE role = 'student'"
);

$stmt->bind_param("s", $password);

if ($stmt->execute()) {
    echo "All student passwords reset successfully!";
    echo "<br>New Password: student123";
} else {
    echo "Error resetting passwords!";
}

$stmt->close();
$conn->close();
?>
