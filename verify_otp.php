<?php
session_start();
if($_POST){
    $otp = $_POST['otp'] ? $_POST['otp'] : '';
    if($otp == $_SESSION['otp']){
        echo "OTP Verified Successfully";
        $_SESSION['otp'] = null;
        $_SESSION['user_email'] = null;
        Header("Location:dashboard.php");
    }else{
        echo "Invalid OTP";
    }
}
?>