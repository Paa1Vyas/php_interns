<?php 
    $age = 20;
    if ($age >= 18) {
        echo "You are eligible to vote.";
        echo "<br>Congratulations! You can cast your vote.";
    } else {
        echo "You are not eligible to vote.";
    }
    echo "<br>Your age is: $age";
    echo "<button><a href='index.php'>Go Back</a></button>";
?>