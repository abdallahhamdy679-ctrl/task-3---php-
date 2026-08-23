<?php

include 'db.php';
include 'check_login.php';

$sql = "SELECT customers.name, COUNT(orders.id) AS total
        FROM customers
        LEFT JOIN orders ON customers.id = orders.customer_id
        GROUP BY customers.id
        ORDER BY total DESC";

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Orders count for each customer</h2>

<table>
    <tr>
        <th>Customer Name</th>
        <th>Orders Count</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['total']; ?></td>
    </tr>

    <?php } ?>
</table>

</body>
</html>