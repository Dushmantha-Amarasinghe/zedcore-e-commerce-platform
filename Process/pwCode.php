<?php
session_start();

$user_code = isset($_POST["c"]) ? (string) $_POST["c"] : "";

$real_code = isset($_SESSION["code"]) ? (string) $_SESSION["code"] : null;
$email = isset($_SESSION["code_email"]) ? $_SESSION["code_email"] : null;

if ($real_code === null || $email === null) {
    echo "Request a reset code first.";
} else {
    $tries = isset($_SESSION["code_tries"]) ? $_SESSION["code_tries"] + 1 : 1;
    $_SESSION["code_tries"] = $tries;

    if ($tries > 5) {
        unset($_SESSION["code"], $_SESSION["code_email"], $_SESSION["code_tries"]);
        echo "Too many wrong tries. Request a new code.";
    } else if (hash_equals($real_code, $user_code)) {
        $_SESSION["pw_reset_email"] = $email;
        unset($_SESSION["code"], $_SESSION["code_email"], $_SESSION["code_tries"]);
        echo "success";
    } else {
        echo("Your rest code is incorrect!");  // If code is incorrect
    }
}
