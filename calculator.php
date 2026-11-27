<?php
$a = $_GET['a']??0;
$b = $_GET['b']??0;
$choice = $_GET['choice']??'add';
$result = 0;
if($choice == "add"){
    $result = $a + $b;
    echo "The answer is $result";
}
else if($choice == "sub"){
    echo "This answer is ".($a-$b);
}
else if($choice == 'mul'){
    echo $a * $b;
}
else if($choice == 'div'){
    $result = "answer is ".($a/$b);
    echo "Your $result";
}
else if($choice == 'mod'){
    echo "The answer is ".($a%$b);
}
else{
    echo "Invalid choice";
}
?>
