<?php
session_start();

include "connection.php";
include "passwords.php";

$email = $_POST["e"];
$password = $_POST["p"];
$rememberme = $_POST["r"];


if (empty($email)) {
    echo ("Please Enter Your Email Address.");
} else if (empty($password)) {
    echo ("Please Enter Your Password.");
} else {

    $rs = Database::searchP("SELECT * FROM `user` WHERE `email` = ?", "s", [$email]);
    $d = ($rs->num_rows == 1) ? $rs->fetch_assoc() : null;

    if ($d !== null && pw_check($password, $d["password"], $needsRehash)) {

        if ($d["status_status_id"] == 2) {
            echo ("blocked");
        } else {
            if ($needsRehash) {
                Database::iudP("UPDATE `user` SET `password` = ? WHERE `email` = ?", "ss", [pw_hash($password), $email]);
            }
            unset($d["password"]);
            session_regenerate_id(true);
            $_SESSION["u"] = $d;

            if ($rememberme == "true") {
                setcookie("email", $email, time() + (60 * 60 * 24 * 365), '/');
            } else {
                setcookie("email", "", -1, '/');
            }
            setcookie("password", "", -1, '/');
            echo ("success");
        }
    } else {
        echo ("Invalid Username or Password.");
    }
}
