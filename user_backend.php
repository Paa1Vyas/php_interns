<?php
include 'db/conn.php';
if($_POST){
    print_r($_POST);
    $name = $_POST['name'] ? $_POST['name'] : '';
    $email = $_POST['email'] ? $_POST['email'] : '';
    $city = $_POST['city'] ? $_POST['city'] : '';
    $address = $_POST['address'] ? $_POST['address'] : '';
    $password = $_POST['password'] ? $_POST['password'] : '';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, city, address, password) VALUES ('$name', '$email', '$city', '$address', '$hashed_password')";
    if(mysqli_query($conn, $sql)){
        echo "User registered successfully";
        header("Location:dashboard.php");
    }
    else{
        echo mysqli_error($conn);
    }



}
?>