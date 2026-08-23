<?php

include 'db.php';
include 'check_login.php';

$sql = "SELECT e.name AS employee, m.name AS manager
        FROM employees e
        LEFT JOIN employees m ON e.manager_id = m.id
        ORDER BY e.id";

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<h2>Each employee with his manager</h2>

<table>
    <tr>
        <th>Employee</th>
        <th>Manager</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['employee']; ?></td>
        <td>
            <?php
            if ($row['manager'] == null) {
                echo "No Manager";
            } else {
                echo $row['manager'];
            }
            ?>
        </td>
    </tr>

    <?php } ?>
</table>

</body>
</html>