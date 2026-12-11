<!DOCTYPE html>
<html>
<head>
    <title>Register User</title>
    <!-- Use HTTPS or your local jquery.min.js path -->
    <script src='http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js'>
        </script>
</head>
<body>
    <h1>Register User</h1>
    <form id="user_form">
        <label>Name</label>
        <input name="name" type="text" id="name" required><br/>
        
        <label>Email</label>
        <input name="email" type="email" id="email" required><br/>
        
        <label>City</label>
        <input name="city" type="text" id="city"><br/>
        
        <label>Address</label>
        <textarea name="address" id="address"></textarea><br/>
        
        <label>Password</label>
        <input id="password" name="password" type="password" required><br/>
        <label id="pass_status"></label><br/>
        
        <button type="submit">Register</button>
    </form>

    <p id="responseBox" style="font-weight: bold;"></p>

    <script>
        $(document).ready(function() {
            // Use 'keyup' so it reads the character you just typed
            $("#password").on("keyup", function() {
                const password = $(this).val();
                if (password.length === 0) {
                    $("#pass_status").text("");
                } else if (password.length < 5) {
                    $("#pass_status").text("Password must be at least 5 characters long");
                } else if (password.length < 10) {
                    $("#pass_status").text("Medium password");
                } else {
                    $("#pass_status").text("Strong password");
                }
            });

            $("#user_form").on("submit", function(e) {
                e.preventDefault(); // Prevent page reload

                $.ajax({
                    url: 'user_backend.php',
                    type: 'POST',
                    dataType: 'json', // Expect JSON back from user_backend.php
                    data: {
                        name: $("#name").val(),
                        email: $("#email").val(),
                        address: $("#address").val(),
                        city: $("#city").val(),
                        password: $("#password").val()
                    },
                    success: function(response) {
                        console.log(response);
                        // $('#responseBox')
                        //     .text(response.message)
                        //     .css('color', response.status === 'success' ? 'green' : 'red');
                    },
                    error: function(xhr, status, error) {
                        console.log('AJAX Error:', error);
                        //$('#responseBox').text('Server error occurred.').css('color', 'red');
                    }
                });
            });
        });
    </script>
</body>
</html>
