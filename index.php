<?php
// index.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .navbar {
            background: #0d6efd;
            padding: 15px 40px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 42px;
            color: #333;
        }

        .hero p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }

        .btn {
            background: #0d6efd;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }

        .btn:hover {
            background: #084298;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 30px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            width: 250px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            color: #0d6efd;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #222;
            color: white;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Student System</h2>
        <div>
            <a href="index.php">Home</a>
            <a href="student.php">Register Student</a>
        </div>
    </div>

    <div class="hero">
        <h1>Welcome to Student Management System</h1>
        <p>Manage student registration details easily using PHP and MySQL.</p>
        <a href="student.php" class="btn">Register Student</a>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Student Registration</h3>
            <p>Add new student details using a simple form.</p>
        </div>

        <div class="card">
            <h3>Grade Details</h3>
            <p>Select and manage student grades from Grade 6 to Grade 11.</p>
        </div>

        <div class="card">
            <h3>Database Support</h3>
            <p>Store student records using MySQL database.</p>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Student Management System. All rights reserved.</p>
    </footer>

</body>
</html>