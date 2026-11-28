<?php

session_start();

if (isset($_SESSION["u"])) {

    $email = $_SESSION['u']["email"];

    include "connection.php";

    $address1 = $_POST["a1"];
    $city = $_POST["c"];
    $district = $_POST["d"];
    $province = $_POST["p"];
    $zipcode = $_POST["z"];
    $order_id = $_POST["id"];

    $order_rs = Database::searchP("SELECT * FROM `invoice_address` WHERE `o_id` = ? AND `user_id` = ?", "ss", [$order_id, $_SESSION["u"]["id"]]);

    if ($order_rs->num_rows == 1) {



        if (empty($address1)) {
            echo ("1");
        } else if ($city == 0) {
            echo ("2");
        } else if ($district == 0) {
            echo ("3");
        } else if ($province == 0) {
            echo ("4");
        } else if (empty($zipcode)) {
            echo ("5");
        } else {

            Database::iudP("UPDATE `invoice_address` SET `city_city_id` = ?, `line1` = ?, `postal_code` = ? WHERE `o_id` = ? AND `user_id` = ?", "sssss", [$city, $address1, $zipcode, $order_id, $_SESSION["u"]["id"]]);
            echo($address1);
        }
    } else {
        echo ("fail");
    }
} else {
    header("Location: ../signin.php");
}
