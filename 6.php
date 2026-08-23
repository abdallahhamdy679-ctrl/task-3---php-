<?php

include 'db.php';
include 'check_login.php';
include 'functions.php';

$result = null;
$error  = "";

if (isset($_GET['name'])) {

    $error = check_text($_GET['name'], 50);

    if ($error == "") {

        $search = "%" . $_GET['name'] . "%";

        $stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE name LIKE ?");
        mysqli_stmt_bind_param($stmt, "s", $search);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Search customers by name</h2>

<form method="GET">
    <input type="text" name="name" placeholder="Enter part of the name">
    <button type="submit">Search</button>
</form>

<p class="error"><?php echo $error; ?></p>

<?php if ($result) { ?>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>City</th>
        <th>Salary</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['city']; ?></td>
        <td><?php echo $row['salary']; ?></td>
    </tr>

    <?php } ?>
</table>

<?php } ?>

</body>
</html>