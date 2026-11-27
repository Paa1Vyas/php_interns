<?php
require_once './db/conn.php';
?>
<html>
    <head>
        <title>First PHP Program</title>
    </head>
    <body>
        <?php 
        echo "Hello World!";  
        // $name = "John Doe"; 
        // echo "<br>My name is $name"; 

        ?>
        <form action="check_age.php" method="post">
            <label for="age">Enter your age:</label>
            <input type="number" id="age" name="age">
            <input type="submit" value="Submit">
        </form


</body>
</html>