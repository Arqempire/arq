<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }
        header {
            background: #007bff;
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
    <h2>Admin Dashboard</h2>
</header>

<nav>
    <a href="admin.php">Home</a>
    <a href="#">Manage Users</a>
    <a href="#">View Reports</a>
    <a href="#">Settings</a>
</nav>

<div class="container">
    <div class="box">
        <h3>Welcome, Admin!</h3>
        <p>You can manage system settings and users from here.</p>
    </div>

    <form action="logout.php">
        <button class="logout">Logout</button>
    </form>
</div>

</body>
</html>
