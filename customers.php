<?php
include "auth_check.php";
include "Database.php";

$db = (new Database())->connect();

if(isset($_POST['add'])){
    $db->query("INSERT INTO customers(name,email)
    VALUES('{$_POST['name']}','{$_POST['email']}')");
}

$data = $db->query("SELECT * FROM customers");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>Customers</h2>

<form method="POST" class="card p-3 mb-3">
<input name="name" class="form-control" placeholder="Customer Name">
<input name="email" class="form-control" placeholder="Email">
<button name="add" class="btn btn-primary w-100">Add Customer</button>
</form>

<table class="table mt-3">
<tr><th>ID</th><th>Name</th><th>Email</th></tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>