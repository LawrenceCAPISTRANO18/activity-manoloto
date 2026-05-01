<?php
include "auth_check.php";
include "Database.php";

$db = (new Database())->connect();

$data = $db->query("
SELECT orders.id, customers.name AS customer, orders.product, users.username
FROM orders
JOIN customers ON orders.customer_id = customers.id
JOIN users ON orders.created_by = users.id
");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>Order Report</h2>

<table class="table">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Product</th>
<th>Created By</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['customer'] ?></td>
<td><?= $row['product'] ?></td>
<td><?= $row['username'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>