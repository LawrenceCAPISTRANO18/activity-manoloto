<?php
session_start();
include "Database.php";

$db = (new Database())->connect();

if(isset($_GET['registered'])){
    echo "<div class='alert alert-success'>Registration successful! Please login.</div>";
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
/* ONLY design improvements */
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 40px;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 16px;
    color: #555;
}
</style>

</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">Smart Order Login</h3>
    
<div class="text-center mt-2 mb-3">
    <a href="register.php">Create Account</a>
</div>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

    <!-- Username (added spacing using mb-3) -->
    <input name="username" class="form-control mb-3" placeholder="Username" required>

    <!-- Password with eye icon -->
    <div class="password-wrapper mb-3">
        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
        <span class="toggle-password" onclick="togglePassword()">👁</span>
    </div>

    <button name="login" class="btn btn-primary w-100">Login</button>

</form>

</div>

<script>
function togglePassword() {
    var password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>

</body>
</html>