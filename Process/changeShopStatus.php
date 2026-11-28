<?php

include "connection.php";
if (isset($_POST["cid"])) {
    if (!empty($_POST["cid"])) {
        $cid = $_POST["cid"];

        $status_rs = Database::searchP("SELECT * FROM `shop` WHERE `shop_id` = ?", "s", [$cid]);
        $status = $status_rs->fetch_assoc();

        if ($status["shop_status"] == 1) {
            Database::iudP("UPDATE `shop` SET `shop_status` = '2' WHERE `shop_id` = ?", "s", [$cid]);
            echo ("2");
        } else if ($status["shop_status"] == 2) {
            Database::iudP("UPDATE `shop` SET `shop_status` = '1' WHERE `shop_id` = ?", "s", [$cid]);
            echo ("1");
        }
    }
} else {
    echo ("fail");
}
