<?php
include "Database.php";

$db = (new Database())->connect();

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Check if username already exists
    $check = $db->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "Username already exists!";
    } else {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("INSERT INTO users(username,password) VALUES(?,?)");
        $stmt->bind_param("ss", $username, $hashed);

        if($stmt->execute()){
            // Redirect to login after success
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">Create Account</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
<input name="username" class="form-control" placeholder="Username" required>
<input type="password" name="password" class="form-control" placeholder="Password" required>
<button name="register" class="btn btn-success w-100">Register</button>
</form>

<div class="text-center mt-2">
<a href="login.php">Back to Login</a>
</div>

</div>

</body>
</html>