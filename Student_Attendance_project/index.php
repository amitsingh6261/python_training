
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(rgba(10, 25, 47, 0.78), rgba(10, 25, 47, 0.78)),
                url('https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1800&q=85');
            background-size: cover;
            background-position: center;
            color: white;
        }

        header {
            background: #071a35;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 23px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: bold;
        }

        .main {
            text-align: center;
            padding: 65px 20px;
        }

        .main h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .main p {
            font-size: 17px;
            margin-bottom: 35px;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            color: #172b4d;
            width: 320px;
            padding: 35px 25px;
            border-radius: 12px;
        }

        .card h2 {
            margin-bottom: 15px;
        }

        .card p {
            color: #555;
            margin-bottom: 25px;
        }

        .btn {
            display: block;
            background: #123d70;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-top: 12px;
            border-radius: 6px;
        }

        .btn:hover {
            background: #0b2749;
        }

        footer {
            text-align: center;
            background: #071a35;
            padding: 18px;
            margin-top: 40px;
        }

        @media(max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            .main h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Student Attendance System</h2>

    <nav>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<div class="main">

    <h1>Welcome to Student Attendance System</h1>
    <p>Manage student records and attendance easily.</p>

    <div class="cards">

        <div class="card">
            <h2>Teacher Portal</h2>
            <p>Teacher can manage students and attendance.</p>

            <a class="btn" href="login.php?role=admin">
                Teacher Login
            </a>

            <a class="btn" href="teacher_register.php">
                Teacher Register
            </a>
        </div>

        <div class="card">
            <h2>Student Portal</h2>
            <p>Students can view their attendance details.</p>

            <a class="btn" href="login.php?role=student">
                Student Login
            </a>

            <a class="btn" href="register.php">
                Student Register
            </a>
        </div>

    </div>

</div>

<footer>
    <p>© 2026 Student Attendance System | All Rights Reserved</p>
</footer>

</body>
</html>
