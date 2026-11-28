<?php

include "connection.php";

if (!empty($_POST["mv"])) {
    $model_id = $_POST['mv'];

    $all_model_rs = Database::searchP("SELECT * FROM `model` WHERE `model_id` = ?", "s", [$model_id]);


    if ($all_model_rs->num_rows == 1) {
        Database::iudP("DELETE FROM `model` WHERE `model_id` = ?", "s", [$model_id]);
        echo ("success");
    } else {
        echo ("success");
    }
}
if (!empty($_POST["bn"])) {
    $brand_id = $_POST['bn'];

    $all_brand_rs = Database::searchP("SELECT * FROM `brand` WHERE `brand_id` = ?", "s", [$brand_id]);

    if ($all_brand_rs->num_rows == 1) {
        Database::iudP("DELETE FROM `brand` WHERE `brand_id` = ?", "s", [$brand_id]);
        echo ("success");
    } else {
        echo ("success");
    }
}


if (!empty($_POST["catn"])) {
    $cat_id = $_POST['catn'];

    $all_cat_rs = Database::searchP("SELECT * FROM `category` WHERE `cat_id` = ?", "s", [$cat_id]);

    if ($all_cat_rs->num_rows == 1) {
        Database::iudP("DELETE FROM `category` WHERE `cat_id` = ?", "s", [$cat_id]);
        echo ("success");
    } else {
        echo ("success");
    }
}
if (!empty($_POST["cn"])) {
    $clr_id = $_POST['cn'];


    $all_clr_rs = Database::searchP("SELECT * FROM `color` WHERE `clr_id` = ?", "s", [$clr_id]);

    if ($all_clr_rs->num_rows == 1) {
        Database::iudP("DELETE FROM `color` WHERE `clr_id` = ?", "s", [$clr_id]);
        echo ("success");
    } else {
        echo ("success");
    }
}


