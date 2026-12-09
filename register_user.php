<html>
    <head><title>Register User</title></head>
     <script src='http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js'>
        </script>

    <body>
        <h1>Register User</h1>
        <form action="user_backend.php" method="POST">
            <label>Name</label>
            <input name="name" type="text"><br/>
            <label>Email</label>
            <input name="email" type="email"><br/>
            <label>City</label>
            <input name='city'><br/>
            <label>Address</label>
            <textarea name="address"></textarea><br/>
            <label>Password</label>
            <input id="password" name="password" type="password"><br/>
            <label id="pass_status"></label><br/>
            <button type="submit">Register</button>
        </form>

        <script>
            $(document).ready(function(){
                $("#password").keydown(function(){
                    const password = $("#password").val();
                    if(password.length < 5 ){
                       $("#pass_status").text("Password must be at least 5 characters long");
                    }
                    else if(password.length < 10){
                        $("#pass_status").text("Medium password");
                    }
                    else if(password.length > 10){
                        $("#pass_status").text("Strong password");
                    }
                    else{
                        $("#pass_status").text("");
                    }
                })
            });
        </script>
    </body>