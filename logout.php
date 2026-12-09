<?php
session_start();
session_destroy();
unset($_COOKIE['user_name']);
print_r($_COOKIE);
//header("Location: dashboard.php");
?>