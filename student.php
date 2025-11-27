<?php
//     Optional: Student login check
//     session_start();
//     if(!isset($_SESSION['student'])) {
//         header("Location: login.php");
//         exit();
//     }
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }
        header {
            background: #b7b514ff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            background: #222;
            padding: 10px;
        }
        nav a {
            color: #ddd;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            color: #fff;
        }
        .container {
            padding: 20px;
        }
        .box {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .logout {
            background: red;
            padding: 8px 12px;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }
    </style>

</head>
<body>

<header>
    <h2>Student Dashboard</h2>
</header>

<nav>
    <a href="student.php">Home</a>
    <a href="#">View Notes</a>
    <a href="#">Assignments</a>
    <a href="#">Profile</a>
</nav>

<div class="container">
    <div class="box">
        <h3>Welcome, Student! 🎓</h3>
        <p>Access notes, assignments, and your profile here.</p>
    </div>

    <form action="logout.php">
        <button class="logout">Logout</button>
    </form>
</div>


</body>
</html>
