<?php
include "./db/conn.php";
if($_POST){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $role = 'user';
    $sql = "INSERT INTO users (name, city, address, password, role) VALUES ('$name', '$city', '$address', '$password', '$role')";
    if(mysqli_query($conn, $sql)){
        echo "New record created successfully";
    } else{
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
else{
    echo "No data received";
}
?>