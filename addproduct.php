<html>
    <head>
        <title>Add Product</title>
    </head>
    <body>
        <?php
        if(isset($_GET['message'])){
            echo "<p style='color:green'>".$_GET['message']."</p>";
        }
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            require_once './db/conn.php';
            $sql = "SELECT * FROM products WHERE id = ?";
            $stmt = $connect->prepare($sql);
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            $product_description = $product['description'];
            // print_r($product);

        }
        // $_GET['message'] = $_GET['message'] ?? '';
        // if(!empty($_GET['message'])){
        //     echo "<p style='color:green'>".$_GET['message']."</p>";
        // }
        ?>
        <h3>Add Product</h3>
        <?php
        session_start();
        print_r($_SESSION);
        ?>
        <button><a href="logout.php">Logout</a></button>
        <form action="product_operations.php" method="POST">
            <label>Name:</label>
            <input type="text" name="name" value="<?= isset($product['name']) ? $product['name'] : '' ?>" required><br><br>
            <label>Description:</label>
            <textarea name="description" required><?= isset($product_description) ? $product_description : '' ?></textarea><br><br>
            <label>Quantity:</label>
            <input type="number" name="quantity" required value="<?= isset($product['quantity']) ? $product['quantity'] : '' ?>"><br><br>
            <?php
            if(isset($id)){
                echo "<input type='hidden' name='id' value='".$product['id']."'>";
            }
            ?>

            <input type="submit" value="<?=isset($id)?'Update':'Add'?> Product">
        </form>
    </body>
</html>
