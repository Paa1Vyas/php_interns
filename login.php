<html>
    <head><title>Login Form</title></head>
    <body>
        <?php
        include './db/conn.php';

        
        ?>
        <h1>Login Form</h1>
        <form action="login_check.php" method="POST">
            <label>Email</label>
            <input value="" name="email" type="email"><br>
            <label>Password</label>
            <input value="" name="password" type="password"><br>
            <button type="submit">Submit Data</button>
        </form>
    </body>
</html>
