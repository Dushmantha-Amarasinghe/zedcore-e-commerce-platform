<?php

include "connection.php";
if (isset($_POST["cid"])) {
    if (!empty($_POST["cid"])) {
        $cid = $_POST["cid"];

        $status_rs = Database::searchP("SELECT * FROM `user` WHERE `id` = ?", "s", [$cid]);
        $status = $status_rs->fetch_assoc();

        if ($status["status_status_id"] == 1) {
            Database::iudP("UPDATE `user` SET `status_status_id` = '2' WHERE `id` = ?", "s", [$cid]);
            echo ("2");
        } else if ($status["status_status_id"] == 2) {
            Database::iudP("UPDATE `user` SET `status_status_id` = '1' WHERE `id` = ?", "s", [$cid]);
            echo ("1");
        }
    }
} else {
    echo ("fail");
}
