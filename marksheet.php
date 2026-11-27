<?php
//Added a marksheet page
$marks = 46;
if($marks >= 90){
    echo "You got A+ grade";
}
else if($marks >= 80){
    echo "You got A grade";
}
else if($marks >= 70){
    echo "You got B grade";
}
else if($marks >= 60){
    echo "You got C grade";
}
else if($marks >= 50){
    echo "You got D grade";
}
else if($marks >= 33){
    echo "You have Passed";
}
else{
    echo "You are failed";
}

?>