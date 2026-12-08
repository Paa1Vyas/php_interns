<html>
    <head>
        <title>Send Mail</title>
    </head>
    <body>
        <?php
        require 'mailer.php';
        session_start();
        $otp = rand(1000,9999);
        $to = $_SESSION['user_email'] ? $_SESSION['user_email'] : '';
        $subject = 'Your OTP Code';
        $message = "Your OTP code is: $otp
        <br/> Please enter this code to verify your email address. <br/>
        Please do not share this code with anyone.";
        sendMail($to, $subject, $message);
        $_SESSION['otp'] = $otp;
        
        ?>

        <h1>An OTP has been sent to your email.</h1>
        <form action="verify_otp.php" method="POST">
            <label for="otp">Enter OTP:</label>
            <input type="text" id="otp" name="otp" required><br>
            <button type="submit">Verify OTP</button>
        </form>
    </body>