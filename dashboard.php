<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "Database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$db = (new Database())->connect();

/* ================= EDIT MODE ================= */
$edit_customer = null;
$edit_order = null;

if(isset($_GET['edit_customer'])){
    $id = $_GET['edit_customer'];
    $edit_customer = $db->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();
}

if(isset($_GET['edit_order'])){
    $id = $_GET['edit_order'];
    $edit_order = $db->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
}

/* ================= DELETE ================= */
if(isset($_GET['delete_customer'])){
    $id = $_GET['delete_customer'];
    $db->query("DELETE FROM customers WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

if(isset($_GET['delete_order'])){
    $id = $_GET['delete_order'];
    $db->query("DELETE FROM orders WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

/* ================= UPDATE ================= */
if(isset($_POST['update_customer'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $db->prepare("UPDATE customers SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['update_order'])){
    $id = $_POST['id'];
    $product = $_POST['product'];

    $stmt = $db->prepare("UPDATE orders SET product=? WHERE id=?");
    $stmt->bind_param("si", $product, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

/* ================= ADD ================= */
if(isset($_POST['add_customer'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $db->prepare("INSERT INTO customers (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
}

if(isset($_POST['add_order'])){
    $customer_id = $_POST['customer_id'];
    $product = $_POST['product'];
    $created_by = $_SESSION['username'];

    $stmt = $db->prepare("INSERT INTO orders (customer_id, product, created_by) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $customer_id, $product, $created_by);
    $stmt->execute();
}

/* ================= FETCH ================= */
$customers = $db->query("SELECT * FROM customers");
$orders = $db->query("SELECT * FROM orders");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background: #f5f6fa; }
.section {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<!-- ✅ UPDATED NAVBAR ONLY -->
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Smart Order System</span>

    <div>
        <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
        <a href="about.php" class="btn btn-info btn-sm">About</a>
        <a href="developers.php" class="btn btn-warning btn-sm">Developers</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

<h3>Dashboard</h3>

<!-- ================= CUSTOMERS ================= -->
<div class="section">
<h5>Customers</h5>

<form method="POST" class="row g-2 mb-3">

    <input type="hidden" name="id" value="<?= $edit_customer['id'] ?? '' ?>">

    <div class="col-md-4">
        <input type="text" name="name" class="form-control"
               value="<?= $edit_customer['name'] ?? '' ?>" placeholder="Name" required>
    </div>

    <div class="col-md-4">
        <input type="email" name="email" class="form-control"
               value="<?= $edit_customer['email'] ?? '' ?>" placeholder="Email" required>
    </div>

    <div class="col-md-4">
        <?php if($edit_customer): ?>
            <button name="update_customer" class="btn btn-warning w-100">Update</button>
        <?php else: ?>
            <button name="add_customer" class="btn btn-primary w-100">Add Customer</button>
        <?php endif; ?>
    </div>

</form>

<table class="table table-bordered">
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Action</th>
</tr>

<?php while($row = $customers->fetch_assoc()): ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td>
        <a href="?edit_customer=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="?delete_customer=<?= $row['id']; ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this customer?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- ================= ORDERS ================= -->
<div class="section">
<h5>Orders</h5>

<form method="POST" class="row g-2 mb-3">

    <input type="hidden" name="id" value="<?= $edit_order['id'] ?? '' ?>">

    <div class="col-md-3">
        <select name="customer_id" class="form-control" required>
            <option value="">Select Customer</option>
            <?php
            $cust = $db->query("SELECT * FROM customers");
            while($c = $cust->fetch_assoc()):
            ?>
                <option value="<?= $c['id']; ?>">
                    <?= $c['name']; ?> (ID: <?= $c['id']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <input type="text" name="product" class="form-control"
               value="<?= $edit_order['product'] ?? '' ?>" placeholder="Product" required>
    </div>

    <div class="col-md-3">
        <?php if($edit_order): ?>
            <button name="update_order" class="btn btn-warning w-100">Update</button>
        <?php else: ?>
            <button name="add_order" class="btn btn-success w-100">Add Order</button>
        <?php endif; ?>
    </div>

</form>

<table class="table table-bordered">
<tr>
    <th>ID</th><th>Customer ID</th><th>Product</th><th>Created By</th><th>Action</th>
</tr>

<?php while($row = $orders->fetch_assoc()): ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['customer_id']; ?></td>
    <td><?= $row['product']; ?></td>
    <td><?= $row['created_by']; ?></td>
    <td>
        <a href="?edit_order=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="?delete_order=<?= $row['id']; ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this order?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- ================= REPORT ================= -->
<div class="section">
<h5>Reports</h5>

<table class="table table-bordered">
<tr>
    <th>Customer Name</th>
    <th>Email</th>
    <th>Product</th>
</tr>

<?php
$report = $db->query("
    SELECT customers.name, customers.email, orders.product
    FROM customers
    INNER JOIN orders ON customers.id = orders.customer_id
");

if($report && $report->num_rows > 0):
while($row = $report->fetch_assoc()):
?>
<tr>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['product']; ?></td>
</tr>
<?php endwhile; else: ?>
<tr>
    <td colspan="3" class="text-center text-danger">
        No matching data found
    </td>
</tr>
<?php endif; ?>

</table>

</div>

</div>

</body>
</html>