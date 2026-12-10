<?php
include "./db/conn.php";
session_start();
if(!isset($_SESSION['isloggedin']) || $_SESSION['isloggedin'] !== true){
    header("Location: login.php");
    exit;
}
$sql = "SELECT * FROM users where role='user'";
$result = mysqli_query($conn, $sql);
// print_r($result);
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        JSON_encode($row);
        print_r($row);
    }
}

?>