<?php

function mail_setup($mail, $fromName){
    $c = Database::config();
    $mail->isSMTP();
    $mail->Host = $c["mail_host"];
    $mail->SMTPAuth = true;
    $mail->Username = $c["mail_user"];
    $mail->Password = $c["mail_password"];
    $mail->SMTPSecure = $c["mail_secure"];
    $mail->Port = (int)$c["mail_port"];
    $mail->setFrom($c["mail_user"], $fromName);
    $mail->addReplyTo($c["mail_user"], $fromName);
    return $mail;
}

?>