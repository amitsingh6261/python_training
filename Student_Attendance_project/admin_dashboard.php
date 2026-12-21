
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>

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
            color: white;
            text-decoration: none;
            background: #dc2626;
            padding: 10px 18px;
            border-radius: 5px;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 45px auto;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .card p {
            color: #64748b;
            margin-bottom: 20px;
        }

        .card a {
            display: block;
            background: #123d70;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 5px;
        }

        .card a:hover {
            background: #071a35;
        }

        footer {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            background: #071a35;
            color: white;
        }
    </style>
</head>

<body>

<header>
    <h2>Teacher Dashboard</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Manage students and their attendance from here.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h2>Add Student</h2>
            <p>Add new student records.</p>
            <a href="add_student.php">Open</a>
        </div>

        <div class="card">
            <h2>View Students</h2>
            <p>View student details and attendance.</p>
            <a href="students.php">Open</a>
        </div>

        <div class="card">
            <h2>Mark Attendance</h2>
            <p>Mark daily student attendance.</p>
            <a href="attendance.php">Open</a>
        </div>

        <div class="card">
            <h2>Attendance Report</h2>
            <p>Check student attendance reports.</p>
            <a href="report.php">Open</a>
        </div>

        <div class="card">
            <h2>Export XML</h2>
            <p>Export attendance records into XML.</p>
            <a href="export_xml.php">Open</a>
        </div>

    </div>

</div>

<footer>
    Student Attendance System
</footer>

</body>
</html>
