<?php


session_start();

include "connection.php";

if (isset($_SESSION["u"])) {
    $sender = $_SESSION["u"]["email"];
} else if (isset($_SESSION["admin"])) {
    $admin = $_SESSION["admin"];
}

if (!empty($_POST["t"])) {
    $txt = $_POST["t"];

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format('Y-m-d H:i:s');

    if (!empty($sender)) {
        $admin_rs = Database::searchP("SELECT * FROM `admin` WHERE `admin_email` = ?", "s", [Database::config()["support_email"]]);
        $admin = $admin_rs->fetch_assoc();
        Database::iudP("INSERT INTO `msgadmin` (`sender`,`receiver`,`date`,`read_status`,`content`) VALUES (?,?,?,'0',?)", "ssss", [$sender, $admin["admin_email"], $date, $txt]);
    }else if (!empty($admin)) {
        if(!empty($_POST["sid"])){
            $user_id = $_POST["sid"];
        }
        $user_rs = Database::searchP("SELECT * FROM `user` WHERE `id` = ?", "s", [$user_id]);
        $user = $user_rs->fetch_assoc();
        Database::iudP("INSERT INTO `msgadmin` (`sender`,`receiver`,`date`,`read_status`,`content`) VALUES (?,?,?,'0',?)", "ssss", [$admin["admin_email"], $user["email"], $date, $txt]);
    }
}
