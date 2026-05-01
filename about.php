<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>About</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background: #f5f6fa; }

.section {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    margin-top: 50px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Smart Order System</span>

    <div>
        <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
        <a href="developers.php" class="btn btn-warning btn-sm">Developers</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="section">

        <h3>About the System</h3>

        <p>
            The <strong>Smart Order System</strong> is a web-based application designed
            to manage customers and their orders efficiently and effectively.
        </p>

        <hr>

        <h5>Features:</h5>
        <ul>
            <li>Add, edit, and delete customers</li>
            <li>Manage customer orders</li>
            <li>Generate reports using customer and order data</li>
            <li>User authentication system</li>
        </ul>

        <hr>

        <h5>Purpose:</h5>
        <p>
            This system helps organize data, improve workflow, and make it easier
            to track transactions between customers and products.
        </p>

    </div>
</div>

</body>
</html>