<html>
    <head>
        <title>Product Details</title>
    </head>
    <body>
        <?php
        include_once './db/conn.php';
        include_once './functions.php';
        $id = $_GET['id'] ?? 0;
        $sql = "SELECT * FROM products WHERE id = :id";
        $params = [
            'id'=>$id
        ];
        $product = fetch_single_data($connect,$sql,$params);
        print_r($product);
        // $stmt = $connect->prepare($sql);
        // $stmt->execute([$id]);
        // $product = $stmt->fetch();
        if($product){
            echo "<h3>Product Details</h3>";
            echo "<p><strong>Name:</strong> ".$product['name']."</p>";
            echo "<p><strong>Description:</strong> ".$product['description']."</p>";
            echo "<p><strong>Quantity:</strong> ".$product['quantity']."</p>";
            echo "<p><strong>Created at:</strong> ".$product['created_at']."</p>";
            echo "<p><strong>Updated at:</strong> ".$product['updated_at']."</p>";
            echo "<p>Export to PDF: <a href='generate_report.php?id=".$product['id']."&redirectto=productdetail.php'>Download PDF</a></p>";
        }
        else{
            echo "<p>Product not found</p>";
        }
        
        ?>
        <button><a href="products.php">Go back</a></button>
    </body>