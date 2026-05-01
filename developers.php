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
<title>Developers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { 
    background: linear-gradient(to right, #eef2f7, #f8fbff);
    font-family: Arial, sans-serif;
}

/* NAVBAR */
.navbar {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* ROW FIX */
.row {
    justify-content: center;
    gap: 25px;
}

/* CARD DESIGN */
.card {
    width: 100%;
    max-width: 320px;
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    padding: 30px 20px;
    text-align: center;
    background: #fff;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-8px);
}

/* IMAGE STYLE */
.dev-img {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 50%;
    display: block;
    margin: 0 auto 15px auto;
    border: 5px solid #eaeaea;
}

/* TEXT */
h5 {
    margin-top: 10px;
    font-weight: 600;
}

p {
    margin-bottom: 6px;
    color: #555;
}

small {
    color: #777;
    font-size: 13px;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Smart Order System</span>

    <div>
        <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
        <a href="about.php" class="btn btn-info btn-sm">About</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">

<h3 class="mb-4 text-center">Meet the Developers</h3>

<div class="row text-center justify-content-center">

    <!-- Developer 1 -->
    <div class="col-md-4 d-flex justify-content-center">
        <div class="card">
            <img src="images/capis.png" class="dev-img" alt="Developer 1">
            <h5>John Lawrence V. Capistrano</h5>
            <p>Full Stack Developer</p>
            <small>
                Responsible for backend development, database integration,
                and overall system functionality.
            </small>
        </div>
    </div>

    <!-- Developer 2 -->
    <div class="col-md-4 d-flex justify-content-center">
        <div class="card">
            <img src="images/jaru.png" class="dev-img" alt="Developer 2">
            <h5>James Russell D. Marzo</h5>
            <p>Frontend Developer</p>
            <small>
                Focuses on UI/UX design and user experience.
            </small>
        </div>
    </div>

    <!-- Developer 3 -->
    <div class="col-md-4 d-flex justify-content-center">
        <div class="card">
            <img src="images/dhan.png" class="dev-img" alt="Developer 3">
            <h5>Dhan Meynard E. Gigante</h5>
            <p>System Analyst</p>
            <small>
                Handles system planning and requirement analysis.
            </small>
        </div>
    </div>

</div>

</div>

</body>
</html>