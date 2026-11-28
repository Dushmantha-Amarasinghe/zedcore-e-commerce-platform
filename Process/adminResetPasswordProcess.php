<?php

include "connection.php";
include "passwords.php";

if (!isset($_POST["e"]) || empty($_POST["e"])) {
    echo "something went Wrong";
} else if (!isset($_POST["v"]) || empty($_POST["v"])) {
    echo "Reset link is not valid.";
} else if (!isset($_POST["p1"]) || empty($_POST["p1"])) {
    echo ("Enter New Password!");
} else if (!preg_match('/[^a-zA-Z0-9]/', $_POST['p1'])) {
    echo ('At least one special character should include');
} else if (strlen($_POST["p1"]) < 5 || strlen($_POST["p1"]) > 20) {
    echo ("password should be more than 5 characters");
} else if (!isset($_POST["p2"]) || empty($_POST["p2"])) {
    echo ("Confrim Password!");
} else if ($_POST["p1"] != $_POST["p2"]) {
    echo ("Password does not match!");
} else {
    $valid_user_rs = Database::searchP("SELECT * FROM `admin` WHERE `admin_email` = ?", "s", [$_POST["e"]]);
    $row = ($valid_user_rs->num_rows == 1) ? $valid_user_rs->fetch_assoc() : null;

    if ($row !== null && pw_check($_POST["v"], $row["password"])) {
        Database::iudP("UPDATE `admin` SET `password` = ? WHERE `admin_email` = ?", "ss", [pw_hash($_POST["p2"]), $_POST["e"]]);
        echo ("success");
    } else {
        echo ("Reset link is not valid.");
    }
}

