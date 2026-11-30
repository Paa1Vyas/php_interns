<?php
include_once './db/conn.php';
if($_POST){
    $name = $_POST['name']??'';
    $city = $_POST['city']??'Ahemadabad';
    $address = $_POST['address']??'';
    $password = $_POST['pasword']??'';
    $hashed_password = password_hash($password,PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,address,password) VALUES('$name','$address','$hashed_password')";
    if(mysqli_query($conn,$sql)){
        echo "Data inserted successfully";
    }
    else{
        echo "Error inserting data: ".mysqli_error($conn);
    }

}
else {
    echo "Please submit the form";
}
?>