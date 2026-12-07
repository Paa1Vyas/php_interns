<?php
include_once './db/conn.php';
if($_POST){
    if(!isset($_POST['name']) || !isset($_POST['city']) || !isset($_POST['address']) || !isset($_POST['pasword'])){
        echo "Please fill all the fields";
        exit;
    }
    $name = $_POST['name']??'';
    $city = $_POST['city']??'Ahemadabad';
    $address = $_POST['address']??'';
    $password = $_POST['pasword']??'';
    $hashed_password = password_hash($password,PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,address,password) VALUES('$name','$address','$hashed_password')";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    echo "Data inserted successfully";

}
else {
    echo "Please submit the form";
}
?>