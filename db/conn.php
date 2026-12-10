<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
$database = 'internship';
$localhost = 'localhost';
$username = 'root';
$password = '';
$conn = mysqli_connect($localhost,$username,$password,$database);
if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}
else{
    //echo "Connection successful";
}
// try {
//     $connect = new PDO("mysql:host=$localhost;dbname=$database;charset=utf8mb4", $username, $password);
//     $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     $connect->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
//     $connect->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
// } catch (PDOException $e) {
//     echo "Error : " . $e->getMessage() . "<br/>";
//     die();
// }
?>