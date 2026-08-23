<?php

include 'db.php';
include 'check_login.php';
include 'functions.php';

$result = null;
$error  = "";

if (isset($_GET['number'])) {

    $error = check_number($_GET['number'], 100, 5000);

    if ($error == "") {

        $stmt = mysqli_prepare($conn,
            "SELECT products.name, SUM(order_items.quantity) AS pieces
             FROM products
             JOIN order_items ON products.id = order_items.product_id
             GROUP BY products.id
             HAVING SUM(order_items.quantity) > ?
             ORDER BY pieces DESC");

        mysqli_stmt_bind_param($stmt, "i", $_GET['number']);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>8</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Products with total pieces more than a number</h2>

<form method="GET">
    <input type="number" name="number" min="100" max="5000" placeholder="100 - 5000">
    <button type="submit">Search</button>
</form>

<p class="error"><?php echo $error; ?></p>

<?php if ($result) { ?>

<table>
    <tr>
        <th>Product</th>
        <th>Total Pieces</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['pieces']; ?></td>
    </tr>

    <?php } ?>
</table>

<?php } ?>

</body>
</html>