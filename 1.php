<?php

include 'db.php';
include 'check_login.php';


$sql    = "SELECT * FROM customers WHERE salary > 20000 ORDER BY salary DESC";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Customers with salary > 20,000</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>City</th>
        <th>Salary</th>
        <th>Balance</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['city']; ?></td>
        <td><?php echo $row['salary']; ?></td>
        <td><?php echo $row['balance']; ?></td>
    </tr>

    <?php } ?>
</table>

</body>
</html>