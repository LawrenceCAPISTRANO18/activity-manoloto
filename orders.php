<?php
include "auth_check.php";
include "Database.php";

$db = (new Database())->connect();

$customers = $db->query("SELECT * FROM customers");

if(isset($_POST['add'])){
    $db->query("INSERT INTO orders(customer_id,product,created_by)
    VALUES('{$_POST['customer']}','{$_POST['product']}','{$_SESSION['user_id']}')");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>Orders</h2>

<form method="POST">
<select name="customer">
<?php while($c = $customers->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
<?php endwhile; ?>
</select>

<input name="product" placeholder="Product">
<button name="add" class="btn btn-success">Add</button>
</form>

</body>
</html>