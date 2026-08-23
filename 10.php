<?php

include 'db.php';
include 'check_login.php';
include 'functions.php';

$product = null;
$times   = 0;
$orders  = [];
$buyers  = null;
$error   = "";

if (isset($_GET['id'])) {

    $error = check_number($_GET['id'], 1, 999999);

    if ($error == "") {

        // 1) اسم المنتج
        $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
        mysqli_stmt_execute($stmt);
        $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($product) {

            // 2) عدد المرات اللي اتباع فيها
            $stmt = mysqli_prepare($conn,
                "SELECT COUNT(DISTINCT order_id) AS times
                 FROM order_items
                 WHERE product_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
            mysqli_stmt_execute($stmt);
            $times = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['times'];

            // 3) أرقام الأوردرات
            $stmt = mysqli_prepare($conn,
                "SELECT order_id FROM order_items
                 WHERE product_id = ?
                 ORDER BY order_id");
            mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            while ($row = mysqli_fetch_assoc($result)) {
                $orders[] = $row['order_id'];
            }

            // 4) المشترين من الأغنى للأفقر
            $stmt = mysqli_prepare($conn,
                "SELECT DISTINCT customers.name, customers.balance
                 FROM customers
                 JOIN orders      ON customers.id  = orders.customer_id
                 JOIN order_items ON orders.id     = order_items.order_id
                 WHERE order_items.product_id = ?
                 ORDER BY customers.balance DESC");
            mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
            mysqli_stmt_execute($stmt);
            $buyers = mysqli_stmt_get_result($stmt);
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>10</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Product report</h2>

<form method="GET">
    <input type="text" name="id" placeholder="Enter product ID">
    <button type="submit">Search</button>
</form>

<p class="error"><?php echo $error; ?></p>

<?php if ($product) { ?>

<h3><?php echo $product['name']; ?></h3>

<p>Sold <b><?php echo $times; ?></b> times</p>

<p>Orders: <b><?php echo implode(", ", $orders); ?></b></p>

<table>
    <tr>
        <th>#</th>
        <th>Customer</th>
        <th>Balance</th>
    </tr>

    <?php $i = 1; ?>
    <?php while ($row = mysqli_fetch_assoc($buyers)) { ?>

    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo number_format($row['balance']); ?> EGP</td>
    </tr>

    <?php $i++; ?>
    <?php } ?>
</table>

<?php } elseif (isset($_GET['id'])) { ?>

<p>No product with this ID</p>

<?php } ?>

</body>
</html>