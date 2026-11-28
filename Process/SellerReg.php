<?php


session_start();
include "connection.php";
include "passwords.php";

if (isset($_SESSION["u"])) {
    $email = $_SESSION['u']["email"];

    $pw = $_POST["pw"];
    $shopnm = $_POST["shop"];

    if (empty($shopnm)) {
        echo ("Please provide your shop name!");
    } else if (empty($pw)) {
        echo ("Enter your zedcore password!");
    } else {
        $valid_user = Database::searchP("SELECT * FROM `user` WHERE `email` = ?", "s", [$email]);
        $valid_row = ($valid_user->num_rows == 1) ? $valid_user->fetch_assoc() : null;
        if ($valid_row !== null && pw_check($pw, $valid_row["password"])) {
            $seller_user = Database::searchP("SELECT * FROM `user` INNER JOIN `shop` ON `shop`.seller_id = `user`.email WHERE `seller_id` = ? AND `sell_approve` = '0'", "s", [$email]);
            if ($seller_user->num_rows == 0) {
                $d = new DateTime();
                $tz = new DateTimeZone("Asia/Colombo");
                $d->setTimezone($tz);
                $date = $d->format("Y-m-d H:i:s");

                Database::iudP("UPDATE `user` SET `sell_approve` = '1' WHERE `email` = ?", "s", [$email]);
                Database::iudP("INSERT INTO `shop` (`seller_id`,`shop_name`,`shop_jonied_date`,`shop_status`) VALUES (?,?,?,'1')", "sss", [$email, $shopnm, $date]);
                echo ("success");
            } else {
                echo ("It seems to like you already have an Account!");
            }
        } else {
            echo ("Invalid User!");
        }
    }
} else {
    header("Location: ../signin.php");
}
