<?php

include 'db.php';
include 'check_login.php';
include 'functions.php';

$customer = null;
$error    = "";

if (isset($_GET['id'])) {

    $error = check_number($_GET['id'], 1, 999999);

    if ($error == "") {

        $stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($result);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Find Customer by ID</h2>

<form method="GET">
    <input type="text" name="id" placeholder="Enter ID">
    <button type="submit">Search</button>
</form>

<p class="error"><?php echo $error; ?></p>

<?php if ($customer) { ?>

<table>
    <tr><th>ID</th>      <td><?php echo $customer['id']; ?></td></tr>
    <tr><th>Name</th>    <td><?php echo $customer['name']; ?></td></tr>
    <tr><th>Email</th>   <td><?php echo $customer['email']; ?></td></tr>
    <tr><th>Phone</th>   <td><?php echo $customer['phone']; ?></td></tr>
    <tr><th>City</th>    <td><?php echo $customer['city']; ?></td></tr>
    <tr><th>Salary</th>  <td><?php echo $customer['salary']; ?></td></tr>
    <tr><th>Balance</th> <td><?php echo $customer['balance']; ?></td></tr>
</table>

<?php } elseif (isset($_GET['id'])) { ?>

<p>No customer with this ID</p>

<?php } ?>

</body>
</html>