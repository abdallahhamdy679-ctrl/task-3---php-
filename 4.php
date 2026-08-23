<?php

include 'db.php';
include 'check_login.php';

$sql = "SELECT products.name,
               SUM(order_items.quantity) AS pieces,
               SUM(order_items.quantity * products.price) AS revenue
        FROM products
        JOIN order_items ON products.id = order_items.product_id
        GROUP BY products.id
        ORDER BY pieces DESC";

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Best Selling Products</h2>

<table>
    <tr>
        <th>Product</th>
        <th>Pieces Sold</th>
        <th>Revenue</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['pieces']; ?></td>
        <td><?php echo number_format($row['revenue'], 2); ?> EGP</td>
    </tr>

    <?php } ?>
</table>

</body>
</html>