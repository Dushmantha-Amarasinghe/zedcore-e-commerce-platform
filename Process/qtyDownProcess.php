<?php

include "connection.php";

session_start();
if (isset($_SESSION["u"])) {
    $email = $_SESSION["u"]["email"];
    $pid = $_POST["pid"];

    $product_qty_rs = Database::searchP("SELECT `qty` FROM `product` WHERE  `id`=?", "s", [$pid]);
    $product_qty = $product_qty_rs->fetch_assoc();

    $user_qty_rs = Database::searchP("SELECT * FROM `cart` WHERE `user_id` = ? AND `product_id` = ?", "ss", [$email, $pid]);
    $user_qty = $user_qty_rs->fetch_assoc();

    if (isset($user_qty["user_qty"])) {
        $uqty = $user_qty["user_qty"];
        $uqty = (int)$uqty - 1;
    } else {
        $uqty = 1;
    }

    if ($user_qty_rs->num_rows == 1) {
        if ($uqty <= ($product_qty["qty"])) {

            Database::iudP("UPDATE `cart` SET `user_qty` = ? WHERE `user_id` = ? AND `cart_id` = ?", "sss", [$uqty, $email, $user_qty["cart_id"]]);
            echo ("success");
        }
    }
} else {
    echo("Something went wrong. Try relogin!");

}
