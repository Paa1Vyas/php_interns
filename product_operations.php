<?php
include_once './db/conn.php';
if($_GET && $_GET['action']){
    $action = $_GET['action'];
    $id = $_GET['id'];
    // 26/11/2026 - PV - I added Soft Delete and Permanent Delete Functionality for Products  
    if($action == 'delete'){
        $sql = "UPDATE products SET deleted = 1 WHERE id = ?";
        $stmt = $connect->prepare($sql);
        $stmt = $stmt->execute([$id]);
        if($stmt){
            header("Location:products.php?message=Product Deleted Successfully");
        }
        else{
            echo "Error deleting product: ".implode(", ", $stmt->errorInfo());
        }
    }
    else if($action == 'perdelete'){
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $connect->prepare($sql);
        $stmt = $stmt->execute([$id]);
        if($stmt){
            header("Location:products.php?message=Product Deleted Successfully");
        }
        else{
            echo "Error deleting product: ".implode(", ", $stmt->errorInfo());
        }
    }
}
if($_POST){
    $name = $_POST['name']??'';
    $description = $_POST['description']??'';
    $quantity = $_POST['quantity']??0;
    $id = isset($_POST['id'])?$_POST['id']:'';

    if(isset($id) && $id>0){
        //  print_r($_POST);
        // echo "ID IS THERE".$id."<br/>";
        // print_r($_POST);
        // echo $_POST['id'];
        // echo $id;
        $sql = "UPDATE products SET name=?,description=?,quantity=? WHERE id=?";
        $stmt = $connect->prepare($sql);
        if($stmt->execute([$name,$description,$quantity,$id])){
            echo "Product Updated Successfullu";
            header("Location:products.php?message=Product Updated Successfully");
        }
        else{
            echo "Error adding product: ".implode(", ", $stmt->errorInfo());
        }
    }
    else{
        echo "NO ID";
        
        $sql = "INSERT INTO products(name,description,quantity) VALUES(?, ?, ?)";
        $stmt = $connect->prepare($sql);
        if($stmt->execute([$name, $description, $quantity])){
            echo "Product added successfully";
            header("Location: addproduct.php?message=Product added successfully");
        }
        else{
            echo "Error adding product: ".implode(", ", $stmt->errorInfo());
        }
    }

    // print_r($_POST);
    

    
    
}
else {
    echo "Please submit the form";
}
?>