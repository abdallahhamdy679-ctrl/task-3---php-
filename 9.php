<?php

include 'db.php';
include 'check_login.php';

$cities = mysqli_query($conn, "SELECT DISTINCT city FROM customers ORDER BY city");

$customers = null;

if (isset($_GET['city'])) {

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM customers
         WHERE city = ?
         ORDER BY balance DESC
         LIMIT 3");

    mysqli_stmt_bind_param($stmt, "s", $_GET['city']);
    mysqli_stmt_execute($stmt);

    $customers = mysqli_stmt_get_result($stmt);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Richest 3 people in a city</h2>

<form method="GET">
    <select name="city">
        <option value="">Choose a city</option>

        <?php while ($city = mysqli_fetch_assoc($cities)) { ?>

        <option value="<?php echo $city['city']; ?>"
            <?php if (isset($_GET['city']) && $_GET['city'] == $city['city']) echo "selected"; ?>>
            <?php echo $city['city']; ?>
        </option>

        <?php } ?>
    </select>

    <button type="submit">Show</button>
</form>

<?php if ($customers) { ?>

<table>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Balance</th>
    </tr>

    <?php $i = 1; ?>
    <?php while ($row = mysqli_fetch_assoc($customers)) { ?>

    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo number_format($row['balance']); ?> EGP</td>
    </tr>

    <?php $i++; ?>
    <?php } ?>
</table>

<?php } ?>

</body>
</html>