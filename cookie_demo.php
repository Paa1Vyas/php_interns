<html>
    <head>
        <title>Login Demo</title>
    </head>
    <body>
        <?php
        require 'db/conn.php';
        if($_POST){
            session_start();
            $email = $_POST['email'];
            $password = $_POST['password'];

            $query = "SELECT * FROM users WHERE email='$email'";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result)>0){
                if($row = mysqli_fetch_assoc($result)){
                    if(password_verify($password, $row['password'])){
                        echo "<p>Login Successful</p>";
                        $_SESSION['user_id'] = $row['id'];
                        setCookie('user_name', $row['name'], time() + (86400 * 30), "/"); // 86400 = 1 day
                        print_r($_COOKIE);
                        print_r($_SESSION);
                        header("Location: dashboard.php");
                    }

                    else{
                        echo "<p>Invalid email or password</p>";
                    }
                }

            }
            else{
                echo "<p>Invalid email or password</p>";
            }

             
        }
        ?>
        <form action="" method="POST">
            <label>Email</label>
            <input name="email" type="email"><br>
            <label>Password</label>
            <input name="password" type="password"><br>
            <input type="submit" value="Login">
        </form>
        
</body>
</html>