<?php
session_start();
include "connection.php";
include "passwords.php";
include "SMTP.php";
include "PHPMailer.php";
include "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_SESSION["admin"])) {
    $permissionValidation = Database::searchP("SELECT * FROM `admin` INNER JOIN `admin_cat` ON `admin`.`admin_email`=`admin_cat`.`admin_email` WHERE `admin_id` = ? AND `cat_id` = '7'", "s", [$_SESSION["admin"]["admin_id"]]);
    if ($permissionValidation->num_rows  == 1) {


        $permissionNumber = 0;
        if ($_POST["dash"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["product"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["order"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["hist"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["user"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["shop"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["admin"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }
        if ($_POST["home"] == 'true') {
            $permissionNumber = $permissionNumber + 1;
        }

        if (!isset($_POST["fname"]) || empty($_POST["fname"])) {
            echo "Enter First Name";
        } else if (!isset($_POST["lname"]) || empty($_POST["lname"])) {
            echo "Enter Last Name";
        } else if (!isset($_POST["email"]) || empty($_POST["email"])) {
            echo "Enter Email address";
        } else if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            echo "Enter valid email address";
        } else if (!isset($_POST["role"]) || empty($_POST["role"])) {
            echo "Enter Admin Role";
        } else if (!isset($_POST["gender"]) || empty($_POST["gender"])) {
            echo "Select the gender";
        } else if ($permissionNumber == 0) {
            echo "Atleast one permission should be given";
        } else {
            $fname = $_POST["fname"];
            $lname = $_POST["lname"];
            $email = $_POST["email"];
            $role = $_POST["role"];
            $gender = $_POST["gender"];

            $admin_rs = Database::searchP("SELECT * FROM `admin` WHERE `admin_email` = ?", "s", [$email]);
            if ($admin_rs->num_rows > 0) {
                echo ("Email Already exsits!");
            } else {
                $password = bin2hex(random_bytes(16));

                $d = new DateTime();
                $tz = new DateTimeZone("Asia/Colombo");
                $d->setTimezone($tz);
                $date = $d->format("Y-m-d H:i:s");



                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'youremail@gmail.com';
                    $mail->Password = 'secretkey';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;

                    $mail->setFrom('youremail@gmail.com', 'Forgot password');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Zedcore Admin Password';
                    $mail->Body = '<table style="width: 100%; font-family: sans-serif;">
    <tbody>
        <tr>
            <td align="center">

                <table style="max-width: 600px;">
                    <tr>
                        <td align="center">
                            <a href="#" style="font-size: 35px; color: black; font-weight: bold; text-decoration: none;">Zedcore</a>
                            <hr>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h1 style="font-size: 25px; font-weight: bold; line-height: 45px;">Account Created Successfully</h1>
                            <h1 style="font-size: 25px; font-weight: bold; line-height: 45px;">Create New Password</h1>
                            <p style="margin-bottom: 24p;">You can create your password by clicking the button below</p>
                            <div style="display:flex; align-items:center; justify-content:center;">
                                <a href="https://localhost/project/adminPasswordReset.php?v=' . $password . '&e=' . urlencode($email) . '" style="display: inline-block; background-color: #00b5ad; color: white; border-radius: 8px; padding: 15px; text-decoration: none;">
                                    <span>Setup Password</span>
                                </a>
                            </div>
                            <hr>
                        </td>
                    </tr>

                    <tr>
                        <td align="center">
                            <p>&copy; 2024 Zedcore.lk</p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </tbody>
</table>';

                    $mail->send();
                    Database::iudP("INSERT INTO `admin` (`admin_email`,`fname`,`lname`,`role`,`password`,`added_date`,`gender_gender_id`,`status`,`req_password`) VALUES (?,?,?,?,?,?,?,'1','0')", "sssssss", [$email, $fname, $lname, $role, pw_hash($password), $date, $gender]);

                    $permissions = array("dash" => 1, "product" => 2, "order" => 8, "hist" => 3, "user" => 5, "shop" => 6, "admin" => 7, "home" => 9);
                    foreach ($permissions as $field => $catId) {
                        if ($_POST[$field] == 'true') {
                            Database::iudP("INSERT INTO `admin_cat` (`admin_email`,`cat_id`) VALUES (?,?)", "si", [$email, $catId]);
                        }
                    }
                    echo "success";
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            }
        }
    } else {
        echo ("Access Denied");
    }
} else {
    echo ("Relogin to access");
}
