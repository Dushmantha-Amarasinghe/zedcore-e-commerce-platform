<?php

include "connection.php";
session_start();

$pid = $_GET["id"];


$product_rs = Database::searchP("SELECT * FROM `product` WHERE `id` = ?", "s", [$pid]);

if ($product_rs->num_rows == 1) {
    $product_data = $product_rs->fetch_assoc();

    $view = (int)$product_data["view"] + 1;
    Database::iudP("UPDATE `product` SET `view`=? WHERE  `id`= ?", "ss", [$view, $pid]);

    echo ("success");

    if (isset($_SESSION["u"])) {
        Database::iudP("INSERT INTO `recommend_product` (`user_id`,`product_id`) VALUES (?,?)", "ss", [$_SESSION["u"]["id"], $pid]);
    }
} else {
    echo ("Something went wrong! Product not found!");
}
