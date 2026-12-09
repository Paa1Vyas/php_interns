<?php
session_start();
$name = $_COOKIE['user_name'] ?? '';
$id = $_SESSION['user_id'] ?? 0;
?>
<html>
    <head>
        <title>Dashboard</title>
    </head>
    <body>
        <button><a href="logout.php">Logout</a></button>
        <?php
        var_dump($_COOKIE);
        var_dump($_SESSION);
        ?>
        <h3>Welcome, <?= $name ?> (ID: <?= $id ?>)</h3>
        <button><a href="logout.php">Logout</a></button>
        <br><br>
        <a href="addproduct.php">Add Product</a>
    </body>