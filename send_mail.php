<html>
    <head>
        <title>Send Mail</title>
    </head>
    <body>
        <h1>Send Mail</h1>
        <?php
        require 'mailer.php';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $to = $_POST['to'];
            $subject = $_POST['subject'];
            $message = $_POST['message'];

            if (sendMail($to, $subject, $message)) {
                echo "<p>Mail sent successfully!</p>";
            } else {
                echo "<p>Failed to send mail.</p>";
            }
        }
        ?>
        <form action="" method="POST">
            <label>To</label>
            <input value="" name="to" type="text"><br>
            <label>Subject</label>
            <input value="" name="subject" type="text"><br>
            <label>Message</label>
            <textarea value="" name="message"></textarea><br>
            <button type="submit">Send Mail</button>
        </form>
    </body>