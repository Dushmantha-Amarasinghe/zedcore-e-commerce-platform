<?php
session_start();
require "connection.php";
require "passwords.php";

$pw1 = $_POST["p1"];
$pw2 = $_POST["p2"];

if (!isset($_SESSION["pw_reset_email"])) {
    echo("Please confirm your reset code first.");
}else if(empty($pw1)){
    echo("Enter New Password!");
}else if(strlen($pw1) < 5 || strlen($pw1) > 20){
    echo("Password must contain 5 to 20 Characters.");
}else{


    if($pw1 == $pw2){
        $email = $_SESSION["pw_reset_email"];
        Database::iudP("UPDATE `user` SET `password` = ? WHERE `email` = ?", "ss", [pw_hash($pw2), $email]);
        unset($_SESSION["pw_reset_email"], $_SESSION["code"], $_SESSION["code_email"], $_SESSION["code_tries"]);
        echo("success");
    }else{
        echo("Password does not match!");
    }
}

?>
