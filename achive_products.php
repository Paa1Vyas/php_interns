<html>
    <head>
        <title>Products</title>
    </head>
    <body>
        <?php
        include_once './db/conn.php';
        $sql = "SELECT * FROM products WHERE deleted=1";
        $stmt = $connect->query($sql);
        $products = $stmt->fetchAll();
        if(isset($_GET['message'])){
            echo $_GET['message'];
        }
        ?>
    <table>
        <th>
            Name
        </th>
        <th>
            Description
        </th>
        <th>
            Quantity
        </th>
        <th>Created at</th>
        <th>Updated at</th>
        <th>Action</th>
        <?php
        foreach($products as $product){
            echo "<tr>";
            echo "<td>".$product['name']."</td>";
            echo "<td>".$product['description']."</td>";
            echo "<td>".$product['quantity']."</td>";
            echo "<td>".$product['created_at']."</td>";
            echo "<td>".$product['updated_at']."</td>";
            echo "<td><a href='productdetail.php?id=".$product['id']."'>View Product</a></td>";
            echo "<td><a href='addproduct.php?id=".$product['id']."'>Edit</a></td>";
            echo "<td><a href='product_operations.php?action=perdelete&id=".$product['id']."'>Permanent Delete</a></td>";
            echo "</tr>";

        }
        ?>
</body>
</html>