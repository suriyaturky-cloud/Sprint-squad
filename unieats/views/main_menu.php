<?php
session_start();

if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniEats Main Menu</title>
</head>
<body>
    <h2>Welcome to UniEats, <?php echo $_SESSION['name']; ?>!</h2>

    <h3>Main Menu</h3>
    <ul>
        <li><a href="#">User Management</a></li>
        <li><a href="#">Menu Management</a></li>
        <li><a href="#">Cart Management</a></li>
        <li><a href="#">Order and Payment</a></li>
        <li><a href="#">Admin Dashboard</a></li>
    </ul>

    <a href="../controllers/logout.php">Logout</a>
</body>
</html>