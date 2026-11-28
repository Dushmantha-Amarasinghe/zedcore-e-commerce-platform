<?php
session_start();
include "connection.php";

if(isset($_SESSION["u"])){
$email = $_SESSION["u"]["email"];

$sid = $_POST["sid"];

$user_rs = Database::searchP("SELECT * FROM `user` WHERE `email` = ?", "s", [$email]);
$shop_rs = Database::searchP("SELECT * FROM `shop` WHERE `shop_id` = ?", "s", [$sid]);

if($user_rs->num_rows == $shop_rs->num_rows){
    $follow_rs = Database::searchP("SELECT * FROM `followed_shop` WHERE `user_id` = ? AND `shop_id` = ?", "ss", [$email, $sid]);

    if($follow_rs->num_rows == 0){
        Database::iudP("INSERT INTO `followed_shop` (`user_id`,`shop_id`) VALUES (?,?)", "ss", [$email, $sid]);
        echo("followed");
    }else if($follow_rs->num_rows == 1){
        Database::iudP("DELETE FROM `followed_shop` WHERE `user_id` = ? AND `shop_id` = ?", "ss", [$email, $sid]);
        echo("nFollowed");
    }else{
        echo("Something");
    }
}

}else{
    echo("fail");
}

?>