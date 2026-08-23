<?php

include 'db.php';
include 'functions.php';

session_start();

$error = "";

if (isset($_POST['email'])) {

    $error = check_text($_POST['email'], 100);

    if ($error == "") {
        $error = check_text($_POST['password'], 50);
    }

    if ($error == "") {

        $stmt = mysqli_prepare($conn,
            "SELECT * FROM customers WHERE email = ? AND password = ?");
        mysqli_stmt_bind_param($stmt, "ss", $_POST['email'], $_POST['password']);
        mysqli_stmt_execute($stmt);

        $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($customer) {

            $_SESSION['id']   = $customer['id'];
            $_SESSION['name'] = $customer['name'];

            header("Location: index.php");
            exit;

        } else {
            $error = "Wrong email or password";
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
</form>

<p class="error"><?php echo $error; ?></p>

</body>
</html>