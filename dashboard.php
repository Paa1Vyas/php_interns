<?php
session_start();
$name = $_SESSION['user_name'] ?? '';
$role = $_SESSION['user_role'] ?? '';
?>
<html>
    <head>
        <title>Dashboard</title>
    </head>
    <body>
        <h3>Welcome, <?= $name ?> (<?= $role ?>)</h3>
        <button><a href="logout.php">Logout</a></button>
        <br><br>
        <a href="addproduct.php">Add Product</a>
    </body>